import React from 'react';
import { useForm } from '@inertiajs/react';

export default function Step1Account({ errors, onboardingData }) {
  const { data, setData, post, processing } = useForm({
    full_name: onboardingData?.full_name || '',
    email: onboardingData?.email || '',
  });

  function submit(e) {
    e.preventDefault();
    post(route('onboarding.step1.store'));
  }

  return (
    <div className="max-w-lg mx-auto p-6 bg-white shadow rounded">
      <h1 className="text-2xl font-bold mb-4">Step 1: Account Information</h1>
      <form onSubmit={submit}>
        <div className="mb-4">
          <label className="block font-medium">Full Name</label>
          <input
            type="text"
            value={data.full_name}
            onChange={(e) => setData('full_name', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.full_name && <p className="text-red-500 text-sm">{errors.full_name}</p>}
        </div>

        <div className="mb-4">
          <label className="block font-medium">Email</label>
          <input
            type="email"
            value={data.email}
            onChange={(e) => setData('email', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.email && <p className="text-red-500 text-sm">{errors.email}</p>}
        </div>

        <button
          type="submit"
          disabled={processing}
          className="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
        >
          Next
        </button>
      </form>
    </div>
  );
}
