@extends('layouts.app')

@section('title', 'Purchase Requisition Details')

@section('content')


    <!-- Back Button -->
    <!-- Back Button -->
    @php
        // Use the previous URL or fallback to PR index
        $backUrl = url()->previous();

        // Optional: restrict fallback to known routes
        if (
            !str_contains($backUrl, route('pr.index')) &&
            !str_contains($backUrl, route('pr.checker')) &&
            !str_contains($backUrl, route('pr.final_approvals')) &&
            !str_contains($backUrl, route('pr.receive.index'))
        ) {
            $backUrl = route('pr.index');
        }
    @endphp

    <div class="flex justify-start mb-4 mt-12 mx-4">
        <a href="{{ $backUrl }}"
            class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition mt-8">
            <i class="bi bi-arrow-left"></i>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Back to List</span>
        </a>
    </div>


    <div class="max-w-6xl mx-auto my-6 p-4 bg-white shadow rounded-lg">
        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-32">
        </div>

        <!-- Title & PR Number -->
        <div class="relative mb-6">
            <h4 class="text-2xl font-bold text-center">PURCHASE REQUISITION</h4>
            <div class="absolute top-0 right-0 text-gray-700 font-semibold">
                PR No: {{ $pr->pr_no }}
            </div>
        </div>

        <!-- Category Checkboxes -->
        @php
            $categories = [
                'Supplies',
                'Office Equipment',
                'Machine/Equipment/Tools',
                'Spare Parts',
                'Services',
                'Other',
            ];
        @endphp

        <div class="grid grid-cols-3 gap-4 mb-4">
            @foreach ($categories as $cat)
                <label class="flex items-center gap-2">
                    <input type="checkbox" disabled {{ $pr->category === $cat ? 'checked' : '' }} class="w-4 h-4">
                    <span>{{ $cat }}</span>
                </label>
            @endforeach
        </div>

        <!-- Department & Date -->
        <div class="flex justify-between mb-6 text-gray-700 font-medium">
            <div>Requesting Department / Section: {{ $pr->section }}</div>
            <div>Date Needed: {{ \Carbon\Carbon::parse($pr->pr_date)->format('Y-m-d') }}</div>
        </div>

        <!-- Items Table -->
        <div class="overflow-x-auto mb-6">
            <table class="min-w-full border border-gray-300 text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th colspan="4" class="border px-3 py-2 text-center">Requesting Dept</th>
                        <th colspan="3" class="border px-3 py-2 text-center">Purchasing</th>
                    </tr>
                    <tr>
                        <th class="border px-2 py-1">Item No.</th>
                        <th class="border px-2 py-1">Item Description</th>
                        <th class="border px-2 py-1">Qty</th>
                        <th class="border px-2 py-1">UOM</th>
                        <th class="border px-2 py-1">Unit Cost</th>
                        <th class="border px-2 py-1">Total Cost</th>
                        <th class="border px-2 py-1">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pr->items as $i => $item)
                        <tr class="text-center">
                            <td class="border px-2 py-1">{{ $i + 1 }}</td>
                            <td class="border px-2 py-1 text-left">{{ $item->description }}</td>
                            <td class="border px-2 py-1">{{ $item->quantity }}</td>
                            <td class="border px-2 py-1">{{ $item->unit }}</td>
                            <td class="border px-2 py-1">₱{{ number_format($item->unit_cost, 2) }}</td>
                            <td class="border px-2 py-1">₱{{ number_format($item->unit_cost * $item->quantity, 2) }}</td>
                            <td class="border px-2 py-1">{{ $item->remarks ?? '-' }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="7" class="border px-3 py-2">
                            <strong>Notes / Special Instructions:</strong>
                            <div class="border p-2 mt-1">{{ $pr->remarks ?? '-' }}</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Signature Section -->
        <div class="grid grid-cols-4 gap-2 text-center mb-6 text-sm font-medium">
            <div class="border p-2">
                <strong>Prepared By:</strong><br>
                {{ $pr->requested_by }}<br>
                {{ $pr->created_at->format('Y-m-d') }}
            </div>
            <div class="border p-2">
                <strong>Checked / Recommended By:</strong><br>
                {{ $pr->checked_by ?? '_________________' }}<br>
                {{ $pr->checked_at ? \Carbon\Carbon::parse($pr->received_at)->format('Y-m-d') : '' }}
            </div>

            <div class="border p-2">
                <strong>Approved By:</strong><br>
                {{ $pr->approved_by ?? '_________________' }}<br>
                {{ $pr->approved_at ? \Carbon\Carbon::parse($pr->received_at)->format('Y-m-d') : '' }}
            </div>

            <div class="border p-2">
                <strong>Received By:</strong><br>
                {{ $pr->received_by ?? '_________________' }}<br>
                {{ $pr->received_at ? \Carbon\Carbon::parse($pr->received_at)->format('Y-m-d') : '' }}
            </div>

        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-2">
            @php $user = auth()->user(); @endphp

            @if ($user->role === 'receiver' && $pr->status === 'approved_by_approver_2')
                <form action="{{ route('pr.receive', $pr->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Mark as
                        Received</button>
                </form>
                <button onclick="window.print()"
                    class="px-4 py-2 border border-gray-400 rounded hover:bg-gray-100">Print</button>
            @elseif (in_array($user->role, ['approver_1', 'approver_2']) && $pr->status === 'pending')
                <form action="{{ route('pr.approve.level', $pr->id) }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="comments" value="">
                    <button type="submit" name="decision" value="rejected"
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Reject</button>
                    <button type="submit" name="decision" value="approved"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Approve</button>
                </form>
            @endif
        </div>

    </div>
@endsection
