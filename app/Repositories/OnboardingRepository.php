<?php

namespace App\Repositories;

use App\Interfaces\OnboardingInterface;
use App\Models\Onboarding;
use App\Models\OnboardingSession;

class OnboardingRepository implements OnboardingInterface
{
   public function create(array $data): OnboardingSession
    {
        return OnboardingSession::create($data);
    }

    public function updateById(int $id, array $data): bool
    {
        return OnboardingSession::where('id', $id)->update($data) > 0;
    }

    public function findByToken(string $token): ?OnboardingSession
    {
        return OnboardingSession::where('resume_token', $token)->first();
    }

    public function findByEmail(string $email): ?OnboardingSession
    {
        return OnboardingSession::where('email', $email)->first();
    }

    public function findBySubdomain(string $subdomain): ?OnboardingSession
    {
        return OnboardingSession::where('subdomain', $subdomain)->first();
    }

    public function find(int $id): ?OnboardingSession
    {
        return OnboardingSession::find($id);
    }
}
