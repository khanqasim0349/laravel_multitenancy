<?php

namespace App\Services;

use App\Interfaces\OnboardingInterface;
use App\Jobs\ProvisionTenantJob;
use App\Models\Status;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class OnboardingService
{
    protected $repo;

    public function __construct(OnboardingInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Create onboarding session (Step 1).
     * Persist resume_token in session so controller / pages can continue the flow.
     *
     * @param  array  $data
     * @return \App\Models\OnboardingSession
     */
    public function saveStep1(array $data)
    {
        return DB::transaction(function () use ($data) {
            try {
                // defensive uniqueness checks (landlord-level)
                if ($this->repo->findByEmail($data['email'] ?? '')) {
                    throw ValidationException::withMessages(['email' => 'Email already used']);
                }

                $payload = [
                    'full_name'    => $data['full_name'],
                    'email'        => $data['email'],
                    'resume_token' => (string) Str::uuid(),
                    'status_id'    => Status::PENDING,
                ];

                $session = $this->repo->create($payload);

                // persist token in session storage for subsequent steps (server session)
                session(['onboarding_token' => $session->resume_token]);

                Log::info('Onboarding Step1 saved', ['onboarding_id' => $session->id, 'email' => $session->email]);

                return $session;
            } catch (\Throwable $e) {
                Log::error('Onboarding Step1 failed', ['error' => $e->getMessage(), 'payload' => $data]);
                throw $e;
            }
        });
    }

    /**
     * Save Step 2 (password). Password is hashed before stored.
     *
     * @param  array  $data
     * @return void
     */
    public function saveStep2(array $data): void
    {
        DB::transaction(function () use ($data) {
            try {
                $token = session('onboarding_token');
                $session = $this->repo->findByToken($token);

                if (! $session) {
                    throw new \RuntimeException('Onboarding session not found');
                }

                $this->repo->updateById($session->id, [
                    'password' => Hash::make($data['password']),
                    'status_id' => Status::PENDING,
                ]);

                Log::info('Onboarding Step2 saved', ['onboarding_id' => $session->id]);
            } catch (\Throwable $e) {
                Log::error('Onboarding Step2 failed', ['error' => $e->getMessage(), 'data' => $data]);
                throw $e;
            }
        });
    }

    /**
     * Save Step 3 (company details: company_name, subdomain)
     *
     * @param  array  $data
     * @return void
     */
    public function saveStep3(array $data): void
    {
        DB::transaction(function () use ($data) {
            try {
                $token = session('onboarding_token');
                $session = $this->repo->findByToken($token);

                if (! $session) {
                    throw new \RuntimeException('Onboarding session not found');
                }

                $subdomain = strtolower(trim($data['subdomain']));

                // Ensure uniqueness across existing tenants and onboarding sessions
                if ($this->repo->findBySubdomain($subdomain)) {
                    throw ValidationException::withMessages(['subdomain' => 'Subdomain already reserved']);
                }

                // update
                $this->repo->updateById($session->id, [
                    'company_name' => $data['company_name'],
                    'subdomain'    => $subdomain,
                    'status_id'    => Status::PENDING,
                ]);

                Log::info('Onboarding Step3 saved', ['onboarding_id' => $session->id, 'subdomain' => $subdomain]);
            } catch (\Throwable $e) {
                Log::error('Onboarding Step3 failed', ['error' => $e->getMessage(), 'data' => $data]);
                throw $e;
            }
        });
    }

    /**
     * Save Step 4 (billing info)
     *
     * @param  array  $data
     * @return void
     */
    public function saveStep4(array $data): void
    {
        DB::transaction(function () use ($data) {
            try {
                $token = session('onboarding_token');
                $session = $this->repo->findByToken($token);

                if (! $session) {
                    throw new \RuntimeException('Onboarding session not found');
                }

                $this->repo->updateById($session->id, [
                    'billing_name'    => $data['billing_name'],
                    'billing_address' => $data['address'] ?? $data['billing_address'] ?? null,
                    'billing_country' => $data['country'] ?? $data['billing_country'] ?? null,
                    'billing_phone'   => $data['phone'] ?? $data['billing_phone'] ?? null,
                    'status_id'       => Status::PENDING,
                ]);

                Log::info('Onboarding Step4 saved', ['onboarding_id' => $session->id]);
            } catch (\Throwable $e) {
                Log::error('Onboarding Step4 failed', ['error' => $e->getMessage(), 'data' => $data]);
                throw $e;
            }
        });
    }

    /**
     * Finalize onboarding and dispatch provisioning job.
     *
     * @return void
     */
    public function finalizeOnboarding(): void
    {
        DB::transaction(function () {
            try {
                $token = session('onboarding_token');
                $session = $this->repo->findByToken($token);

                if (! $session) {
                    throw new \RuntimeException('Onboarding session not found');
                }

                // set status to provisioning
                $this->repo->updateById($session->id, [
                    'status_id' => Status::PROVISIONING,
                ]);

                // dispatch provisioning job with the onboarding session id
                ProvisionTenantJob::dispatch($session->id);

                Log::info('Provisioning job dispatched', ['onboarding_id' => $session->id]);
            } catch (\Throwable $e) {
                Log::error('Failed to finalize onboarding', ['error' => $e->getMessage()]);
                // we let exception bubble so controller shows error
                throw $e;
            }
        });
    }

    /**
     * Utility to get current session (from server session token).
     */
    public function getCurrentSession()
    {
        $token = session('onboarding_token');
        if (! $token) {
            return null;
        }

        return $this->repo->findByToken($token);
    }
}
