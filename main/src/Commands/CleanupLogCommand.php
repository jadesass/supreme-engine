<?php

namespace Kernery\Main\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand('kernery:log:cleanup', 'Cleanup all log files within the storage/logs')]
class CleanupLogCommand extends Command
{
    public function handle(Filesystem $filesystem): int
    {
        $logDirectory = storage_path('logs');

        if (! $filesystem->isDirectory($logDirectory)) {

            return self::FAILURE;
        }

        $allLogs = $filesystem->allFiles($logDirectory);

        if (empty($allLogs)) {

            $this->components->info('No log file found.');

            return self::FAILURE;

        }

        $this->newLine();

        $this->components->task('Cleanup log files in progress', function () use ($allLogs, $filesystem) {
            foreach ($allLogs as $file) {
                $this->components->info(sprintf('Deleting [%s]', $file->getPathname()));
                $filesystem->delete($file->getPathname());
            }
        });

        $this->components->info('✔ Log files cleanup successful!');

        return self::SUCCESS;

    }
}
