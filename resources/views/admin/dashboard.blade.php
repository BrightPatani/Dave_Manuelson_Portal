<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            <p class="mb-6 text-gray-700">Current term: <strong>{{ $currentTerm?->label() ?? 'None set. Activate one under Terms.' }}</strong></p>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ([['Students', $studentCount], ['Classes', $classCount], ['Subjects', $subjectCount], ['Teachers', $teacherCount]] as [$label, $count])
                    <div class="bg-white p-5 shadow sm:rounded-lg">
                        <div class="text-sm text-gray-500">{{ $label }}</div>
                        <div class="text-3xl font-semibold text-gray-800">{{ $count }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>