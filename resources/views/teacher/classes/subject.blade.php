<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $subject->name }} · {{ $schoolClass->name }}</h2>
            <a href="{{ route('teacher.dashboard') }}" class="text-sm text-indigo-600 underline">My classes</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg text-gray-700">
                <p>You are allowed to enter results for this subject. {{ $studentCount }} students are in this class.</p>
                <p class="mt-2 text-sm text-gray-500">The score entry grid arrives in the next phase.</p>
            </div>
        </div>
    </div>
</x-app-layout>