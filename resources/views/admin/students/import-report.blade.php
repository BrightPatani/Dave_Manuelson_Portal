<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Import report</h2>
    </x-slot>
    @php $errors_list = $log->errors ?? []; @endphp
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.flash')

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <p class="text-sm text-gray-500">{{ $log->filename }} · {{ $log->created_at->format('d M Y, H:i') }} · by {{ $log->user?->name }}</p>
                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div class="rounded-md bg-green-50 p-4">
                        <div class="text-sm text-green-800">Imported</div>
                        <div class="text-3xl font-semibold text-green-900">{{ $log->rows_imported }}</div>
                    </div>
                    <div class="rounded-md {{ $log->rows_failed ? 'bg-red-50' : 'bg-gray-50' }} p-4">
                        <div class="text-sm {{ $log->rows_failed ? 'text-red-800' : 'text-gray-600' }}">Not imported</div>
                        <div class="text-3xl font-semibold {{ $log->rows_failed ? 'text-red-900' : 'text-gray-800' }}">{{ $log->rows_failed }}</div>
                    </div>
                </div>
                <div class="mt-4 flex gap-4 text-sm">
                    <a href="{{ route('admin.students.index') }}" class="text-indigo-600 underline">View students</a>
                    <a href="{{ route('admin.students.import.create') }}" class="text-indigo-600 underline">Import another file</a>
                    @if ($log->rows_failed)
                        <a href="{{ route('admin.students.import.errors', $log) }}" class="text-indigo-600 underline">Download failed rows (CSV)</a>
                    @endif
                </div>
            </div>

            @if ($log->rows_failed)
                <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr><th class="px-4 py-3">Row</th><th class="px-4 py-3">admission number</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Class</th><th class="px-4 py-3">Problem</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach (array_slice($errors_list, 0, 200) as $e)
                                <tr>
                                    <td class="px-4 py-3">{{ $e['row'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $e['admission_number'] }}</td>
                                    <td class="px-4 py-3">{{ $e['full_name'] }}</td>
                                    <td class="px-4 py-3">{{ $e['class'] }}</td>
                                    <td class="px-4 py-3 text-red-700">{{ $e['reason'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (count($errors_list) > 200)
                        <p class="px-4 py-3 text-sm text-gray-600">Showing the first 200 of {{ count($errors_list) }}. Download the CSV for the full list.</p>
                    @endif
                </div>
                <p class="text-sm text-gray-600">Tip: fix the downloaded CSV and upload it again. Its extra columns are ignored, and rows already imported are skipped.</p>
            @endif
        </div>
    </div>
</x-app-layout>