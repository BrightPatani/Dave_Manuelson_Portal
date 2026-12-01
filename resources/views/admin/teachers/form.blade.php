<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $teacher->exists ? 'Edit teacher' : 'New teacher' }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            <form method="POST" class="bg-white p-6 shadow sm:rounded-lg"
                  action="{{ $teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}">
                @csrf
                @if ($teacher->exists) @method('PUT') @endif

                <div>
                    <x-input-label for="name" value="Full name" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $teacher->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="email" value="Email (used to log in)" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $teacher->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="role" value="Role" />
                    <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @foreach (\App\Enums\RoleName::teacherRoles() as $option)
                            <option value="{{ $option->value }}"
                                @selected(old('role', $teacher->roles->first()?->name) === $option->value)>{{ $option->label() }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>

                @unless ($teacher->exists)
                    <p class="mt-4 text-sm text-gray-600">A temporary password starting with DMA- will be generated and shown once after you save.</p>
                @endunless

                <div class="mt-6 flex items-center gap-4">
                    <x-primary-button>Save</x-primary-button>
                    <a href="{{ route('admin.teachers.index') }}" class="text-sm text-gray-600 underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>