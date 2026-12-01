<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Subjects</h2>
            <a href="{{ route('admin.subjects.create') }}" class="text-sm text-indigo-600 underline">New subject</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">Subject</th><th class="px-4 py-3">Code</th><th class="px-4 py-3">Section</th><th class="px-4 py-3"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($subjects as $subject)
                            <tr>
                                <td class="px-4 py-3">{{ $subject->name }}</td>
                                <td class="px-4 py-3">{{ $subject->code }}</td>
                                <td class="px-4 py-3">{{ ucfirst($subject->section->value) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="text-indigo-600 underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="inline"
                                          onsubmit="return confirm('Delete this subject?')">
                                        @csrf @method('DELETE')
                                        <button class="ml-3 text-red-600 underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No subjects yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>