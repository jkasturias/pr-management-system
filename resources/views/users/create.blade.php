@extends('layouts.app')
@section('title', 'User Management - Add New User')

@section('content')
    <div class="ml-60 p-6"> <!-- offset for sidebar -->
        <div class="max-w-6xl mx-auto">
            <h2 class="mb-6 text-2xl font-semibold text-gray-900">Add New User</h2>

            <form action="{{ route('users.store') }}" method="POST" autocomplete="off" class="space-y-6">
                @csrf

                <!-- Name, Username, Password -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <div class="relative flex items-center">
                            <input type="password" id="password" name="password" required
                                class="flex-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 pr-10">
                            <!-- Eye toggle -->
                            <button type="button" id="togglePassword"
                                class="absolute right-24 flex items-center justify-center h-full text-gray-500 z-10">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <path
                                        d="M3 3l18 18M9.879 9.879A3 3 0 0112 9c1.657 0 3 1.343 3 3 0 .654-.215 1.257-.573 1.747M14.121 14.121A3 3 0 0112 15c-1.657 0-3-1.343-3-3 0-.654.215-1.257.573-1.747M2.458 12C3.732 16.057 7.523 19 12 19c4.477 0 8.268-2.943 9.542-7-1.274-4.057-5.065-7-9.542-7-4.477 0-8.268 2.943-9.542 7z" />
                                </svg>
                            </button>
                            <!-- Generate button -->
                            <button type="button" id="generatePassword"
                                class="ml-2 px-2 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                                Generate
                            </button>
                        </div>
                        <p id="tempLabel" class="text-sm text-green-600 mt-1 hidden">Temporary password generated.</p>
                    </div>
                </div>

                <!-- Role and Branch -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                            <option value="">Select Role</option>
                            @foreach (['requester', 'checker', 'approver', 'receiver', 'admin', 'superadmin'] as $role)
                                <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                                    {{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Branch</label>
                        <select name="branch"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                            <option value="">Select Branch</option>
                            @php
                                $branches = [
                                    'HO' => 'Head Office (HO)',
                                    'MO' => 'Makati (MO)',
                                    'VLD' => 'VLD',
                                    'WHS' => 'Warehouse (WHS)',
                                    'BTG' => 'Batangas (BTG)',
                                    'BDC' => 'Bacolod (BDC)',
                                    'ILO' => 'Iloilo (ILO)',
                                    'CBY' => 'Cabuyao (CBY)',
                                    'CDO' => 'Cagayan De Oro (CDO)',
                                    'CEB' => 'Cebu (CEB)',
                                    'DVO' => 'Davao (DVO)',
                                ];
                            @endphp
                            @foreach ($branches as $value => $label)
                                <option value="{{ $value }}" {{ old('branch') == $value ? 'selected' : '' }}>
                                    {{ $label }}</option>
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
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sections</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @php
                            $sections = [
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
                            $selectedSections = old('sections', []);
                        @endphp
                        @foreach ($sections as $code => $label)
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="sections[]" id="section_{{ $code }}"
                                    value="{{ $code }}" class="h-4 w-4 text-blue-600 border-gray-300 rounded"
                                    {{ in_array($code, $selectedSections) ? 'checked' : '' }}>
                                <label for="section_{{ $code }}" class="text-gray-700 text-sm">{{ $label }}
                                    ({{ $code }})
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Submit -->
                <div class="d-flex gap-2">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        Create User
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const passwordInput = document.getElementById('password');
                const toggleBtn = document.getElementById('togglePassword');
                const generateBtn = document.getElementById('generatePassword');
                const tempLabel = document.getElementById('tempLabel');
                let visible = false;

                // Toggle password visibility (bullets ↔ text)
                toggleBtn.addEventListener('click', () => {
                    visible = !visible;
                    passwordInput.type = visible ? 'text' : 'password';
                });

                // Generate temporary password on button click
                generateBtn.addEventListener('click', () => {
                    const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+";
                    let password = "";
                    for (let i = 0; i < 12; i++) {
                        password += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    passwordInput.value = password;
                    tempLabel.classList.remove('hidden');
                });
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
