<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Printer as PrinterModel;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Mike42\Escpos\PrintConnectors\DummyPrintConnector;
use Mike42\Escpos\Printer;
use RuntimeException;

class PrinterService
{
    private int $cols = 32; // 58mm = 32 | 80mm = 48

    /* ------------------------------------------------------------------
     |  API publica
     ------------------------------------------------------------------ */

    public function printOrder(PrinterModel $printer, Order $order, Collection $items): void
    {
        $data = $this->buildOrder($printer, $order, $items);

        $this->send($printer, str_repeat($data, max(1, $printer->copies)));
    }

    public function printTest(PrinterModel $printer): void
    {
        $conn = new DummyPrintConnector();
        $p = new Printer($conn);
        $this->prepare($p, $conn, $printer);

        $p->setJustification(Printer::JUSTIFY_CENTER);
        $p->selectPrintMode(Printer::MODE_DOUBLE_HEIGHT | Printer::MODE_EMPHASIZED);
        $this->out($p, "TESTE DE IMPRESSAO\n");
        $p->selectPrintMode();
        $this->out($p, $this->line('='));
        $this->out($p, $this->wrap('Impressora: ' . $printer->name) . "\n");
        $this->out($p, ($printer->connection === 'network'
            ? 'Rede: ' . $printer->ip . ':' . $printer->port
            : 'USB: ' . $this->wrap($printer->windows_name)) . "\n");
        $this->out($p, now()->format('d/m/Y H:i') . "\n");
        $this->out($p, $this->line('='));
        $this->out($p, $this->t("Se você leu isso,\na impressora está OK!\nAcentos: ãõçéêíóú ÃÕÇÉ\n"));
        $p->feed(4);
        $p->cut();

        $data = $conn->getData();
        $p->close();

        $this->send($printer, $data);
    }

