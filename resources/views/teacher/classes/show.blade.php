<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $schoolClass->name }}</h2>
            <a href="{{ route('teacher.dashboard') }}" class="text-sm text-indigo-600 underline">My classes</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold text-gray-800">Subjects you can enter results for</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    @forelse ($subjects as $subject)
                        <a href="{{ route('teacher.classes.subject', [$schoolClass, $subject]) }}"
                           class="rounded bg-indigo-50 px-3 py-1 text-sm text-indigo-700">{{ $subject->name }}</a>
                    @empty
                        <p class="text-sm text-gray-500">None.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">#</th><th class="px-4 py-3">admission number</th><th class="px-4 py-3">Name</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($students as $student)
                            <tr>
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-mono">{{ $student->admission_number }}</td>
                                <td class="px-4 py-3">{{ $student->full_name }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">No students in this class yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>