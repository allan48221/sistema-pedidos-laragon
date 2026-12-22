<?php

namespace App\Console\Commands;

use App\Models\BackupSetting;
use App\Services\BackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class RunScheduledBackup extends Command
{
    protected $signature = 'backup:run-scheduled';

    protected $description = 'Executa o backup automático quando chegou a hora programada';

    public function handle(BackupService $backup): int
    {
        if (! Schema::hasTable('backup_settings')) {
            return self::SUCCESS;
        }

        $config = BackupSetting::current();

        if (! $config->isDue()) {
            return self::SUCCESS;
        }

        $lock = Cache::lock('backup-sistema', 7200);

        if (! $lock->get()) {
            return self::SUCCESS;
        }

        try {
            // Marca a tentativa antes: se falhar, não repete a cada minuto
            $config->update(['last_run_at' => now(), 'last_status' => 'rodando', 'last_message' => null]);

            $arquivo = $backup->criar('backup');
            $backup->limparAntigos((int) $config->keep);

            $config->update(['last_status' => 'ok', 'last_message' => $arquivo]);
        } catch (\Throwable $e) {
            report($e);
            $config->update(['last_status' => 'erro', 'last_message' => $e->getMessage()]);
            $this->error($e->getMessage());

            return self::FAILURE;
        } finally {
            $lock->release();
        }

        return self::SUCCESS;
    }
}