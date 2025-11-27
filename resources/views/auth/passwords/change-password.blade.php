@extends('layouts.clean')

@section('title', 'Change Password')

@section('content')
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md bg-white p-6 rounded-lg shadow">

            <h2 class="text-2xl font-semibold mb-6 text-center">Change Your Password</h2>

            {{-- Session Warning --}}
            @if (session('warning'))
                <div class="mb-4 text-red-700 bg-red-100 p-2 rounded">
                    {{ session('warning') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-4 p-2 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf

                {{-- New Password --}}
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700">New Password</label>

                    <input type="password" id="new_password" name="password" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-4 py-2 pr-10 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>

                {{-- Confirm Password --}}
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>

                    <input type="password" id="confirm_password" name="password_confirmation" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-4 py-2 pr-10 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>

                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Update Password
                </button>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Toggle new password visibility
        const newPassInput = document.getElementById('new_password');
        const toggleNew = document.getElementById('toggle_new_password');
        toggleNew.addEventListener('click', () => {
            newPassInput.type = newPassInput.type === 'password' ? 'text' : 'password';
        });

        // Toggle confirm password visibility
        const confirmPassInput = document.getElementById('confirm_password');
        const toggleConfirm = document.getElementById('toggle_confirm_password');
        toggleConfirm.addEventListener('click', () => {
            confirmPassInput.type = confirmPassInput.type === 'password' ? 'text' : 'password';
        });
    </script>
@endpush
