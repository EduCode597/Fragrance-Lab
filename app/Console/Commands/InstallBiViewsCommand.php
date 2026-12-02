<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class InstallBiViewsCommand extends Command
{
    protected $signature = 'bi:install-views';

    protected $description = 'Install or replace the read-only Power BI SQL views (vw_bi_sales_fact, vw_bi_products_dim, vw_bi_customers_dim)';

    public function handle(): int
    {
        $sqlPath = database_path('sql/bi_views.sql');
        if (! is_file($sqlPath)) {
            $this->error("BI views SQL file not found at {$sqlPath}");

            return self::FAILURE;
        }

        $sql = file_get_contents($sqlPath);
        if ($sql === false) {
            $this->error("Could not read {$sqlPath}");

            return self::FAILURE;
        }

        // Split statements cleanly on semicolons so both SQLite and MariaDB execute each DDL statement
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            fn (string $stmt) => $stmt !== '' && ! preg_match('/^(--.*(\r?\n|$))+$/', $stmt)
        );

        foreach ($statements as $statement) {
            DB::unprepared($statement.';');
        }

        $this->info('Installed Power BI SQL views: vw_bi_sales_fact, vw_bi_products_dim, vw_bi_customers_dim.');

        return self::SUCCESS;
    }
}
