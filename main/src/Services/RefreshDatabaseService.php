<?php

namespace Kernery\Main\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

class RefreshDatabaseService
{
    public function ignoreTables(): array
    {
        return [
            'users',
            'pages',
            'settings',
        ];
    }

    public function executeService(array $exclude = [])
    {
        $exclude = array_merge($exclude, $this->ignoreTables());

        try {

            $tables = DB::connection()->getDoctrineSchemaManager()->listTableNames();

            $tables = array_diff($tables, $exclude);

        } catch (Throwable) {
            $tables = [];
        }

        if (empty($tables)) {
            return false;
        }

        Schema::disableForeignKeyConstraints();

        foreach (Arr::except($tables, 'settings') as $table) {

            DB::table($table)->truncate();
        }

        Schema::enableForeignKeyConstraints();

        if (in_array('settings', $tables)) {

            // Exclude settings key value for database tables that are not prunable for this service operation
        }

        if (in_array('media_files', $tables)) {

            File::cleanDirectory(Storage::disk()->path(''));
        }

        return true;
    }
}
