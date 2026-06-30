<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DatabaseBackup extends Command
{
    protected $signature = 'db:backup';
    protected $description = 'Create a database backup dump';

    public function handle(): int
    {
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');

        $filename = 'backup-' . $dbName . '-' . now()->format('Y-m-d_H-i-s') . '.sql';
        $path = storage_path('backups/' . $filename);

        if (!is_dir(storage_path('backups'))) {
            mkdir(storage_path('backups'), 0755, true);
        }

        $command = sprintf(
            'mysqldump --host=%s --user=%s --password=%s %s > %s 2>&1',
            escapeshellarg($dbHost),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbName),
            escapeshellarg($path)
        );

        $output = null;
        $resultCode = null;
        exec($command, $output, $resultCode);

        if ($resultCode !== 0) {
            $this->error('Backup failed: ' . implode("\n", $output));
            return self::FAILURE;
        }

        $this->info("Backup created: {$filename}");

        // Clean backups older than 30 days
        $this->cleanOldBackups();

        return self::SUCCESS;
    }

    protected function cleanOldBackups(): void
    {
        $files = glob(storage_path('backups/*.sql'));
        $now = now();

        foreach ($files as $file) {
            if ($now->diffInDays(filemtime($file)) > 30) {
                unlink($file);
                $this->info("Removed old backup: " . basename($file));
            }
        }
    }
}
