<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\ExecutableFinder;
use ZipArchive;
use RuntimeException;

class CreateProjectTrackBackup extends Command
{
    protected $signature = 'bni:backup {type=all : database, documents, or all}';
    protected $description = 'Create a protected database and/or document backup archive.';

    public function handle(): int
    {
        $type = $this->argument('type');
        if (! in_array($type, ['database', 'documents', 'all'], true)) {
            $this->error('Backup type must be database, documents, or all.');
            return self::FAILURE;
        }

        $directory = storage_path('app/private/backups');
        File::ensureDirectoryExists($directory, 0700, true);
        @chmod($directory, 0700);
        $stamp = now()->format('Ymd_His');
        $files = [];
        try {
            if (in_array($type, ['database', 'all'], true)) $files[] = $this->databaseBackup($directory, $stamp);
            if (in_array($type, ['documents', 'all'], true)) $files[] = $this->documentBackup($directory, $stamp);
            foreach ($files as $file) $this->info($file);
            return self::SUCCESS;
        } catch (\Throwable $exception) {
            report($exception);
            $this->error('Backup failed: '.$exception->getMessage());
            return self::FAILURE;
        }
    }

    private function databaseBackup(string $directory, string $stamp): string
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $driver = $config['driver'] ?? '';
        $path = $directory.'/database_'.$stamp.($driver === 'sqlite' ? '.sqlite' : '.sql');

        if ($driver === 'sqlite') {
            $source = $config['database'] ?? null;
            if (! $source || ! is_file($source)) throw new RuntimeException('SQLite database file was not found.');
            if (! copy($source, $path)) throw new RuntimeException('Could not copy the SQLite database.');
        } elseif ($driver === 'mysql') {
            $binary = (new ExecutableFinder())->find('mysqldump');
            if ($binary === '') throw new RuntimeException('mysqldump is not installed on the server.');
            $args = [$binary, '--single-transaction', '--quick', '--skip-lock-tables', '--host='.($config['host'] ?? '127.0.0.1'), '--port='.(string)($config['port'] ?? 3306), '--user='.($config['username'] ?? ''), '--result-file='.$path, (string)($config['database'] ?? '')];
            $process = new Process($args, base_path(), ['MYSQL_PWD' => $config['password'] ?? '']);
            $process->setTimeout(3600)->run();
            if (! $process->isSuccessful()) throw new RuntimeException('mysqldump failed: '.str($process->getErrorOutput())->limit(500));
        } elseif ($driver === 'pgsql') {
            $binary = (new ExecutableFinder())->find('pg_dump');
            if ($binary === '') throw new RuntimeException('pg_dump is not installed on the server.');
            $process = new Process([$binary, '--format=plain', '--no-owner', '--host='.($config['host'] ?? '127.0.0.1'), '--port='.(string)($config['port'] ?? 5432), '--username='.($config['username'] ?? ''), '--file='.$path, (string)($config['database'] ?? '')], base_path(), ['PGPASSWORD' => $config['password'] ?? '']);
            $process->setTimeout(3600)->run();
            if (! $process->isSuccessful()) throw new RuntimeException('pg_dump failed: '.str($process->getErrorOutput())->limit(500));
        } else {
            throw new RuntimeException('Unsupported database driver for backup: '.$driver);
        }
        @chmod($path, 0600);
        return $path;
    }

    private function documentBackup(string $directory, string $stamp): string
    {
        if (! class_exists(ZipArchive::class)) throw new RuntimeException('PHP ZipArchive extension is required for document backups.');
        $path = $directory.'/documents_'.$stamp.'.zip';
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException('Could not create document archive.');
        foreach ([storage_path('app/private') => 'private', storage_path('app/public') => 'public'] as $root => $prefix) {
            if (! is_dir($root)) continue;
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if (! $file->isFile()) continue;
                $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                if ($prefix === 'private' && str_starts_with($relative, 'backups/')) continue;
                $zip->addFile($file->getPathname(), $prefix.'/'.$relative);
            }
        }
        $zip->close();
        @chmod($path, 0600);
        return $path;
    }
}
