@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="ml-30 p-6"> <!-- offset for sidebar -->
        <div class="max-w-6xl mx-auto">
            <h2 class="mb-6 text-2xl font-semibold text-gray-900">Edit User</h2>

            <!-- Success Alert -->
            @if (session('success'))
                <div id="successAlert"
                    class="mb-4 p-4 rounded bg-green-100 text-green-800 text-sm flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="text-green-800 font-bold" onclick="this.parentElement.remove()">×</button>
                </div>
            @endif

            <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name, Username, Password -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            New Password <small class="text-gray-500">(Leave blank to keep current)</small>
                        </label>
                        <div class="relative flex items-center">
                            <input type="password" name="password" id="password"
                                class="flex-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 pr-10"
                                autocomplete="new-password">

                            <!-- Eye toggle -->
                            <button type="button" id="togglePassword"
                                class="absolute right-24 flex items-center justify-center h-full text-gray-500 z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path
                                        d="M3 3l18 18M9.879 9.879A3 3 0 0112 9c1.657 0 3 1.343 3 3 0 .654-.215 1.257-.573 1.747M14.121 14.121A3 3 0 0112 15c-1.657 0-3-1.343-3-3 0-.654.215-1.257.573-1.747M2.458 12C3.732 16.057 7.523 19 12 19c4.477 0 8.268-2.943 9.542-7-1.274-4.057-5.065-7-9.542-7-4.477 0-8.268 2.943-9.542 7z" />
                                </svg>
                            </button>

                            <!-- Generate button -->
                            <button type="button" id="generatePassword"
                                class="ml-2 px-2 py-1 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                                Generate
                            </button>
                        </div>
                        <p id="tempLabel" class="text-sm text-green-600 mt-1 hidden">Temporary password generated.</p>
                    </div>
                </div>

                <!-- Branch and Role -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div id="branch-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch</label>
                        <select name="branch" id="branch"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <option value="">Select Branch</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch }}"
                                    {{ old('branch', $user->branch) == $branch ? 'selected' : '' }}>
                                    {{ $branch }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" id="role"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                            <option value="">Select Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}"
                                    {{ old('role', $user->role) == $role ? 'selected' : '' }}>
                                    {{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                        <input type="text" name="department" id="department" readonly
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            value="{{ old('department') }}">
                    </div>

                </div>

                <!-- Sections -->
                <div id="section-group">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sections</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @php
                            $allSections = [
                                'HRD' => 'HR & GA',
                                'ACC' => 'Accounting',
                                'FWD' => 'Forwarding',
                                'SAF' => 'Safety',
                                'VLS' => 'Shipping',
                                'VLT' => 'Trucking',
                                'MHO' => 'MHO',
                                'SPD' => 'SPD',
                                'ITS' => 'IT',
                                'PUR' => 'Purchasing',
                            ];
                            $selectedSections = old(
                                'sections',
                                $selectedSections ?? $user->sectionUsers()->pluck('section')->toArray(),
                            );
                        @endphp
                        @foreach ($allSections as $code => $label)
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="sections[]" id="section_{{ $code }}"
                                    value="{{ $code }}" {{ in_array($code, $selectedSections) ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                <label for="section_{{ $code }}" class="text-gray-700 text-sm">{{ $label }}
                                    ({{ $code }})
                                </label>
                            </div>
                        @endforeach
                    </div>

                </div>

                <!-- Submit -->
                <div class="pt-4 flex gap-2">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        Update
                    </button>
                    <a href="{{ route('users.index') }}"
                        class="px-6 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const branchGroup = document.getElementById('branch-group');
            const sectionGroup = document.getElementById('section-group');

            function toggleVisibility() {
                const isSuperadmin = roleSelect.value === 'superadmin';
                branchGroup.style.display = isSuperadmin ? 'none' : 'block';
                sectionGroup.style.display = isSuperadmin ? 'none' : 'block';
            }
            roleSelect.addEventListener('change', toggleVisibility);
            toggleVisibility();

            // Password generate
            const generateBtn = document.getElementById('generatePassword');
            const passwordInput = document.getElementById('password');
            const tempLabel = document.getElementById('tempLabel');

            generateBtn.addEventListener('click', () => {
                const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+";
                let password = "";
                for (let i = 0; i < 12; i++) {
                    password += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                passwordInput.value = password;
                tempLabel.classList.remove('hidden');
            });

            // Eye toggle
            const toggleBtn = document.getElementById('togglePassword');
            let visible = false;
            toggleBtn.addEventListener('click', () => {
                visible = !visible;
                passwordInput.type = visible ? 'text' : 'password';
            });

            // Auto-dismiss alert
            const alert = document.getElementById('successAlert');
            if (alert) {
                setTimeout(() => alert.remove(), 5000); // closes after 5 seconds
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            const sectionCheckboxes = document.querySelectorAll('input[name="sections[]"]');
            const departmentInput = document.getElementById('department');

            const sectionMap = {
                'ITS': 'HR & GA',
                'PUR': 'HR & GA',
                'HRD': 'HR & GA',
                'ACC': 'ACCOUNTING & FINANCE',
                'FWD': 'FORWARDING',
                'SAF': 'SAFETY',
                'VLS': 'SHIPPING',
                'VLT': 'TRUCKING',
                'MHO': 'MHO',
                'SPD': 'SPD'
            };

            function updateDepartment() {
                for (let cb of sectionCheckboxes) {
                    if (cb.checked && sectionMap[cb.value]) {
                        departmentInput.value = sectionMap[cb.value];
                        return; // only one department, first match
                    }
                }
                departmentInput.value = '';
            }

            sectionCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateDepartment);
            });

            // initialize on page load
            updateDepartment();
        });
    </script>
@endpush
