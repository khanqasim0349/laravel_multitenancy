<?php

namespace App\Http\Controllers;

use App\Http\Requests\Onboarding\Step1Request;
use App\Http\Requests\Onboarding\Step2Request;
use App\Http\Requests\Onboarding\Step3Request;
use App\Http\Requests\Onboarding\Step4Request;
use App\Http\Requests\Onboarding\Step5Request;
use App\Http\Requests\Step1AccountInfoRequest;
use App\Http\Requests\Step2PasswordRequest;
use App\Http\Requests\Step3CompanyDetailsRequest;
use App\Http\Requests\Step4BillingInfoRequest;
use App\Services\OnboardingService;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Throwable;

class OnboardingController extends Controller
{
    protected $service;

    public function __construct(OnboardingService $service)
    {
        $this->service = $service;
    }

    /**
     * Step 1 - Account Information
     */
    public function step1()
    {
        return Inertia::render('Onboarding/Step1Account', [
            'session' => $this->service->getCurrentSession(),
        ]);
    }

    public function storeStep1(Step1AccountInfoRequest $request)
    {
        $this->service->saveStep1($request->validated());
        return redirect()->route('onboarding.step2');
    }

    /**
     * Step 2 - Password Setup
     */
    public function step2()
    {
        return Inertia::render('Onboarding/Step2Password', [
            'session' => $this->service->getCurrentSession(),
        ]);
    }

    public function storeStep2(Step2PasswordRequest $request)
    {
        $this->service->saveStep2($request->validated());
        return redirect()->route('onboarding.step3');
    }

    /**
     * Step 3 - Company Details
     */
    public function step3()
    {
        return Inertia::render('Onboarding/Step3Company', [
            'session' => $this->service->getCurrentSession(),
        ]);
    }

    public function storeStep3(Step3CompanyDetailsRequest $request)
    {
        $this->service->saveStep3($request->validated());
        return redirect()->route('onboarding.step4');
    }

    /**
     * Step 4 - Billing Information
     */
    public function step4()
    {
        return Inertia::render('Onboarding/Step4Billing', [
            'session' => $this->service->getCurrentSession(),
        ]);
    }

    public function storeStep4(Step4BillingInfoRequest $request)
    {
        $this->service->saveStep4($request->validated());
        return redirect()->route('onboarding.step5');
    }

    /**
     * Step 5 - Confirmation & Provisioning
     */
    public function step5()
    {
        return Inertia::render('Onboarding/Step5Confirm', [
            'session' => $this->service->getCurrentSession(),
        ]);
    }

    public function complete()
    {
        $this->service->finalizeOnboarding();
        return redirect()->route('login')->with('success', 'Tenant created successfully.');
    }
}
