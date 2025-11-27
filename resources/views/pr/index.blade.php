@extends('layouts.app')

@section('title', 'Purchase Requisitions')

@section('content')

    @php
        $sectionLabels = [
            'HRD' => 'Administration',
            'ACC' => 'Accounting & Finance',
            'FWD' => 'Forwarding',
            'SAF' => 'Safety',
            'VLS' => 'Shipping',
            'VLT' => 'Trucking',
            'MHO' => 'MHO',
            'SPD' => 'SPD',
            'ITS' => 'IT',
            'PUR' => 'Purchasing',
        ];
    @endphp

    <div class="p-16 space-y-8">
        <!-- Header & Create Button -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-900"></h2>
            <a href="{{ route('pr.create') }}"
                class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-blue-700 transition no-underline inline-flex items-center gap-2 mt-4">
                Create New Requisition
            </a>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('pr.index') }}"
            class="bg-white shadow rounded-lg p-2 flex flex-wrap items-center gap-2 mt-0">

            <input type="search" name="search" placeholder="Search requisitions..." value="{{ request('search') }}"
                class="flex-1 min-w-[160px] border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-blue-600 focus:outline-none" />

            <select name="status"
                class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-blue-600">
                <option value="">All Statuses</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            </select>

            <select name="section"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-1 focus:ring-blue-600">
                <option value="">All Departments</option>
                @foreach ($sectionLabels as $code => $label)
                    <option value="{{ $code }}" {{ request('section') == $code ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition no-underline">
                Apply
            </button>
        </form>

        <!-- PR Cards -->
        <div class="space-y-3">
            @forelse ($prs as $pr)
                <article
                    class="bg-white rounded-lg shadow p-4 flex flex-col md:flex-row md:justify-between md:items-center gap-3">

                    <!-- Left Section -->
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span class="text-sm font-semibold text-gray-900">PR-{{ $pr->pr_no }}</span>
                            @if ($pr->status)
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

                                    $statusClass = $statusClasses[$pr->status] ?? 'bg-gray-300 text-gray-700';
                                    $statusText = $statusTexts[$pr->status] ?? strtoupper($pr->status);
                                @endphp
                                <span
                                    class="text-xs px-2 py-1 rounded-full font-semibold
                           {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-base font-semibold leading-tight">
                            {{ $pr->category ?? '—' }}
                        </h3>

                        <p class="text-gray-600 text-sm mt-0.5">
                            {{ $pr->remarks ?? '—' }}
                        </p>

                        <div class="flex flex-wrap text-xs text-gray-500 gap-2 mt-1">
                            <span class="flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5.121 17.804A4 4 0 0112 14a4 4 0 016.879 3.804M12 12a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>
                                {{ $pr->requested_by ?? '—' }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 7h18M3 11h18M3 15h18M3 19h18" />
                                </svg>
                                {{ $sectionLabels[$pr->section] ?? '—' }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z" />
                                </svg>
                                {{ optional($pr->pr_date)->format('M d, Y') ?? '—' }}
                            </span>
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="flex flex-col items-start md:items-end gap-1 w-full md:w-auto">
                        <p class="text-lg font-bold text-gray-900">
                            ₱{{ number_format($pr->total_amount ?? 0, 2) }}
                        </p>
                        <p class="text-xs text-gray-500 -mt-1">
                            {{ count($pr->items) }} {{ Str::plural('item', count($pr->items)) }}
                        </p>

                        <div class="flex items-center gap-1 mt-1 flex-wrap">
                            <a href="{{ route('pr.show', $pr->id) }}"
                                class="px-2 py-1 text-sm rounded-lg border border-gray-300 hover:bg-gray-100 no-underline inline-flex items-center gap-1">
                                View
                            </a>
                            @php
                                $canEdit =
                                    auth()->check() &&
                                    in_array($pr->status, ['draft', 'pending']) &&
                                    auth()->user()->name === $pr->requested_by;
                            @endphp
                            @if ($canEdit)
                                <a href="{{ route('pr.edit', $pr->id) }}"
                                    class="px-2 py-1 text-sm rounded-lg border border-blue-400 text-blue-600 hover:bg-blue-50 no-underline inline-flex items-center gap-1">
                                    Edit
                                </a>
                            @endif
                            <button type="button" onclick="printSection('printContent-{{ $pr->id }}')"
                                class="px-2 py-1 text-sm rounded-lg border border-yellow-300 hover:bg-gray-100 no-underline inline-flex items-center gap-1">
                                Print
                            </button>
                        </div>
                    </div>

                </article>

                <div id="printContent-{{ $pr->id }}" class="hidden">
                    @include('pr.export.print_modal', ['pr' => $pr])
                </div>

            @empty
                <p class="text-center text-gray-500 py-6 text-sm sm:text-base">No Purchase Requisitions found.</p>
            @endforelse
        </div>
    </div>
@endsection

<script>
    function printSection(id) {

        alert(
            "Before printing:\n\n" +
            "1. Click More settings\n" +
            "2. Uncheck 'Headers and footers'\n\n" +
            "This removes the date/time, page title, and about:blank footer."
        );

        const content = document.getElementById(id).innerHTML;

        const win = window.open('', '', 'width=1000,height=800');

        win.document.write(`
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">

            <!-- Load clean print-specific CSS -->
    <style>
/* GENERAL STYLES */
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    color: #000;
}

.print-area {
    width: 100%;
}

/* TABLE */
.print-area table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.print-area table th,
.print-area table td {
    border: 1px solid #000;
    padding: 6px 8px;
}

/* HEADER ALIGNMENT */
.print-area .pr-header-title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    margin-top: 10px;
}

.print-area .pr-logo {
    width: 180px;
    display: block;
    margin: 0 auto 10px auto;
}

/* CHECKBOXES */
.print-area .checkbox-inline {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-right: 10px;
}

/* SIGNATURE LINES */
.print-area .signature-line {
    width: 180px;
    height: 1px;
    background: #000;
    margin: 6px auto 0 auto;
}

/* CATEGORY SECTION */
.print-area .category-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 18px;
    margin-bottom: 18px;
}

.print-area .category-item {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 200px;
}

.print-area .category-box {
    width: 30px;
    height: 15px;
    border: 1px solid #000;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}

.print-area .category-label {
    font-size: 13px;
    font-weight: bold;
    letter-spacing: 0.5px;
}

/* PRINT-SPECIFIC */
@media print {
    body {
        margin: 0;
        color: #000;
        margin: 20px auto 10px auto; /* 20px top margin, 10px bottom */
    }

    .no-print {
        display: none !important;
    }

    .print-area table {
        page-break-inside: auto;
    }

    .print-area tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }

    .print-area {
        width: 100%;
    }
}
</style>

        </head>

        <body>
            <div class="pr-wrapper">
                ${content}
            </div>

            <div class="no-print" style="text-align:right; margin-top:20px;">
                <button onclick="window.print()" 
                    style="
                        padding: 8px 14px;
                        background:#2563eb;
                        color:#fff;
                        border-radius:6px;
                        border:none;
                        cursor:pointer;">
                    Print
                </button>
            </div>
        </body>
        </html>
    `);

        win.document.close();

        win.onload = function() {
            win.focus();
        };
    }
</script>
