<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Teachers</h2>
            <div class="flex gap-4 text-sm">
                <a href="{{ route('admin.class-teachers.edit') }}" class="text-indigo-600 underline">Class teachers (primary)</a>
                <a href="{{ route('admin.assignments.index') }}" class="text-indigo-600 underline">Subject teachers (secondary)</a>
                <a href="{{ route('admin.teachers.create') }}" class="text-indigo-600 underline">New teacher</a>
            </div> //changes can be made here based on wrong copy and paste from phase 3 step 11
        </div> 
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            @include('partials.credentials')
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th><th class="px-4 py-3">Assigned to</th>
                            <th class="px-4 py-3">Status</th><th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($teachers as $teacher)
                            @php
                                $role = \App\Enums\RoleName::tryFrom($teacher->roles->first()?->name);
                                $isPrimary = $role === \App\Enums\RoleName::PrimaryClassTeacher;
                            @endphp
                            <tr>
                                <td class="px-4 py-3">{{ $teacher->name }}</td>
                                <td class="px-4 py-3">{{ $teacher->email }}</td>
                                <td class="px-4 py-3">{{ $role?->label() }}</td>
                                <td class="px-4 py-3">
                                    @if ($isPrimary)
                                        {{ $teacher->classesTaught->pluck('name')->join(', ') ?: 'No class yet' }}
                                    @else
                                        {{ $teacher->assignments_count ? $teacher->assignments_count . ' assignment(s)' : 'None yet' }}
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($teacher->is_active)
                                        <span class="rounded bg-green-100 px-2 py-1 text-green-800">Active</span>
                                    @else
                                        <span class="rounded bg-red-100 px-2 py-1 text-red-800">Disabled</span>
                                    @endif
                                    @if ($teacher->must_change_password)
                                        <span class="ml-1 rounded bg-yellow-100 px-2 py-1 text-yellow-800">Temp password</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-indigo-600 underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.teachers.reset-password', $teacher) }}" class="inline"
                                          onsubmit="return confirm('Reset the password and sign this teacher out?')">
                                        @csrf
                                        <button class="ml-3 text-yellow-700 underline">Reset password</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.teachers.toggle-active', $teacher) }}" class="inline">
                                        @csrf
                                        <button class="ml-3 {{ $teacher->is_active ? 'text-red-600' : 'text-green-700' }} underline">
                                            {{ $teacher->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No teachers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>