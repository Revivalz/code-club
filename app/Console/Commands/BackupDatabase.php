<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'db:backup {--keep=14 : How many days of backups to keep}';
    protected $description = 'Create a PostgreSQL backup (pg_dump custom format) in storage/app/backups';

    public function handle(): int
    {
        $cfg = config('database.connections.pgsql');
        $dir = storage_path('app/backups');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $file = $dir . '/code_club_' . now()->format('Y-m-d_His') . '.dump';

        $process = new Process(
            ['pg_dump', '-h', $cfg['host'], '-p', (string) $cfg['port'], '-U', $cfg['username'], '-Fc', '-f', $file, $cfg['database']],
            null,
            ['PGPASSWORD' => $cfg['password']]
        );
        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful()) {
            @unlink($file);
            $this->error('Backup failed: ' . trim($process->getErrorOutput()));
            return self::FAILURE;
        }

        $this->info('Backup created: ' . $file);

        // Delete old backups
        $limit = now()->subDays((int) $this->option('keep'))->getTimestamp();
        foreach (glob($dir . '/code_club_*.dump') as $old) {
            if (filemtime($old) < $limit) {
                unlink($old);
            }
        }

        return self::SUCCESS;
    }
}
