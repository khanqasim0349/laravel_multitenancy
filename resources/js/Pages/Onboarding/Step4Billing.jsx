import React from 'react';
import { useForm } from '@inertiajs/react';

export default function Step4Billing({ errors }) {
  const { data, setData, post, processing } = useForm({
    billing_name: '',
    address: '',
    country: '',
    phone: '',
  });

  function submit(e) {
    e.preventDefault();
    post(route('onboarding.step4.store'));
  }

  return (
    <div className="max-w-lg mx-auto p-6 bg-white shadow rounded">
      <h1 className="text-2xl font-bold mb-4">Step 4: Billing Information</h1>
      <form onSubmit={submit}>
        <div className="mb-4">
          <label className="block font-medium">Billing Name</label>
          <input
            type="text"
            value={data.billing_name}
            onChange={(e) => setData('billing_name', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.billing_name && <p className="text-red-500 text-sm">{errors.billing_name}</p>}
        </div>

        <div className="mb-4">
          <label className="block font-medium">Address</label>
          <input
            type="text"
            value={data.address}
            onChange={(e) => setData('address', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.address && <p className="text-red-500 text-sm">{errors.address}</p>}
        </div>

        <div className="mb-4">
          <label className="block font-medium">Country</label>
          <input
            type="text"
            value={data.country}
            onChange={(e) => setData('country', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.country && <p className="text-red-500 text-sm">{errors.country}</p>}
        </div>

        <div className="mb-4">
          <label className="block font-medium">Phone</label>
          <input
            type="text"
            value={data.phone}
            onChange={(e) => setData('phone', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.phone && <p className="text-red-500 text-sm">{errors.phone}</p>}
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