    /** Lista as impressoras instaladas no Windows (para o painel). */
    public function windowsPrinters(): array
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return [];
        }

        try {
            [$code, $out] = $this->run([
                $this->powershell(), '-NoProfile', '-NonInteractive', '-Command',
                '[Console]::OutputEncoding=[Text.Encoding]::UTF8; Get-Printer | ForEach-Object { $_.Name }',
            ], 15);
        } catch (\Throwable $e) {
            return [];
        }

        if ($code !== 0) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/', $out))));
    }

    /* ------------------------------------------------------------------
     |  Montagem do cupom (ESC/POS, 58mm)
     ------------------------------------------------------------------ */

    private function buildOrder(PrinterModel $printer, Order $order, Collection $items): string
    {
        $conn = new DummyPrintConnector();
        $p = new Printer($conn);
        $this->prepare($p, $conn, $printer);
        $full = $printer->print_all;

        $p->setJustification(Printer::JUSTIFY_CENTER);
        $p->setEmphasis(true);
        $this->out($p, $this->wrap($order->store->name ?? '') . "\n");
        $p->setEmphasis(false);
        $this->out($p, ($order->created_at?->format('d/m/Y H:i') ?? '') . "\n");

        if (!$full) {
            $this->out($p, $this->wrap('SETOR: ' . $printer->name) . "\n");
        }

        $this->out($p, $this->line('='));
        $p->selectPrintMode(Printer::MODE_DOUBLE_HEIGHT | Printer::MODE_EMPHASIZED);
        $this->out($p, "PEDIDO #{$order->id}\n");
        $p->selectPrintMode();
        $tipoLabel = $order->isDelivery() ? 'DELIVERY' : ($order->isPickup() ? 'RETIRADA NA LOJA' : 'LOCAL');
        $this->out($p, $tipoLabel . "\n");
        $this->out($p, $this->line('='));

        $p->setJustification(Printer::JUSTIFY_LEFT);

        foreach ($items as $item) {
            $p->setEmphasis(true);
            $this->out($p, $this->wrap($item->quantity . 'x ' . ($item->product?->name ?? 'Produto')) . "\n");
            $p->setEmphasis(false);

            foreach ($item->addons as $addon) {
                $name = $addon->productAddon?->name;
                if ($name) {
                    $this->out($p, $this->wrap('  + ' . $name) . "\n");
                }
            }

            if ($item->notes) {
                $this->out($p, $this->wrap('  Obs: ' . $item->notes) . "\n");
            }

            $this->out($p, "\n");
        }

        $this->out($p, $this->line('-'));

       if ($order->isDelivery()) {
    $this->out($p, $this->wrap('Cliente: ' . $order->customer_name) . "\n");
    $this->out($p, $this->wrap('WhatsApp: ' . $order->customer_whatsapp) . "\n");
    $this->out($p, $this->wrap('End.: ' . $order->address . ', ' . $order->address_number) . "\n");
    $this->out($p, $this->wrap('Bairro: ' . $order->neighborhood) . "\n");
    if ($order->complement) {
        $this->out($p, $this->wrap('Compl.: ' . $order->complement) . "\n");
    }
} elseif ($order->isPickup()) {
    $this->out($p, $this->wrap('Cliente: ' . $order->customer_name) . "\n");
    $this->out($p, $this->wrap('WhatsApp: ' . $order->customer_whatsapp) . "\n");

    if ($order->pickup_time_min) {
        $max = $order->pickup_time_max ?: $order->pickup_time_min;
        $limite = $order->created_at?->copy()->addMinutes($max)->format('H:i');
        $faixa = $max !== $order->pickup_time_min
            ? $order->pickup_time_min . '-' . $max . ' min'
            : $max . ' min';

        $this->out($p, $this->wrap('Pronto em: ' . $faixa . ($limite ? " (ate {$limite})" : '')) . "\n");
    }
} else {
    if ($order->comanda_number) {
        $this->out($p, 'Comanda: ' . $order->comanda_number . "\n");
    }
    $mesa = $order->comanda_number
        ? ($order->table_number ?: '-')
        : ($order->table?->name ?: '-');
    $this->out($p, $this->wrap('Mesa: ' . $mesa) . "\n");
    if ($order->waiter?->name) {
        $this->out($p, $this->wrap('Atendente: ' . $order->waiter->name) . "\n");
    }
}

        // Pagamento/total so na impressora que imprime tudo
        if ($full) {
            $labels = [
                'pix' => 'Pix', 'dinheiro' => 'Dinheiro',
                'credito' => 'Cartao de Credito', 'debito' => 'Cartao de Debito',
                'infinitepay' => 'InfinityPay (pago online)',
            ];

            $this->out($p, $this->line('-'));
            $this->out($p, 'Pagamento: ' . ($labels[$order->payment_method] ?? ($order->payment_method ?: '-')) . "\n");

            if ($order->payment_status === 'pagamento_na_entrega') {
    $p->setEmphasis(true);
    $this->out($p, ($order->isPickup() ? "COBRAR NA RETIRADA\n" : "COBRAR NA ENTREGA\n"));
    $p->setEmphasis(false);
}
            if ($order->change_for) {
                $this->out($p, 'Troco para: ' . $this->money($order->change_for) . "\n");
            }
            if ($order->delivery_fee > 0) {
                $this->out($p, 'Taxa de entrega: ' . $this->money($order->delivery_fee) . "\n");
            }

            $p->setEmphasis(true);
            $this->out($p, 'TOTAL: ' . $this->money($order->total) . "\n");
            $p->setEmphasis(false);
        }

        $p->feed(4);
        $p->cut();

        $data = $conn->getData();
        $p->close();

        return $data;
    }

    /* ------------------------------------------------------------------
     |  Envio
     ------------------------------------------------------------------ */

    private function send(PrinterModel $printer, string $data): void
    {
        if ($printer->connection === 'network') {
            $this->sendNetwork($printer, $data);
        } else {
            $this->sendUsb($printer, $data);
        }
    }

    private function sendNetwork(PrinterModel $printer, string $data): void
    {
        $ip = $printer->ip;
        $port = $printer->port ?: 9100;

        $fp = @stream_socket_client("tcp://{$ip}:{$port}", $errno, $errstr, 5);

        if (!$fp) {
            throw new RuntimeException("Nao foi possivel conectar em {$ip}:{$port} ({$errstr})");
        }

        stream_set_timeout($fp, 5);

        $len = strlen($data);
        $sent = 0;

        while ($sent < $len) {
            $w = @fwrite($fp, substr($data, $sent, 4096));
            if ($w === false || $w === 0) {
                fclose($fp);
                throw new RuntimeException("Conexao com {$ip}:{$port} foi interrompida durante a impressao.");
            }
            $sent += $w;
        }

        fflush($fp);
        usleep(250000);
        fclose($fp);
    }

    /** USB: envia direto ao spooler do Windows (RAW), sem precisar compartilhar a impressora. */
    private function sendUsb(PrinterModel $printer, string $data): void
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            throw new RuntimeException('Impressao USB so e suportada em Windows.');
        }

        if (!$printer->windows_name) {
            throw new RuntimeException('Impressora USB sem o nome do Windows configurado.');
        }

        $script = base_path('resources/printing/raw-print.ps1');

        if (!is_file($script)) {
            throw new RuntimeException('Arquivo resources/printing/raw-print.ps1 nao encontrado.');
        }

        $tmp = tempnam(sys_get_temp_dir(), 'prn');
        file_put_contents($tmp, $data);

        try {
            [$code, $out, $err] = $this->run([
                $this->powershell(), '-NoProfile', '-NonInteractive', '-ExecutionPolicy', 'Bypass',
                '-File', $script, '-Printer', $printer->windows_name, '-Arquivo', $tmp,
            ], 30);
        } finally {
            @unlink($tmp);
        }

        if ($code !== 0) {
            $msg = trim($err ?: $out);
            throw new RuntimeException($msg !== '' ? $msg : 'Falha ao enviar para a impressora USB.');
        }
    }

    /* ------------------------------------------------------------------
     |  Utilitarios
     ------------------------------------------------------------------ */

    private function powershell(): string
    {
        $path = getenv('SystemRoot') . '\\System32\\WindowsPowerShell\\v1.0\\powershell.exe';

        return is_file($path) ? $path : 'powershell.exe';
    }

    /** @return array{0:int,1:string,2:string} [codigo, stdout, stderr] */
    private function run(array $cmd, int $timeout): array
    {
        $proc = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);

        if (!is_resource($proc)) {
            throw new RuntimeException('Nao foi possivel executar o PowerShell.');
        }

        stream_set_timeout($pipes[1], $timeout);
        $out = stream_get_contents($pipes[1]);
        $err = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        return [proc_close($proc), (string) $out, (string) $err];
    }

    /** Define a largura e seleciona a pagina de codigo PC850 (acentos do portugues). */
    private function prepare(Printer $p, DummyPrintConnector $conn, PrinterModel $printer): void
    {
        $this->cols = in_array((int) $printer->columns, [32, 42, 48], true) ? (int) $printer->columns : 32;

        $conn->write("\x1Bt\x02"); // ESC t 2 = PC850 (Multilingual)
    }

    private function out(Printer $p, string $bytes): void
    {
        $p->getPrintConnector()->write($bytes);
    }

    /** UTF-8 -> CP850 (a impressora usa a tabela PC850). */
    private function t(?string $text): string
    {
        $text = strtr((string) $text, [
            '—' => '-', '–' => '-', '“' => '"', '”' => '"', '‘' => "'", '’' => "'",
            '•' => '*', '…' => '...', '⚠' => '!', '·' => '-', '×' => 'x',
        ]);

        // remove emojis e simbolos que a impressora nao tem
        $text = preg_replace('/[\x{1F000}-\x{1FFFF}\x{2600}-\x{27BF}\x{FE0F}\x{200D}]/u', '', $text);

        $converted = @mb_convert_encoding($text, 'CP850', 'UTF-8');

        return $converted === false ? Str::ascii($text) : $converted;
    }

    private function wrap(?string $text): string
    {
        return wordwrap($this->t($text), $this->cols, "\n", true);
    }

    private function line(string $char): string
    {
        return str_repeat($char, $this->cols) . "\n";
    }

    private function money($value): string
    {
        return 'R$ ' . number_format((float) $value, 2, ',', '.');
    }
}
