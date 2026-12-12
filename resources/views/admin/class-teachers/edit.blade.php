<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Class teachers (primary)</h2>
            <a href="{{ route('admin.teachers.index') }}" class="text-sm text-indigo-600 underline">Back to teachers</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            <p class="mb-4 text-sm text-gray-600">Each class teacher enters results for every subject in their class. A teacher can take charge of one class only.</p>

            <form method="POST" action="{{ route('admin.class-teachers.update') }}" class="bg-white p-6 shadow sm:rounded-lg">
                @csrf
                @method('PUT')
                <x-input-error :messages="$errors->get('teachers')" class="mb-4" />

                <div class="divide-y divide-gray-100">
                    @forelse ($classes as $class)
                        <div class="flex items-center justify-between gap-4 py-3">
                            <div>
                                <div class="font-medium text-gray-800">{{ $class->name }}</div>
                                <div class="text-xs text-gray-500">{{ $class->students_count }} students</div>
                            </div>
                            <div class="w-64">
                                <select name="teachers[{{ $class->id }}]" class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="">Unassigned</option>
                                    @foreach ($teachers->filter(fn ($t) => $t->is_active || $t->id === $class->class_teacher_id) as $teacher)
                                        <option value="{{ $teacher->id }}"
                                            @selected((string) old('teachers.' . $class->id, $class->class_teacher_id) === (string) $teacher->id)>
                                            {{ $teacher->name }}{{ $teacher->is_active ? '' : ' (disabled)' }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('teachers.' . $class->id)" class="mt-1" />
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-gray-500">No primary classes yet.</p>
                    @endforelse
                </div>

                @if ($classes->isNotEmpty())
                    <div class="mt-6"><x-primary-button>Save class teachers</x-primary-button></div>
                @endif
            </form>
        </div>
    </div>
</x-app-layout>