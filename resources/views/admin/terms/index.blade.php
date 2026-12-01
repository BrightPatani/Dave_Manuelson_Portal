<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sessions and terms</h2>
            <a href="{{ route('admin.terms.create') }}" class="text-sm text-indigo-600 underline">New term</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">Session</th><th class="px-4 py-3">Term</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($terms as $term)
                            <tr>
                                <td class="px-4 py-3">{{ $term->session }}</td>
                                <td class="px-4 py-3">{{ $term->term->label() }}</td>
                                <td class="px-4 py-3">
                                    @if ($term->is_active)
                                        <span class="rounded bg-green-100 px-2 py-1 text-green-800">Active</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    @unless ($term->is_active)
                                        <form method="POST" action="{{ route('admin.terms.activate', $term) }}" class="inline">
                                            @csrf
                                            <button class="text-green-700 underline">Make active</button>
                                        </form>
                                    @endunless
                                    <a href="{{ route('admin.terms.edit', $term) }}" class="ml-3 text-indigo-600 underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.terms.destroy', $term) }}" class="inline"
                                          onsubmit="return confirm('Delete this term?')">
                                        @csrf @method('DELETE')
                                        <button class="ml-3 text-red-600 underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No terms yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>