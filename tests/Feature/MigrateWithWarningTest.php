<?php

namespace Tests\Feature;

use Illuminate\Contracts\Console\Kernel;
use Symfony\Component\Console\Output\BufferedOutput;
use Tests\TestCase;

class MigrateWithWarningTest extends TestCase
{
    /**
     * A create-project run must survive a database it cannot reach: the
     * command shouts about it and still returns a success status.
     */
    public function test_it_warns_and_succeeds_when_db_connection_uses_a_missing_driver(): void
    {
        // DB_CONNECTION resolves to database.default: point it at a
        // connection whose driver this PHP build does not have.
        config([
            'database.default' => 'sallt_missing_driver',
            'database.connections.sallt_missing_driver' => [
                'driver' => 'sallt_missing_driver',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);

        $output = new BufferedOutput;

        $status = $this->app[Kernel::class]->call('sallt:migrate', [], $output);

        $text = $output->fetch();

        $this->assertSame(0, $status, $text);
        $this->assertStringContainsString('Database migration failed', $text);
        $this->assertStringContainsString('sallt_missing_driver', $text);
        $this->assertStringContainsString('php-sqlite3', $text);
        $this->assertStringContainsString('php artisan migrate', $text);
    }
}
