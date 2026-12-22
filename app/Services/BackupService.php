<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use ZipArchive;

class BackupService
{
    private const MARCADOR = '-- ###';

    public function pasta(): string
    {
        $pasta = rtrim((string) config('backup-sistema.pasta'), '\\/');

        if (! is_dir($pasta)) {
            @mkdir($pasta, 0775, true);
        }

        return $pasta;
    }

    /** Lista os backups da pasta, do mais novo para o mais antigo. */
    public function listar(): array
    {
        $lista = [];

        foreach (glob($this->pasta() . DIRECTORY_SEPARATOR . '*.zip') ?: [] as $caminho) {
            $nome = basename($caminho);

            if (! preg_match('/^(backup|pre-restauracao)_[0-9_-]+\.zip$/', $nome, $m)) {
                continue;
            }

            $info = $this->lerInfo($caminho);

            $lista[] = [
                'arquivo' => $nome,
                'tipo'    => $m[1],
                'tamanho' => filesize($caminho),
                'data'    => Carbon::createFromTimestamp(filemtime($caminho)),
                'lojas'   => $info['lojas'] ?? [],
            ];
        }

        usort($lista, fn ($a, $b) => $b['data']->timestamp <=> $a['data']->timestamp);

        return $lista;
    }

    public function caminho(string $arquivo): string
    {
        $arquivo = basename($arquivo);

        if (! preg_match('/^(backup|pre-restauracao)_[0-9_-]+\.zip$/', $arquivo)) {
            throw new RuntimeException('Nome de arquivo inválido.');
        }

        $caminho = $this->pasta() . DIRECTORY_SEPARATOR . $arquivo;

        if (! is_file($caminho)) {
            throw new RuntimeException('Backup não encontrado.');
        }

        return $caminho;
    }

    public function apagar(string $arquivo): void
    {
        @unlink($this->caminho($arquivo));
    }

    /** Mantém só os mais recentes de cada tipo. */
    public function limparAntigos(int $manterBackups, int $manterSeguranca = 5): void
    {
        foreach (['backup' => $manterBackups, 'pre-restauracao' => $manterSeguranca] as $prefixo => $manter) {
            $arquivos = glob($this->pasta() . DIRECTORY_SEPARATOR . $prefixo . '_*.zip') ?: [];
            usort($arquivos, fn ($a, $b) => filemtime($b) <=> filemtime($a));

            foreach (array_slice($arquivos, max($manter, 1)) as $velho) {
                @unlink($velho);
            }
        }
    }

    /** Cria o backup e devolve o nome do arquivo. */
    public function criar(string $tipo = 'backup'): string
    {
        @set_time_limit(0);

        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('A extensão PHP "zip" não está ativada neste computador.');
        }

        $pasta = $this->pasta();
        $nome  = $tipo . '_' . now()->format('Y-m-d_Hi') . '.zip';

        if (file_exists($pasta . DIRECTORY_SEPARATOR . $nome)) {
            $nome = $tipo . '_' . now()->format('Y-m-d_His') . '.zip';
        }

        $destino = $pasta . DIRECTORY_SEPARATOR . $nome;
        $tmpZip  = $destino . '.tmp';
        $tmpSql  = storage_path('app/backup-' . uniqid() . '.sql');

        try {
            $this->dumpBanco($tmpSql);

            $info = [
                'sistema'          => config('app.name'),
                'tipo'             => $tipo,
                'criado_em'        => now()->toIso8601String(),
                'banco'            => DB::connection()->getDatabaseName(),
                'ultima_migration' => DB::table('migrations')->orderByDesc('id')->value('migration'),
                'laravel'          => app()->version(),
                'lojas'            => Schema::hasTable('stores') ? DB::table('stores')->pluck('name')->all() : [],
            ];

            $zip = new ZipArchive();

            if ($zip->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Não foi possível criar o arquivo de backup. Verifique a pasta: ' . $pasta);
            }

            $zip->addFile($tmpSql, 'database.sql');
            $zip->addFromString('info.json', json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            $uploads = rtrim((string) config('backup-sistema.uploads'), '\\/');
            $n = 0;

            if (is_dir($uploads)) {
                $it = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($uploads, \FilesystemIterator::SKIP_DOTS)
                );

                foreach ($it as $arquivo) {
                    if (! $arquivo->isFile() || $arquivo->getFilename() === '.gitignore') {
                        continue;
                    }

                    $relativo = str_replace('\\', '/', substr($arquivo->getPathname(), strlen($uploads) + 1));
                    $zip->addFile($arquivo->getPathname(), 'arquivos/' . $relativo);

                    // Fecha e reabre de tempos em tempos para não estourar o limite de arquivos abertos
                    if (++$n % 200 === 0) {
                        $this->fechar($zip);
                        $zip = new ZipArchive();
                        $zip->open($tmpZip);
                    }
                }
            }

            $this->fechar($zip);

            rename($tmpZip, $destino);
        } finally {
            @unlink($tmpSql);
            @unlink($tmpZip);
        }

