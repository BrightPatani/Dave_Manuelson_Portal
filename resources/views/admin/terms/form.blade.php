<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $term->exists ? 'Edit term' : 'New term' }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" class="bg-white p-6 shadow sm:rounded-lg"
                  action="{{ $term->exists ? route('admin.terms.update', $term) : route('admin.terms.store') }}">
                @csrf
                @if ($term->exists) @method('PUT') @endif

                <div>
                    <x-input-label for="session" value="Session (for example 2026/2027)" />
                    <x-text-input id="session" name="session" class="mt-1 block w-full" :value="old('session', $term->session)" required />
                    <x-input-error :messages="$errors->get('session')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="term" value="Term" />
                    <select id="term" name="term" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @foreach (\App\Enums\TermName::cases() as $option)
                            <option value="{{ $option->value }}" @selected(old('term', $term->term?->value) === $option->value)>{{ $option->label() }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('term')" class="mt-2" />
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <x-primary-button>Save</x-primary-button>
                    <a href="{{ route('admin.terms.index') }}" class="text-sm text-gray-600 underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>