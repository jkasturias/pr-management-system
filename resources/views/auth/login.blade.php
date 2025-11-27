@extends('layouts.guest')

@section('content')
    <div class="max-w-md mx-auto mt5 space-y-8 p-6 bg-white shadow-lg rounded-lg">
        @if (session('status'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                {{ session('status') }}

            </div>
        @endif
        <div class="flex justify-center mb-4">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-30">
        </div>
        <div>
            <h2 class="text-2xl font-semibold text-gray-800 text-center">Purchase Requisition System</h2>
        </div>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
           
            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input id="username" name="username" type="text"
                    class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                       @error('username') border-red-500 @enderror"
                    value="{{ old('username') }}" required autofocus>
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="mt-1 relative">
                    <input id="password" name="password" type="password"
                        class="block w-full px-3 py-2 border rounded-md shadow-sm
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           @error('password') border-red-500 @enderror">
                    <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500">
                        <i class="bi bi-eye-slash" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline"></a>
                @endif

                <!-- Updated Login Button -->
                <button type="submit"
                    class="ml-2 px-6 py-2 text-black bg-gray-200 rounded-md 
                       hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Login
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                password.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
@endsection
