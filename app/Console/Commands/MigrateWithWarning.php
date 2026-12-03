<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class MigrateWithWarning extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sallt:migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run the database migrations, warning instead of failing when the driver is unavailable';

    /**
     * Execute the console command.
     *
     * Migrations are a convenience during `composer create-project`: a fresh
     * app still works without the tables until the database is reachable. A
     * failing migration must never abort create-project, so every failure is
     * reported loudly and the command still returns SUCCESS.
     */
    public function handle(): int
    {
        try {
            Artisan::call('migrate', []);

            $this->output->write(Artisan::output());
        } catch (Throwable $e) {
            // A missing driver surfaces as a QueryException ("could not find
            // driver"); an unsupported connector or an unconfigured connection
            // fails before a PDO connection exists. Same user problem, same fix.
            $this->warnMigrationFailure($e);
        }

        return self::SUCCESS;
    }

    /**
     * Print the loud "your database is not ready" warning.
     */
    protected function warnMigrationFailure(Throwable $e): void
    {
        $this->newLine();
        $this->error('Database migration failed');
        $this->error($e->getMessage());
        $this->line('');
        $this->line('Install the PHP SQLite extension (e.g. php-sqlite3 on');
        $this->line('Debian/Ubuntu), then run: php artisan migrate');
        $this->newLine();
    }
}
