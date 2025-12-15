<x-gateways::layouts.master>
    <div class="p-6">
        <h1 class="text-2xl">Payment Failed</h1>
        <p>We could not process your payment. Please try again.</p>
        <input type="hidden" name="project_failed" value="project_failed">
        @if(session('error'))
            <div class="text-red-600 mt-2">{{ session('error') }}</div>
        @endif
    </div>
</x-gateways::layouts.master>
