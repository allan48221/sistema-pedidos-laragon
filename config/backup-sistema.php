<?php

return [
    // Pasta onde os backups são gravados.
    // No cliente, sugestão: BACKUP_PATH=C:\kit-pedidos\backups (fora da pasta do sistema)
    'pasta' => env('BACKUP_PATH', base_path('backups')),

    // Caminhos do dump e do cliente do banco (se vazio, o sistema procura sozinho)
    'dump_bin'   => env('BACKUP_DUMP_BIN'),
    'client_bin' => env('BACKUP_MYSQL_BIN'),

    // Tabelas temporárias: entram só a estrutura, sem os dados
    'ignorar_tabelas' => ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'],

    // Pasta de imagens enviadas
    'uploads' => storage_path('app/public'),
];