@extends('layouts.app')
@section('title', 'User Management')

@section('content')
 <div class="content-wrapper px-2 py-20">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h2 class="text-2xl font-semibold text-gray-900"></h2>
        <a href="{{ route('users.create') }}" 
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Create New User
        </a>
    </div>

    {{-- Success alert --}}
    @if(session('success'))
    <div id="success-alert" class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-md relative">
        {{ session('success') }}
        <button type="button" onclick="document.getElementById('success-alert').remove()"
            class="absolute top-2 right-2 text-green-800 hover:text-green-900">&times;</button>
    </div>
    @endif

    {{-- Users Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-md overflow-hidden">
            <thead class="bg-gray-100">
                <tr class="text-left text-gray-700">
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Branch</th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Section</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->username }}</td>
                    <td class="px-4 py-3">{{ $user->branch ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $user->department ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if(!empty($user->sections) && count($user->sections))
                            {{ implode(', ', $user->sections) }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ ucfirst($user->role) }}</td>
                    <td class="px-4 py-3 flex justify-center gap-2">

                        {{-- Edit --}}
                        <a href="{{ route('users.edit', $user) }}" title="Edit" 
                           class="text-blue-600 hover:text-blue-800 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19H4v-3L16.5 3.5z"/>
                            </svg>
                        </a>

                        {{-- Delete --}}
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Delete" class="text-red-600 hover:text-red-800 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto close success alert
    document.addEventListener('DOMContentLoaded', function() {
        const alertBox = document.getElementById('success-alert');
        if (alertBox) {
            setTimeout(() => {
                alertBox.remove();
            }, 3000);
        }
    });
</script>
@endsection
