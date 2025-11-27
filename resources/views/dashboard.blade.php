@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="p-16 space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h2>
                <p class="text-gray-600 mt-1 max-w-xl">
                    Here's what's happening with your purchase requisitions today.
                </p>
            </div>
        </div>

        <!-- Top Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Requisitions -->
            <div class="bg-white rounded-lg p-4 shadow border border-gray-200 flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Total Requisitions</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $totalRequisitions ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12h6M9 16h6M9 8h6" />
                        <rect x="3" y="4" width="18" height="16" rx="2" ry="2" />
                    </svg>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="bg-white rounded-lg p-4 shadow border border-gray-200 flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Pending Approvals</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $pendingApprovals ?? 0 }}</p>
                </div>
                <div class="bg-yellow-100 p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>

            <!-- Approved This Month -->
            <div class="bg-white rounded-lg p-4 shadow border border-gray-200 flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Approved This Month</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $approvedThisMonth ?? 0 }}</p>
                </div>
                <div class="bg-green-100 p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20 6L9 17l-5-5" />
                    </svg>
                </div>
            </div>

            <!-- Total Value -->
            <div class="bg-white rounded-lg p-4 shadow border border-gray-200 flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Total Value</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">₱{{ number_format($totalValue ?? 0, 2) }}</p>
                </div>
                <div class="bg-purple-100 p-2 rounded-full flex items-center justify-center">
                    <span class="text-purple-600 font-bold">₱</span>
                </div>
            </div>
        </div>

        <!-- Recent Requisitions + Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Recent Requisitions -->
            <section class="lg:col-span-2 bg-white rounded-lg shadow border border-gray-200 p-4 max-h-auto overflow-auto">
                <h3 class="text-lg font-semibold mb-3 text-gray-900">Recent Requisitions</h3>

                @forelse ($recentRequisitions as $req)
                    <div class="p-3 mb-2 rounded-md bg-gray-50 flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $req->pr_no }}
                                @php
                                    // Map status to Tailwind classes
                                    $statusClasses = [
                                        'pending' => 'bg-blue-100 text-blue-700',
                                        'for_approval' => 'bg-yellow-100 text-yellow-700',
                                        'for_receiving' => 'bg-orange-100 text-orange-700',
                                        'received' => 'bg-green-100 text-green-700',
                                        'approved' => 'bg-green-100 text-green-700',
                                    ];

                                    // Map status to uppercase display text
                                    $statusTexts = [
                                        'pending' => 'PENDING',
                                        'for_approval' => 'FOR APPROVAL',
                                        'for_receiving' => 'FOR RECEIVING',
                                        'received' => 'RECEIVED',
                                        'approved' => 'APPROVED',
                                    ];

                                    $statusClass = $statusClasses[$req->status] ?? 'bg-gray-300 text-gray-700';
                                    $statusText = $statusTexts[$req->status] ?? strtoupper($req->status);
                                @endphp

                                <span class="ml-2 inline-block {{ $statusClass }} text-xs px-2 py-1 rounded-full">
                                    {{ $statusText }}
                                </span>
                            </p>

                            <p class="text-gray-600 text-sm">{{ $req->description }}</p>
                            <p class="text-gray-400 text-xs">
                                {{ $req->created_at->format('M d, Y') }} by
                                {{ $req->requested_by ?? 'N/A' }}
                            </p>
                        </div>
                        <div class="text-gray-900 font-semibold text-sm">₱{{ number_format($req->total_amount, 2) }}</div>
                    </div>
                @empty
                    <p class="text-gray-500">No recent requisitions found.</p>
                @endforelse
            </section>

            <!-- Quick Actions -->
            <section class="bg-white rounded-lg shadow border border-gray-200 p-4 space-y-3">
                <h3 class="text-lg font-semibold mb-3 text-gray-900">Quick Actions</h3>

                <a href="{{ route('pr.create') }}"
                    class="block p-3 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 hover:bg-blue-100 transition">
                    <p class="font-semibold">Create New Requisition</p>
                    <p class="text-sm text-blue-600">Start a new purchase request</p>
                </a>
                @php
                    $user = auth()->user();

                    // Define links based on role
                    if ($user->role === 'superadmin') {
                        $links = [
                            [
                                'route' => 'pr.checker',
                                'text' => 'Review Pending Checking',
                                'count' => $counts['for_checking'] ?? 0,
                                'bg' => 'bg-yellow-50',
                                'border' => 'border-yellow-200',
                                'textColor' => 'text-yellow-700',
                                'attentionText' =>
                                    ($counts['for_checking'] ?? 0) . ' items need your attention (Pending)',
                            ],
                            [
                                'route' => 'pr.final_approvals',
                                'text' => 'Review Pending Approvals',
                                'count' => $counts['for_approval'] ?? 0,
                                'bg' => 'bg-orange-50',
                                'border' => 'border-orange-200',
                                'textColor' => 'text-orange-700',
                                'attentionText' =>
                                    ($counts['for_approval'] ?? 0) . ' items need your attention (For Approval)',
                            ],
                            [
                                'route' => 'pr.receive.index',
                                'text' => 'Review Pending Receivings',
                                'count' => $counts['for_receiving'] ?? 0,
                                'bg' => 'bg-green-50',
                                'border' => 'border-green-200',
                                'textColor' => 'text-green-700',
                                'attentionText' =>
                                    ($counts['for_receiving'] ?? 0) . ' items need your attention (For Receiving)',
                            ],
                        ];
                    } elseif ($user->role === 'checker') {
                        $links = [
                            [
                                'route' => 'pr.checker',
                                'text' => 'Review Pending Checking',
                                'count' => $counts['for_checking'] ?? 0,
                                'bg' => 'bg-yellow-50',
                                'border' => 'border-yellow-200',
                                'textColor' => 'text-yellow-700',
                                'attentionText' =>
                                    ($counts['for_checking'] ?? 0) . ' items need your attention (Pending)',
                            ],
                        ];
                    } elseif ($user->role === 'approver') {
                        $links = [
                            [
                                'route' => 'pr.final_approvals',
                                'text' => 'Review Pending Approvals',
                                'count' => $counts['for_approval'] ?? 0,
                                'bg' => 'bg-orange-50',
                                'border' => 'border-orange-200',
                                'textColor' => 'text-orange-700',
                                'attentionText' =>
                                    ($counts['for_approval'] ?? 0) . ' items need your attention (For Approval)',
                            ],
                        ];
                    } elseif ($user->role === 'receiver') {
                        $links = [
                            [
                                'route' => 'pr.receive.index',
                                'text' => 'Review Pending Receivings',
                                'count' => $counts['for_receiving'] ?? 0,
                                'bg' => 'bg-green-50',
                                'border' => 'border-green-200',
                                'textColor' => 'text-green-700',
                                'attentionText' =>
                                    ($counts['for_receiving'] ?? 0) . ' items need your attention (For Receiving)',
                            ],
                        ];
                    } else {
                        $links = [];
                    }
                @endphp

                {{-- Dynamic Links --}}
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                        class="block p-3 rounded-lg {{ $link['bg'] }} border {{ $link['border'] }} {{ $link['textColor'] }} hover:opacity-90 transition mb-2">
                        <div class="flex justify-between items-start">
                            <div class="flex flex-col">
                                <p class="font-semibold">{{ $link['text'] }}</p>

                                @if ($link['count'] > 0)
                                    <p class="text-sm mt-1 {{ $link['textColor'] }}">
                                        {{ $link['attentionText'] }}
                                    </p>
                                @endif
                            </div>

                            @if ($link['count'] > 0)
                                <span class="text-sm font-semibold px-2 py-1 rounded-full bg-gray-200 text-gray-800">
                                    {{ $link['count'] }}
                                </span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </section>

        </div>
    </div>
@endsection
