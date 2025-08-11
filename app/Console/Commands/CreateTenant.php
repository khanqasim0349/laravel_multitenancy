<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Models\Tenant;

class CreateTenant extends Command
{
    protected $signature = 'tenant:create {id} {database}';
    protected $description = 'Create a new tenant with database and run migrations';

    public function handle()
    {
        $id = $this->argument('id');
        $database = $this->argument('database');

        // 1. Create tenant in landlord DB
        $tenant = Tenant::create([
            'id' => $id,
            'domain' => $id . '.yourapp.test', // example domain
            'data' => [
                'database' => $database
            ]
        ]);
        $this->info("Tenant [$id] created in landlord DB.");

        // 2. Create tenant database
        DB::statement("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
        $this->info("Database [$database] created.");

        // 3. Switch to tenant DB
        app(\Spatie\Multitenancy\Actions\MakeTenantCurrentAction::class)->execute($tenant);

        // 4. Run tenant migrations
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant', // relative path
            '--force' => true
        ]);
        $this->info("Migrations run for tenant [$id].");

        return Command::SUCCESS;
    }
}
