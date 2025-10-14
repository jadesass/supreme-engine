<?php

namespace Kernery\Main\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Kernery\Main\Facades\AppHelper;
use Symfony\Component\Console\Attribute\AsCommand;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;
use function Laravel\Prompts\progress;

#[AsCommand('kernery:cache:cleanup', 'Cleanup all expired cache file/folder directories')]
class OptimizeCacheCommand extends Command
{
    protected array $optimizeFile = [
        'expiredCount' => 0,
        'expiredSize' => 0,
        'activeCount' => 0,
        'activeSize' => 0,
    ];

    protected FilesystemAdapter | Filesystem $disk;

    public function __construct()
    {
        parent::__construct();

        config([
            'filesystems.disks.rcache' => [

                'driver' => 'local',

                'root' => config('cache.stores.file.path'),
            ],
        ]);

        $this->disk = Storage::disk('rcache');
    }

    public function handle()
    {
        if (! confirm('Are you sure you want to run this command?', false)) {

            return self::FAILURE;
        }

        $this->components->task('Running cleanup on cache directory', fn () => $this->cleanupEmptyFolderDirectories());

        $this->cleanupExpiredCacheFiles();

        $this->displayOperationStatus();

        return self::SUCCESS;
    }

    protected function cleanupEmptyFolderDirectories(): void
    {
        $directories = $this->disk->allDirectories();

        $directoryCount = count($directories);

        while (--$directoryCount >= 0) {

            if (! $this->disk->allFiles($directories[$directoryCount])) {

                $this->disk->deleteDirectory($directories[$directoryCount]);
            }
        }
    }

    protected function cleanupExpiredCacheFiles(): void
    {
        $diskFiles = $this->disk->allFiles();

        $progress = progress(
            label: 'Claeaning expired cache files',
            steps: count($diskFiles),
        );

        $progress->start();

        foreach ($diskFiles as $cachedFile) {

            if (str_starts_with($cachedFile, '.')) {
                continue;
            }

            $fullPath = $this->disk->path($cachedFile);

            $handle = fopen($fullPath, 'r');

            $expire = fread($handle, 10);

            fclose($handle);

            if (time() >= $expire) {

                $this->optimizeFile['expiredSize'] += $this->disk->size($cachedFile);

                $this->disk->delete($cachedFile);

                $this->optimizeFile['expiredCount']++;

            } else {

                $this->optimizeFile['activeCount']++;

                $this->optimizeFile['activeSize'] += $this->disk->size($cachedFile);

            }

            $progress->advance();
        }

        $progress->finish();
    }

    protected function displayOperationStatus()
    {
        $expiredFileSize = AppHelper::readableSizeFormat($this->optimizeFile['expiredCount']);

        $activeFileSize = AppHelper::readableSizeFormat($this->optimizeFile['activeSize']);

        if ($this->optimizeFile['expiredCount']) {

            info("✔ {$this->optimizeFile['expiredCount']} expired cache files removed.");

            info("✔ $expiredFileSize disk cleared");

        } else {

            info('✔ No expired cache file found!');
        }

        info("✔ {$this->optimizeFile['activeCount']} non-expired cache files remaining.");

        info("✔ $activeFileSize disk space taken by non-expired cache files.");

    }
}
