<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Subject teachers (secondary)</h2>
            <a href="{{ route('admin.teachers.index') }}" class="text-sm text-indigo-600 underline">Back to teachers</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.flash')

            @if ($classes->isEmpty())
                <p class="bg-white p-6 shadow sm:rounded-lg text-gray-600">No secondary classes yet. Create them under Classes first.</p>
            @else
                {{-- Part 1: one class at a time --}}
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <form method="GET" action="{{ route('admin.assignments.index') }}" class="flex items-center gap-3">
                        <label for="class" class="font-medium text-gray-800">Class</label>
                        <select id="class" name="class" onchange="this.form.submit()" class="border-gray-300 rounded-md shadow-sm text-sm">
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected($selected->id === $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                        <noscript><x-primary-button>Go</x-primary-button></noscript>
                    </form>

                    <form method="POST" action="{{ route('admin.assignments.update-class', $selected) }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        <x-input-error :messages="$errors->get('teachers')" class="mb-3" />

                        <div class="divide-y divide-gray-100">
                            @foreach ($subjects as $subject)
                                @php $currentId = $current[$subject->id] ?? null; @endphp
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <div class="font-medium text-gray-800">{{ $subject->name }}
                                        <span class="text-xs text-gray-500">{{ $subject->code }}</span>
                                    </div>
                                    <select name="teachers[{{ $subject->id }}]" class="w-64 border-gray-300 rounded-md shadow-sm text-sm">
                                        <option value="">Unassigned</option>
                                        @foreach ($teachers->filter(fn ($t) => $t->is_active || $t->id === $currentId) as $teacher)
                                            <option value="{{ $teacher->id }}"
                                                @selected((string) old('teachers.' . $subject->id, $currentId) === (string) $teacher->id)>
                                                {{ $teacher->name }}{{ $teacher->is_active ? '' : ' (disabled)' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4"><x-primary-button>Save {{ $selected->name }}</x-primary-button></div>
                    </form>
                </div>

                {{-- Part 2: one teacher, one subject, many classes --}}
                <form method="POST" action="{{ route('admin.assignments.bulk') }}" class="bg-white p-6 shadow sm:rounded-lg">
                    @csrf
                    <h3 class="font-semibold text-gray-800">Assign one teacher to a subject in several classes</h3>
                    <p class="mt-1 text-sm text-gray-600">Existing teachers for that subject in the ticked classes are replaced.</p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <x-input-label for="teacher_id" value="Teacher" />
                            <select id="teacher_id" name="teacher_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">Choose a teacher</option>
                                @foreach ($teachers->where('is_active', true) as $teacher)
                                    <option value="{{ $teacher->id }}" @selected((string) old('teacher_id') === (string) $teacher->id)>{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('teacher_id')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="subject_id" value="Subject" />
                            <select id="subject_id" name="subject_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">Choose a subject</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('subject_id')" class="mt-1" />
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="flex items-center justify-between">
                            <x-input-label value="Classes" />
                            <button type="button" class="text-xs text-indigo-600 underline"
                                    onclick="this.closest('form').querySelectorAll('input[name=&quot;class_ids[]&quot;]').forEach(c => c.checked = true)">Tick all</button>
                        </div>
                        <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-3">
                            @foreach ($classes as $class)
                                <label class="flex items-center gap-2 text-sm text-gray-700">
                                    <input type="checkbox" name="class_ids[]" value="{{ $class->id }}"
                                           class="rounded border-gray-300"
                                           @checked(in_array($class->id, array_map('intval', (array) old('class_ids', []))))>
                                    {{ $class->name }}
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('class_ids')" class="mt-1" />
                    </div>

                    <div class="mt-4"><x-primary-button>Assign</x-primary-button></div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>