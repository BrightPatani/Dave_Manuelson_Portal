<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $class->exists ? 'Edit class' : 'New class' }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" class="bg-white p-6 shadow sm:rounded-lg"
                  action="{{ $class->exists ? route('admin.classes.update', $class) : route('admin.classes.store') }}">
                @csrf
                @if ($class->exists) @method('PUT') @endif

                <div>
                    <x-input-label for="name" value="Class name" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $class->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="section" value="Section" />
                    @if ($class->exists)
                        <p class="mt-1 text-gray-700">{{ $class->section->label() }} (cannot be changed)</p>
                    @else
                        <select id="section" name="section" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @foreach (\App\Enums\Section::cases() as $section)
                                <option value="{{ $section->value }}" @selected(old('section') === $section->value)>{{ $section->label() }}</option>
                            @endforeach
                        </select>
                    @endif
                    <x-input-error :messages="$errors->get('section')" class="mt-2" />
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <x-primary-button>Save</x-primary-button>
                    <a href="{{ route('admin.classes.index') }}" class="text-sm text-gray-600 underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>