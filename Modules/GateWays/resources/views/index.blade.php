<x-gateways::layouts.master>
    <div class="p-6">
        <h1 class="text-2xl">{{ $title }}</h1>

        <form method="POST" action="{{ route($payRoute) }}" class="mt-4 grid gap-3">
            @csrf
            <label class="grid gap-1">
                <span>Amount (cents)</span>
                <input type="number" name="amount_cents" value="1000" min="100" class="border p-2" required>
            </label>

            <label class="grid gap-1">
                <span>Currency</span>
                <input type="text" name="currency" value="{{ $currency }}" class="border p-2">
            </label>

            <div class="grid gap-3">
                <span>Billing Data</span>
                <div class="grid gap-2 grid-cols-2">
                    <input type="text" name="billing_data[first_name]" placeholder="First Name" class="border p-2" value="Test">
                    <input type="text" name="billing_data[last_name]" placeholder="Last Name" class="border p-2" value="User">
                    <input type="email" name="billing_data[email]" placeholder="Email" class="border p-2" value="test@example.com">
                    <input type="text" name="billing_data[phone_number]" placeholder="Phone" class="border p-2" value="01000000000">
                    <input type="text" name="billing_data[street]" placeholder="Street" class="border p-2" value="Street 1">
                    <input type="text" name="billing_data[building]" placeholder="Building" class="border p-2" value="10">
                    <input type="text" name="billing_data[apartment]" placeholder="Apartment" class="border p-2" value="1">
                    <input type="text" name="billing_data[floor]" placeholder="Floor" class="border p-2" value="1">
                    <input type="text" name="billing_data[shipping_method]" placeholder="Shipping Method" class="border p-2" value="Courier">
                    <input type="text" name="billing_data[postal_code]" placeholder="Postal Code" class="border p-2" value="0000">
                    <input type="text" name="billing_data[city]" placeholder="City" class="border p-2" value="Cairo">
                    <input type="text" name="billing_data[country]" placeholder="Country" class="border p-2" value="EG">
                    <input type="text" name="billing_data[state]" placeholder="State" class="border p-2" value="CAI">
                </div>
            </div>

            <button type="submit" class="bg-black text-white p-2 rounded">Start Payment</button>
        </form>

        <div class="mt-6 grid gap-2">
            <div>Success Redirect: <code>{{ config('gateways.success_redirect') }}</code></div>
            <div>Error Redirect: <code>{{ config('gateways.error_redirect') }}</code></div>
            @if(session('error'))
                <div class="text-red-600">{{ session('error') }}</div>
            @endif
            <a href="{{ route($diagnosticsRoute) }}" class="underline">Run Diagnostics</a>
        </div>
    </div>
</x-gateways::layouts.master>
