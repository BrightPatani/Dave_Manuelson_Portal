<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Import students</h2>
            <a href="{{ route('admin.students.index') }}" class="text-sm text-indigo-600 underline">Back to students</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.flash')

            <div class="bg-white p-6 shadow sm:rounded-lg text-sm text-gray-700">
                <h3 class="font-semibold text-gray-800">Before you upload</h3>
                <ul class="mt-2 list-disc pl-5 space-y-1">
                    <li>Use a .csv or .xlsx file of up to 2 MB and 5,000 rows.</li>
                    <li>Row 1 must hold the headings: <code>admission_number</code>, <code>full_name</code>, <code>class</code>.</li>
                    <li>Class names must match the Classes page exactly (capital letters do not matter).</li>
                    <li>admission numbers can use letters, numbers and / - _ . only, and are saved in capital letters.</li>
                    <li>admission numbers that already exist are skipped, never overwritten.</li>
                    <li>In Excel, format the admission number column as Text so numbers are not changed.</li>
                </ul>
                <p class="mt-3"><a href="{{ route('admin.students.import.template') }}" class="text-indigo-600 underline">Download the template</a> and delete its two sample rows before use.</p>
            </div>

            <form method="POST" action="{{ route('admin.students.import.store') }}" enctype="multipart/form-data"
                  class="bg-white p-6 shadow sm:rounded-lg">
                @csrf
                <x-input-label for="file" value="Student file" />
                <input id="file" name="file" type="file" accept=".csv,.xlsx,.xls" required class="mt-2 block w-full text-sm">
                <x-input-error :messages="$errors->get('file')" class="mt-2" />
                <div class="mt-4"><x-primary-button>Upload and import</x-primary-button></div>
            </form>

            @if ($recent->isNotEmpty())
                <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                    <h3 class="px-4 pt-4 font-semibold text-gray-800">Recent imports</h3>
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="text-left text-gray-600">
                            <tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">File</th><th class="px-4 py-3">Imported</th><th class="px-4 py-3">Failed</th><th class="px-4 py-3"></th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($recent as $log)
                                <tr>
                                    <td class="px-4 py-3">{{ $log->created_at->format('d M Y, H:i') }}</td>
                                    <td class="px-4 py-3">{{ $log->filename }}</td>
                                    <td class="px-4 py-3">{{ $log->rows_imported }}</td>
                                    <td class="px-4 py-3">{{ $log->rows_failed }}</td>
                                    <td class="px-4 py-3 text-right"><a href="{{ route('admin.students.import.show', $log) }}" class="text-indigo-600 underline">View report</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>