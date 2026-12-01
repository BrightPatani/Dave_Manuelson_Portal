<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Students ({{ $students->total() }})</h2>
            <a href="{{ route('admin.students.import.create') }}" class="text-sm text-indigo-600 underline">Import students</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')

            <form method="GET" action="{{ route('admin.students.index') }}" class="mb-4 flex flex-wrap items-center gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or admission number"
                       class="border-gray-300 rounded-md shadow-sm text-sm">
                <select name="class" class="border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">All classes</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected((int) request('class') === $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
                <x-primary-button>Filter</x-primary-button>
                <a href="{{ route('admin.students.index') }}" class="text-sm text-gray-600 underline">Clear</a>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">admission number</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Class</th><th class="px-4 py-3">Section</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($students as $student)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $student->admission_number }}</td>
                                <td class="px-4 py-3">{{ $student->full_name }}</td>
                                <td class="px-4 py-3">{{ $student->schoolClass->name }}</td>
                                <td class="px-4 py-3">{{ $student->schoolClass->section->label() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $students->links() }}</div>
        </div>
    </div>
</x-app-layout>