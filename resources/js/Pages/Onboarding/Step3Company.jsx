import React from 'react';
import { useForm } from '@inertiajs/react';

export default function Step3Company({ errors }) {
  const { data, setData, post, processing } = useForm({
    company_name: '',
    subdomain: '',
    industry: '',
    company_size: '',
  });

  function submit(e) {
    e.preventDefault();
    post(route('onboarding.step3.store'));
  }

  return (
    <div className="max-w-lg mx-auto p-6 bg-white shadow rounded">
      <h1 className="text-2xl font-bold mb-4">Step 3: Company Details</h1>
      <form onSubmit={submit}>
        <div className="mb-4">
          <label className="block font-medium">Company Name</label>
          <input
            type="text"
            value={data.company_name}
            onChange={(e) => setData('company_name', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.company_name && <p className="text-red-500 text-sm">{errors.company_name}</p>}
        </div>

        <div className="mb-4">
          <label className="block font-medium">Subdomain</label>
          <input
            type="text"
            value={data.subdomain}
            onChange={(e) => setData('subdomain', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.subdomain && <p className="text-red-500 text-sm">{errors.subdomain}</p>}
        </div>

        <div className="mb-4">
          <label className="block font-medium">Industry (optional)</label>
          <input
            type="text"
            value={data.industry}
            onChange={(e) => setData('industry', e.target.value)}
            className="border p-2 w-full"
          />
        </div>

        <div className="mb-4">
          <label className="block font-medium">Company Size (optional)</label>
          <input
            type="text"
            value={data.company_size}
            onChange={(e) => setData('company_size', e.target.value)}
            className="border p-2 w-full"
          />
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
