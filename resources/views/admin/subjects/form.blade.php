<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $subject->exists ? 'Edit subject' : 'New subject' }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" class="bg-white p-6 shadow sm:rounded-lg"
                  action="{{ $subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}">
                @csrf
                @if ($subject->exists) @method('PUT') @endif

                <div>
                    <x-input-label for="name" value="Subject name" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $subject->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="code" value="Code (must be unique, for example MTH-S)" />
                    <x-text-input id="code" name="code" class="mt-1 block w-full" :value="old('code', $subject->code)" required />
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="section" value="Taught in" />
                    <select id="section" name="section" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @foreach (\App\Enums\SubjectSection::cases() as $option)
                            <option value="{{ $option->value }}" @selected(old('section', $subject->section?->value) === $option->value)>{{ ucfirst($option->value) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('section')" class="mt-2" />
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <x-primary-button>Save</x-primary-button>
                    <a href="{{ route('admin.subjects.index') }}" class="text-sm text-gray-600 underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>