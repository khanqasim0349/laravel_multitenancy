import React from 'react';
import { useForm } from '@inertiajs/react';

export default function Step5Confirm({ onboardingData }) {
  const { post, processing } = useForm({});

  function submit(e) {
    e.preventDefault();
    post(route('onboarding.step5.store'));
  }

  return (
    <div className="max-w-lg mx-auto p-6 bg-white shadow rounded">
      <h1 className="text-2xl font-bold mb-4">Step 5: Confirm & Provision</h1>
      <div className="mb-6">
        <p className="mb-2"><strong>Name:</strong> {onboardingData.full_name}</p>
        <p className="mb-2"><strong>Email:</strong> {onboardingData.email}</p>
        <p className="mb-2"><strong>Company:</strong> {onboardingData.company_name}</p>
        <p className="mb-2"><strong>Subdomain:</strong> {onboardingData.subdomain}.myapp.test</p>
        <p className="mb-2"><strong>Billing Name:</strong> {onboardingData.billing_name}</p>
      </div>

      <form onSubmit={submit}>
        <button
          type="submit"
          disabled={processing}
          className="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600"
        >
          Confirm & Create Tenant
        </button>
      </form>
    </div>
  );
}
