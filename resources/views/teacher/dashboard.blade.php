<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My classes</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.flash')

            @if ($primaryClasses->isEmpty() && $assignments->isEmpty())
                <p class="bg-white p-6 shadow sm:rounded-lg text-gray-600">You have not been assigned a class yet. Please contact the school admin.</p>
            @endif

            @foreach ($primaryClasses as $class)
                <div class="bg-white p-6 shadow sm:rounded-lg flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $class->name }}</h3>
                        <p class="text-sm text-gray-500">Class teacher · {{ $class->students_count }} students · all subjects</p>
                    </div>
                    <a href="{{ route('teacher.classes.show', $class) }}" class="text-sm text-indigo-600 underline">Open class</a>
                </div>
            @endforeach

            @foreach ($assignments as $items)
                @php $class = $items->first()->schoolClass; @endphp
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">{{ $class->name }}</h3>
                        <a href="{{ route('teacher.classes.show', $class) }}" class="text-sm text-indigo-600 underline">View class list</a>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($items->sortBy(fn ($a) => $a->subject->name) as $assignment)
                            <a href="{{ route('teacher.classes.subject', [$class, $assignment->subject]) }}"
                               class="rounded bg-indigo-50 px-3 py-1 text-sm text-indigo-700">{{ $assignment->subject->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>