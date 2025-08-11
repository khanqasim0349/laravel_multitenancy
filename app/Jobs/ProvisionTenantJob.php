<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\OnboardingSession;
use App\Models\Status;
use Spatie\Multitenancy\Models\Tenant as SpatieTenant;
use Spatie\Multitenancy\Actions\MakeTenantCurrentAction;
use Spatie\Multitenancy\Actions\ForgetCurrentTenantAction;

class ProvisionTenantJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $sessionId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $sessionId)
    {
        $this->sessionId = $sessionId;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $session = OnboardingSession::find($this->sessionId);

        if (! $session) {
            Log::error("ProvisionTenantJob: onboarding session not found: {$this->sessionId}");
            return;
        }

        DB::transaction(function () use ($session) {
            try {
                // 1) create tenant record in landlord (Spatie Tenant model)
                $tenant = SpatieTenant::create([
                    'id' => $session->subdomain,
                    'domain' => $session->subdomain . '.myapp.test',
                    'database' => 'tenant_' . $session->subdomain,
                    'data' => [],
                ]);

                Log::info('ProvisionTenantJob: tenant record created', ['tenant_id' => $tenant->id]);

                // 2) create tenant database
                $dbName = $tenant->database;
                DB::statement("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                Log::info("ProvisionTenantJob: database created: {$dbName}");

                // 3) switch tenant context (so Spatie updates tenant connection to point to the DB)
                app(MakeTenantCurrentAction::class)->execute($tenant);

                Log::info('ProvisionTenantJob: tenant made current', ['tenant' => $tenant->id]);

                // 4) run tenant migrations (tenant-specific migration folder)
                Artisan::call('migrate', [
                    '--database' => 'tenant',
                    '--path' => 'database/migrations/tenant',
                    '--force' => true,
                ]);
                Log::info('ProvisionTenantJob: tenant migrations run', ['output' => Artisan::output()]);

                // 5) seed admin user inside tenant DB (assumes TenantAdminSeeder reads config('tenant.admin') or similar)
                // We pass onboarding data via config so seeder can pick it up (alternatively pass session values to seeder)
                config(['tenant.admin' => [
                    'name' => $session->full_name,
                    'email' => $session->email,
                    // password: if session.password is hashed, seeder should use it accordingly.
                    // here we pass plain password only if you stored it plain (we hashed it earlier),
                    // so seed with hashed password or regenerate temporary password as needed.
                    'password' => $session->password, // expected hashed already
                ]]);

                Artisan::call('db:seed', [
                    '--class' => 'TenantAdminSeeder',
                    '--force' => true,
                ]);
                Log::info('ProvisionTenantJob: tenant admin seeded', ['output' => Artisan::output()]);

                // 6) update onboarding session status to completed
                $session->update(['status_id' => Status::COMPLETED]);
                Log::info('ProvisionTenantJob: onboarding session marked completed', ['onboarding_id' => $session->id]);

                // 7) forget current tenant (clean up)
                app(ForgetCurrentTenantAction::class)->execute();
            } catch (\Throwable $e) {
                Log::error('ProvisionTenantJob failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'onboarding_id' => $session->id,
                ]);

                // mark failed
                try {
                    $session->update(['status_id' => Status::FAILED]);
                } catch (\Throwable $inner) {
                    Log::error('ProvisionTenantJob: failed to mark onboarding as failed', ['error' => $inner->getMessage()]);
                }

                // rethrow to allow job retry/failure handling
                throw $e;
            }
        });
    }
}
