<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Purchase Requisition')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-white text-gray-900 font-sans text-base leading-normal">

    {{-- ========================================================= --}}
    {{-- SIDEBAR --}}
    {{-- ========================================================= --}}
    <aside class="fixed top-0 left-0 bottom-0 w-60 bg-white border-r border-gray-200 z-50 select-none flex flex-col">

        {{-- Sidebar Header --}}
        <div class="px-6 h-16 flex items-center font-semibold text-xl text-gray-900 border-b border-gray-200">
            Purchase Requisition
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-2 text-sm font-medium text-gray-700">
            @php
                use App\Models\PurchaseRequisition;

                $user = auth()->user();
                $activePR = request()->routeIs('pr.*');

                // Get user's assigned sections as array
$sections = $user->sections;

// Initialize counts
$counts = [
    'for_checking' => 0,
    'for_approval' => 0,
    'for_receiving' => 0,
];

// SUPERADMIN = sees all
if ($user->role === 'superadmin') {
    $counts['for_checking'] = PurchaseRequisition::where('status', 'pending')->count();
    $counts['for_approval'] = PurchaseRequisition::where('status', 'for_approval')->count();
    $counts['for_receiving'] = PurchaseRequisition::where('status', 'for_receiving')->count();
}

// CHECKER = sees pending PRs in their sections
elseif ($user->role === 'checker') {
    $counts['for_checking'] = PurchaseRequisition::where('status', 'pending')
        ->whereIn('section', $sections)
        ->count();
}

// APPROVER = sees PRs for approval in any assigned section
elseif ($user->role === 'approver') {
    $counts['for_approval'] = PurchaseRequisition::where('status', 'for_approval')
        ->whereIn('section', $sections)
        ->count();
}

// RECEIVER = sees PRs for receiving
elseif ($user->role === 'receiver') {
    $counts['for_receiving'] = PurchaseRequisition::where('status', 'for_receiving')->count();
}
// Base menu links
$requisitionLinks = [
    ['route' => 'pr.index', 'label' => 'All Requisitions'],
    ['route' => 'pr.create', 'label' => 'Create New'],
];

// Role-based menu
if (in_array($user->role, ['superadmin', 'checker'])) {
    $requisitionLinks[] = [
        'route' => 'pr.checker',
        'label' => 'For Checking',
        'count' => $counts['for_checking'],
    ];
}

if (in_array($user->role, ['superadmin', 'approver'])) {
    $requisitionLinks[] = [
        'route' => 'pr.final_approvals',
        'label' => 'For Approval',
        'count' => $counts['for_approval'],
    ];
}

