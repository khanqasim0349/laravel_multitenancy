<?php
namespace App\Interfaces;
use App\Models\Onboarding;
use App\Models\OnboardingSession;

interface OnboardingInterface{
    public function create(array $data): OnboardingSession;
    public function updateById(int $id, array $data): bool;
    public function findByToken(string $token): ?OnboardingSession;
    public function findByEmail(string $email): ?OnboardingSession;
    public function findBySubdomain(string $subdomain): ?OnboardingSession;
    public function find(int $id): ?OnboardingSession;
    
}