<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Classes</h2>
            <a href="{{ route('admin.classes.create') }}" class="text-sm text-indigo-600 underline">New class</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Class</th><th class="px-4 py-3">Section</th>
                            <th class="px-4 py-3">Class teacher</th><th class="px-4 py-3">Students</th><th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($classes as $class)
                            <tr>
                                <td class="px-4 py-3">{{ $class->name }}</td>
                                <td class="px-4 py-3">{{ $class->section->label() }}</td>
                                <td class="px-4 py-3">
                                    {{ $class->section === \App\Enums\Section::Primary ? ($class->classTeacher?->name ?? 'Not assigned') : '-' }}
                                </td>
                                <td class="px-4 py-3">{{ $class->students_count }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.classes.edit', $class) }}" class="text-indigo-600 underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" class="inline"
                                          onsubmit="return confirm('Delete this class?')">
                                        @csrf @method('DELETE')
                                        <button class="ml-3 text-red-600 underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No classes yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>