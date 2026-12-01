@if (session('credentials'))
    @php $c = session('credentials'); @endphp
    <div x-data="{ copied: false }" class="mb-4 rounded-md border border-yellow-300 bg-yellow-50 p-4 text-sm text-yellow-900">
        <p class="font-semibold">Login details for {{ $c['name'] }}. This is shown once, so copy it now.</p>
        <p class="mt-2">Email: <strong>{{ $c['email'] }}</strong></p>
        <p>Temporary password: <strong class="font-mono text-base">{{ $c['password'] }}</strong></p>
        <p class="mt-2">The teacher must change this password the first time they log in.</p>
        <button type="button" class="mt-3 text-indigo-700 underline"
                x-on:click="navigator.clipboard.writeText(@js("Email: {$c['email']}\nPassword: {$c['password']}")); copied = true">
            <span x-show="!copied">Copy login details</span>
            <span x-show="copied">Copied</span>
        </button>
    </div>
@endif