<?php

namespace Kernery\Main\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

use function Laravel\Prompts\confirm;

#[AsCommand('kernery:install', 'Install, publish and migrate app.')]
class InstallAppCommand extends Command
{
    public function handle()
    {
        if (! confirm('Do you want to proceed with the installation process?', false)) {

            return self::FAILURE;
        }

        $this->components->info('Starting installation...');

        $this->components->info('Running core migration...');

        $this->call('migrate:fresh');

        $this->components->info('Migration completed!');
    }
}