if (in_array($user->role, ['superadmin', 'receiver'])) {
    $requisitionLinks[] = [
        'route' => 'pr.receive.index',
        'label' => 'For Receiving',
        'count' => $counts['for_receiving'],
                    ];
                }
            @endphp
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-4 py-2 rounded-lg transition-colors no-underline min-h-[44px]
           {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-black' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
                <span class="truncate">Dashboard</span>
            </a>

            {{-- Requisitions Dropdown --}}
            <div x-data="{ open: {{ $activePR ? 'true' : 'false' }} }" class="mt-2">
                <button @click="open = !open"
                    class="flex items-center justify-between w-full px-4 py-2 rounded-lg text-left min-h-[44px]
                {{ $activePR ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-black' }}">
                    <span class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path d="M9 12h6M9 16h6M9 8h6" />
                            <rect x="3" y="4" width="18" height="16" rx="2" ry="2" />
                        </svg>
                        <span>Requisitions</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" :class="{ 'rotate-90': open }"
                        class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <div x-show="open" x-transition class="mt-1 space-y-1 pl-8">
                    @foreach ($requisitionLinks as $link)
                        <a href="{{ route($link['route']) }}"
                            class="block px-4 py-2 rounded-lg min-h-[36px] transition-colors no-underline
                       {{ request()->routeIs($link['route']) ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-black' }}">
                            {{ $link['label'] }}
                            @if (isset($link['count']) && $link['count'] > 0)
                                <span
                                    class="ml-2 inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-0.5 rounded-full">
                                    {{ $link['count'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>

        {{-- Bottom User Management --}}
        @if (auth()->user()->role === 'superadmin')
            <div class="border-t border-gray-200 p-4 mt-4">
                <a href="{{ route('users.index') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-black no-underline min-h-[44px] text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor"
                        stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-3-3.87M4 21v-2a4 4 0 0 1 3-3.87" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span class="truncate">User Management</span>
                </a>
            </div>
        @endif

    </aside>


    {{-- ========================================================= --}}
    {{-- TOPBAR --}}
    {{-- ========================================================= --}}
    <header
        class="fixed top-0 left-60 right-0 h-16 bg-white border-b border-gray-200
                    flex items-center justify-between px-6 shadow-sm z-40 text-base font-medium">

        <h1 class="text-2xl font-semibold truncate">
            @yield('title', 'Dashboard')
        </h1>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                class="flex items-center gap-2 bg-gray-100 rounded-full px-4 py-1 text-sm font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none"
                    stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M4 21v-2a4 4 0 0 1 3-3.87" />
                    <circle cx="12" cy="7" r="4" />
                </svg>

                <span class="truncate max-w-[8rem]">
                    {{ auth()->user()->name }}
                </span>
            </button>

            {{-- Dropdown --}}
            <div x-show="open" @click.away="open = false" x-transition
                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 text-sm font-medium">
                <div class="px-4 py-3 border-b space-y-1">
                    <p class="font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>

                    <div class="flex items-center text-xs text-gray-500 gap-1">
                        <!-- Location pin SVG -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21c-4.418 0-8-4.03-8-9a8 8 0 1116 0c0 4.97-3.582 9-8 9z" />
                        </svg>

                        <span>Branch: {{ auth()->user()->branch ?? '—' }}</span>
                    </div>

                    <div class="flex items-center text-xs text-gray-500 gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7V3H8v4M4 11h16v10H4V11z" />
                        </svg>
                        @php
                            $sections = \App\Models\SectionUser::where('user_id', auth()->id())->pluck('section'); // get all sections for the user

                            // Map sections to department names
                            $departmentMap = [
                                'ITS' => 'HR & GA',
                                'PUR' => 'HR & GA',
                                'HRD' => 'HR & GA',
                                'ACC' => 'ACCOUNTING & FINANCE',
                                'FWD' => 'FORWARDING',
                                'SAF' => 'SAFETY',
                                'VLS' => 'SHIPPING',
                                'VLT' => 'TRUCKING',
                                'MHO' => 'MHO',
                                'SPD' => 'SPD',
                            ];

                            $departments = [];

                            foreach ($sections as $section) {
                                // Handle multiple sections in one string (e.g., "ITS, PUR")
                                $parts = explode(',', $section);
                                foreach ($parts as $part) {
                                    $key = strtoupper(trim($part));
                                    if (isset($departmentMap[$key])) {
                                        $departments[] = $departmentMap[$key];
                                    }
                                }
                            }

                            // Remove duplicates and join into a string
                            $departments = implode(', ', array_unique($departments));

                            if (empty($departments)) {
                                $departments = 'Unknown';
                            }
                        @endphp
                        <span>Dept: {{ $departments }}</span>

                    </div>
                    <div class="flex items-center text-xs text-gray-500 gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5.121 17.804A12.02 12.02 0 0112 15c2.485 0 4.78.824 6.879 2.196M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        @php
                            $roleMap = [
                                'approver' => 'Approver',
                                'checker' => 'Checker',
                                'receiver' => 'Receiver',
                                'admin' => 'Admin',
                                'superadmin' => 'Superadmin',
                            ];

                            $roleName = $roleMap[auth()->user()->role] ?? ucfirst(auth()->user()->role);
                        @endphp

                        <span>Role: {{ $roleName }}</span>

                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- ========================================================= --}}
    {{-- MAIN CONTENT --}}
    {{-- ========================================================= --}}
    <main class="ml-60 pt-1 px-6 pb-6 text-base font-sans">
        @yield('content')
    </main>

    @stack('scripts')

</body>

</html>
