import React from 'react';
import { useForm } from '@inertiajs/react';

export default function Step2Password({ errors }) {
  const { data, setData, post, processing } = useForm({
    password: '',
    password_confirmation: '',
  });

  function submit(e) {
    e.preventDefault();
    post(route('onboarding.step2.store'));
  }

  return (
    <div className="max-w-lg mx-auto p-6 bg-white shadow rounded">
      <h1 className="text-2xl font-bold mb-4">Step 2: Password Setup</h1>
      <form onSubmit={submit}>
        <div className="mb-4">
          <label className="block font-medium">Password</label>
          <input
            type="password"
            value={data.password}
            onChange={(e) => setData('password', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.password && <p className="text-red-500 text-sm">{errors.password}</p>}
        </div>

        <div className="mb-4">
          <label className="block font-medium">Confirm Password</label>
          <input
            type="password"
            value={data.password_confirmation}
            onChange={(e) => setData('password_confirmation', e.target.value)}
            className="border p-2 w-full"
          />
          {errors.password_confirmation && (
            <p className="text-red-500 text-sm">{errors.password_confirmation}</p>
          )}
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
