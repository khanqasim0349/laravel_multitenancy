<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class TenantAdminSeeder extends Seeder
{
    public function run(): void
    {
        try {
            User::updateOrCreate(
                ['email' => config('tenant.admin.email')],
                [
                    'name'     => config('tenant.admin.name'),
                    'password' => Hash::make(config('tenant.admin.password')),
                    'role'     => 'admin'
                ]
            );

            Log::info("Tenant admin user seeded successfully using Eloquent.");
        } catch (\Throwable $e) {
            Log::error("Failed to seed tenant admin user: {$e->getMessage()}");
            throw $e;
        }
    }
}
