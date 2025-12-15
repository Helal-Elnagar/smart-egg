<x-gateways::layouts.master>
    <div class="p-6">
        <h1 class="text-2xl">Paymob Diagnostics</h1>

        <div class="mt-4">
            <div>Status: <strong>{{ $status }}</strong></div>
            @if($message)
                <div class="text-red-600 mt-2">{{ $message }}</div>
            @endif
        </div>

        <div class="mt-6">
            <h2 class="text-xl">HTTP Config</h2>
            <pre class="mt-2 border p-2">{{ print_r($config['http'] ?? [], true) }}</pre>
        </div>

        <div class="mt-6">
            <h2 class="text-xl">Runtime</h2>
            <pre class="mt-2 border p-2">{{ print_r($runtime ?? [], true) }}</pre>
        </div>

        <div class="mt-6">
            <a href="{{ route('gateways.index') }}" class="underline">Back to Test Form</a>
        </div>
    </div>
</x-gateways::layouts.master>