        return $nome;
    }

    /** Restaura um backup: banco, imagens e migrations pendentes. */
    public function restaurar(string $arquivo): void
    {
        @set_time_limit(0);

        $caminho = $this->caminho($arquivo);

        $zip = new ZipArchive();

        if ($zip->open($caminho) !== true) {
            throw new RuntimeException('Não foi possível abrir o arquivo de backup.');
        }

        $info = json_decode((string) $zip->getFromName('info.json'), true);

        if (! is_array($info) || $zip->locateName('database.sql') === false) {
            $zip->close();
            throw new RuntimeException('Este arquivo não é um backup válido do sistema.');
        }

        // Backup de uma versão mais nova do que o sistema instalado
        $ultima = $info['ultima_migration'] ?? null;

        if ($ultima && ! is_file(database_path('migrations/' . $ultima . '.php'))) {
            $zip->close();
            throw new RuntimeException('Este backup é de uma versão mais nova do sistema. Atualize o sistema antes de restaurar.');
        }

        $tmp = storage_path('app/restore-' . uniqid());
        File::ensureDirectoryExists($tmp);

        try {
            if (! $zip->extractTo($tmp)) {
                throw new RuntimeException('Falha ao extrair o backup.');
            }
            $zip->close();

            // Segurança: guarda o estado atual antes de mexer em qualquer coisa
            $seguranca = $this->criar('pre-restauracao');

            try {
                // Deixa o banco exatamente como o backup (remove tabelas que o backup não conhece)
                $this->apagarTodasTabelas();

                $this->importarBanco($tmp . DIRECTORY_SEPARATOR . 'database.sql');
                $this->restaurarArquivos($tmp . DIRECTORY_SEPARATOR . 'arquivos');

                Artisan::call('migrate', ['--force' => true]);
            } catch (\Throwable $e) {
                throw new RuntimeException(
                    $e->getMessage() . ' O estado anterior está guardado em "' . $seguranca . '".',
                    0,
                    $e
                );
            }
        } finally {
            File::deleteDirectory($tmp);
        }
    }

    /**
     * Recebe um pedaço do arquivo enviado pelo explorador do Windows.
     * Devolve o nome do arquivo final quando o último pedaço chega, ou null enquanto faltam pedaços.
     */
    public function receberParte(string $id, int $indice, int $total, string $parte, string $nomeOriginal): ?string
    {
        if (! preg_match('/^[A-Za-z0-9]{8,40}$/', $id)) {
            throw new RuntimeException('Envio inválido.');
        }

        $tmp = storage_path('app/upload-backup-' . $id . '.part');

        if ($indice === 0) {
            // limpa restos de envios antigos e recomeça este
            foreach (glob(storage_path('app/upload-backup-*.part')) ?: [] as $velho) {
                if (filemtime($velho) < time() - 86400) {
                    @unlink($velho);
                }
            }
            @unlink($tmp);
        } elseif (! is_file($tmp)) {
            throw new RuntimeException('O envio foi interrompido. Escolha o arquivo de novo.');
        }

        file_put_contents($tmp, file_get_contents($parte), FILE_APPEND);

        if ($indice < $total - 1) {
            return null;
        }

        // Último pedaço: confere se é um backup do sistema
        $zip = new ZipArchive();

        if ($zip->open($tmp) !== true) {
            @unlink($tmp);
            throw new RuntimeException('O arquivo enviado não é um .zip válido.');
        }

        $info   = json_decode((string) $zip->getFromName('info.json'), true);
        $temSql = $zip->locateName('database.sql') !== false;
        $zip->close();

        if (! is_array($info) || ! $temSql) {
            @unlink($tmp);
            throw new RuntimeException('Este arquivo não é um backup válido do sistema.');
        }

        $nome = basename($nomeOriginal);

        if (! preg_match('/^(backup|pre-restauracao)_[0-9_-]+\.zip$/', $nome)) {
            $quando = isset($info['criado_em']) ? Carbon::parse($info['criado_em']) : now();
            $nome = 'backup_' . $quando->format('Y-m-d_His') . '.zip';
        }

        $pasta = $this->pasta();
        $final = $nome;
        $i = 1;

        while (file_exists($pasta . DIRECTORY_SEPARATOR . $final)) {
            $final = preg_replace('/\.zip$/', '', $nome) . '-' . $i++ . '.zip';
        }

        rename($tmp, $pasta . DIRECTORY_SEPARATOR . $final);

        return $final;
    }

    // ------------------------------------------------------------------
    // Banco de dados (feito em PHP, sem programas externos)
    // ------------------------------------------------------------------

    private function dumpBanco(string $arquivoSql): void
    {
        $ignorar  = config('backup-sistema.ignorar_tabelas', []);
        $conexao  = DB::connection();
        $pdo      = $conexao->getPdo();

        $h = fopen($arquivoSql, 'wb');

        if (! $h) {
            throw new RuntimeException('Não foi possível gravar o arquivo temporário do backup.');
        }

        $escrever = function (string $sql) use ($h) {
            fwrite($h, $sql . "\n" . self::MARCADOR . "\n");
        };

        try {
            // Foto única do banco: todas as tabelas no mesmo instante
            $conexao->unprepared('SET SESSION TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $conexao->unprepared('START TRANSACTION WITH CONSISTENT SNAPSHOT');

            $escrever('SET NAMES utf8mb4');
            $escrever('SET FOREIGN_KEY_CHECKS=0');

            foreach ($this->listarTabelas() as $tabela) {
                $q = $this->id($tabela);

                $estrutura = (array) $conexao->select("SHOW CREATE TABLE {$q}")[0];

                $escrever("DROP TABLE IF EXISTS {$q}");
                $escrever($estrutura['Create Table']);

                // Tabelas temporárias (sessões, cache, filas): só a estrutura
                if (in_array($tabela, $ignorar, true)) {
                    continue;
                }

                $this->dumpDados($conexao, $pdo, $tabela, $escrever);
            }

            $escrever('SET FOREIGN_KEY_CHECKS=1');

            $conexao->unprepared('COMMIT');
        } catch (\Throwable $e) {
            try {
                $conexao->unprepared('ROLLBACK');
            } catch (\Throwable) {
            }

            throw new RuntimeException('Falha ao ler o banco de dados: ' . mb_strimwidth($e->getMessage(), 0, 400, '...'), 0, $e);
        } finally {
            fclose($h);
        }

        if (filesize($arquivoSql) < 50) {
            throw new RuntimeException('O backup do banco saiu vazio.');
        }
    }

    private function dumpDados($conexao, \PDO $pdo, string $tabela, callable $escrever): void
    {
        $q = $this->id($tabela);

        // Ordena pela chave primária para a leitura em blocos ser estável
        $chaves = $conexao->select("SHOW KEYS FROM {$q} WHERE Key_name = 'PRIMARY'");
        usort($chaves, fn ($a, $b) => $a->Seq_in_index <=> $b->Seq_in_index);

        $ordem = $chaves
            ? ' ORDER BY ' . implode(', ', array_map(fn ($k) => $this->id($k->Column_name), $chaves))
            : '';

        $bloco  = 500;
        $offset = 0;

        while (true) {
            $linhas = $conexao->select("SELECT * FROM {$q}{$ordem} LIMIT {$bloco} OFFSET {$offset}");

            if (! $linhas) {
                break;
            }

            $offset += $bloco;

            $colunas = null;
            $valores = [];
            $tamanho = 0;

            foreach ($linhas as $linha) {
                $linha = (array) $linha;

                $colunas ??= implode(',', array_map(fn ($c) => $this->id($c), array_keys($linha)));

                $v = '(' . implode(',', array_map(fn ($x) => $this->valorSql($x, $pdo), $linha)) . ')';

                $valores[] = $v;
                $tamanho  += strlen($v);

                // Cada comando INSERT fica com no máximo ~400 KB
                if ($tamanho > 400000) {
                    $escrever("INSERT INTO {$q} ({$colunas}) VALUES " . implode(',', $valores));
                    $valores = [];
                    $tamanho = 0;
                }
            }

            if ($valores) {
                $escrever("INSERT INTO {$q} ({$colunas}) VALUES " . implode(',', $valores));
            }

            if (count($linhas) < $bloco) {
                break;
            }
        }
    }

    private function importarBanco(string $arquivoSql): void
    {
        $conexao = DB::connection();
        $h = fopen($arquivoSql, 'rb');

        if (! $h) {
            throw new RuntimeException('Não foi possível ler o arquivo do banco dentro do backup.');
        }

        try {
            $buffer = '';

            while (($linha = fgets($h)) !== false) {
                if (rtrim($linha, "\r\n") === self::MARCADOR) {
                    $sql = trim($buffer);
                    $buffer = '';

                    if ($sql !== '') {
                        $conexao->unprepared($sql);
                    }

                    continue;
                }

                $buffer .= $linha;
            }
        } catch (QueryException $e) {
            throw new RuntimeException('Falha ao importar o banco: ' . mb_strimwidth($e->getMessage(), 0, 400, '...'), 0, $e);
        } finally {
            fclose($h);

            try {
                $conexao->unprepared('SET FOREIGN_KEY_CHECKS=1');
            } catch (\Throwable) {
            }
        }
    }

    private function apagarTodasTabelas(): void
    {
        $conexao = DB::connection();

        $conexao->unprepared('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($this->listarTabelas() as $tabela) {
                $conexao->unprepared('DROP TABLE IF EXISTS ' . $this->id($tabela));
            }
        } finally {
            $conexao->unprepared('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    private function listarTabelas(): array
    {
        $linhas = DB::select("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");

        return array_map(fn ($l) => array_values((array) $l)[0], $linhas);
    }

    private function id(string $nome): string
    {
        return '`' . str_replace('`', '``', $nome) . '`';
    }

    private function valorSql(mixed $valor, \PDO $pdo): string
    {
        if ($valor === null) {
            return 'NULL';
        }

        if (is_bool($valor)) {
            return $valor ? '1' : '0';
        }

        if (is_int($valor) || is_float($valor)) {
            return (string) $valor;
        }

        $valor = (string) $valor;

        if ($valor === '') {
            return "''";
        }

        // Conteúdo binário (não é texto válido): grava em hexadecimal
        if (! mb_check_encoding($valor, 'UTF-8')) {
            return '0x' . bin2hex($valor);
        }

        return $pdo->quote($valor);
    }

    // ------------------------------------------------------------------
    // Arquivos e utilidades
    // ------------------------------------------------------------------

    private function restaurarArquivos(string $origem): void
    {
        $destino = rtrim((string) config('backup-sistema.uploads'), '\\/');

        File::ensureDirectoryExists($destino);

        foreach (File::directories($destino) as $dir) {
            File::deleteDirectory($dir);
        }

        foreach (File::files($destino, true) as $f) {
            if ($f->getFilename() !== '.gitignore') {
                File::delete($f->getPathname());
            }
        }

        if (is_dir($origem)) {
            File::copyDirectory($origem, $destino);
        }
    }

    private function fechar(ZipArchive $zip): void
    {
        if (! $zip->close()) {
            throw new RuntimeException('Falha ao gravar o arquivo de backup (disco cheio ou sem permissão?).');
        }
    }

    private function lerInfo(string $caminhoZip): ?array
    {
        $zip = new ZipArchive();

        if ($zip->open($caminhoZip) !== true) {
            return null;
        }

        $json = $zip->getFromName('info.json');
        $zip->close();

        return $json ? json_decode($json, true) : null;
    }
}