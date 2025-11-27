@extends('layouts.app')

@section('title', 'Edit Purchase Requisition')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-16">

        <!-- Header -->
        <div class="flex justify-between items-center">
            <a href="{{ route('pr.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>

        <!-- Form -->
        <form action="{{ route('pr.update', $pr->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Details -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">PR No.</label>
                    <input type="text" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-gray-900"
                        value="{{ $pr->pr_no }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Branch</label>
                    <input type="text" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-gray-900"
                        value="{{ $pr->branch }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Section</label>
                    <input type="text" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-gray-900"
                        value="{{ $pr->section }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Date Needed</label>
                    <input type="date" name="pr_date" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm"
                        value="{{ $pr->pr_date->format('Y-m-d') }}" required>
                </div>
            </div>

            <!-- Other Details -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Urgency</label>
                    <select name="urgency" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm" required>
                        @foreach (['Low', 'Medium', 'High'] as $urgency)
                            <option value="{{ $urgency }}" {{ $pr->urgency == $urgency ? 'selected' : '' }}>
                                {{ $urgency }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <input type="text" name="category" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm"
                        value="{{ $pr->category }}" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Prepared By</label>
                    <input type="text" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-gray-900"
                        value="{{ $pr->requested_by }}" readonly>
                </div>
            </div>

            <!-- Remarks -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Remarks</label>
                <textarea name="remarks" rows="2" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm" required>{{ $pr->remarks }}</textarea>
            </div>

            <!-- Items Table -->
            <div class="space-y-2">
                <h5 class="text-lg font-semibold text-gray-900">Items</h5>
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200" id="items-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase w-12">
                                    <button type="button" id="add-row"
                                        class="bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($pr->items as $index => $item)
                                <tr>
                                    <td class="px-3 py-2">
                                        <input type="text" name="items[{{ $index }}][description]"
                                            class="block w-full border-gray-300 rounded shadow-sm"
                                            value="{{ $item->description }}" required>
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" name="items[{{ $index }}][quantity]"
                                            class="block w-full border-gray-300 rounded shadow-sm"
                                            value="{{ $item->quantity }}" min="1" required>
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="text" name="items[{{ $index }}][unit]"
                                            class="block w-full border-gray-300 rounded shadow-sm"
                                            value="{{ $item->unit }}" required>
                                    </td>
                                    <td class="px-3 py-2">
                                        <button type="button"
                                            class="remove-row bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-right mt-4">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Update</button>
                <a href="{{ route('pr.index') }}"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 ml-2">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let rowIndex = {{ count($pr->items) }};

            document.getElementById('add-row').addEventListener('click', function() {
                const tbody = document.querySelector('#items-table tbody');
                const row = document.createElement('tr');
                row.classList.add('bg-white');
                row.innerHTML = `
            <td class="px-3 py-2">
                <input type="text" name="items[${rowIndex}][description]" class="block w-full border-gray-300 rounded shadow-sm" required>
            </td>
            <td class="px-3 py-2">
                <input type="number" name="items[${rowIndex}][quantity]" class="block w-full border-gray-300 rounded shadow-sm" min="1" required>
            </td>
            <td class="px-3 py-2">
                <input type="text" name="items[${rowIndex}][unit]" class="block w-full border-gray-300 rounded shadow-sm" required>
            </td>
            <td class="px-3 py-2">
                <button type="button" class="remove-row bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        `;
                tbody.appendChild(row);
                rowIndex++;
            });

            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row')) {
                    e.target.closest('tr').remove();
                }
            });
        });
    </script>
@endpush
