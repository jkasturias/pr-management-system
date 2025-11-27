@extends('layouts.app')
@section('title', 'Purchase Requisition - Create New PR')
@section('content')

<div class="max-w-6xl mx-auto px-4 py-16">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">

        <a href="{{ route('pr.index') }}"
           class="inline-flex items-center gap-2 bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition no-underline">

            <!-- Back Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to List
        </a>
    </div>

    <!-- Form Start -->
    <form action="{{ route('pr.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Basic Details -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">PR No.</label>
                <input type="text" value="{{ $pr_no }}" readonly
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Branch</label>
                <input type="text" name="branch" value="{{ $fullBranch }}" readonly
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Section</label>
                <input type="text" name="section" value="{{ $fullSection }}" readonly
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Date Needed</label>
                <input type="date" name="pr_date" value="{{ old('pr_date') }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
        </div>

        <!-- Other Details -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Urgency</label>
                <select name="urgency" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="Low" {{ old('urgency') == 'Low' ? 'selected' : '' }}>Low</option>
                    <option value="Medium" {{ old('urgency') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="High" {{ old('urgency') == 'High' ? 'selected' : '' }}>High</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Category</label>
                <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Select Category</option>
                    @foreach (['Supplies', 'Office Equipment', 'Spare Parts', 'Machine/Equipment/Tools', 'Services', 'Other'] as $category)
                        <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Prepared By</label>
                <input type="text" name="requested_by" value="{{ Auth::user()->name }}" readonly
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100">
            </div>
        </div>

        <!-- Remarks -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Notes and Special Instructions</label>
            <textarea name="remarks" rows="2" required
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('remarks') }}</textarea>
        </div>

        <!-- Items Table -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <h5 class="text-lg font-semibold">Items</h5>
                <button type="button" id="add-row"
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Item
                </button>
            </div>

            <table class="w-full table-auto border border-gray-300 rounded-md overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-2 text-left w-16">Item No.</th>
                        <th class="border px-2 py-2 text-left">Description</th>
                        <th class="border px-2 py-2 text-left">Quantity</th>
                        <th class="border px-2 py-2 text-left">Unit</th>
                        <th class="border px-2 py-2 w-16 text-center">Action</th>
                    </tr>
                </thead>

                <tbody id="items-table">
                    <tr>
                        <td class="border px-2 py-1 text-center">1</td>
                        <td class="border px-2 py-1">
                            <input type="text" name="items[0][description]" value="{{ old('items.0.description') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm" required>
                        </td>

                        <td class="border px-2 py-1">
                            <input type="number" name="items[0][quantity]" value="{{ old('items.0.quantity') }}"
                                   min="1" class="w-full rounded-md border-gray-300 shadow-sm" required>
                        </td>

                        <td class="border px-2 py-1">
                            <input type="text" name="items[0][unit]" value="{{ old('items.0.unit') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm" required>
                        </td>

                        <td class="border px-2 py-1 text-center">
                            <button type="button"
                                    class="remove-row bg-red-600 text-white p-1 rounded hover:bg-red-700 transition inline-flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Submit -->
        <div class="text-right">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                Submit
            </button>
        </div>

    </form>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addBtn = document.getElementById('add-row');
    const tableBody = document.getElementById('items-table');

    function updateSerialNumbers() {
        Array.from(tableBody.querySelectorAll('tr')).forEach((tr, i) => {
            tr.querySelector('td:first-child').textContent = i + 1;
            tr.querySelector('input[name*="[description]"]').setAttribute('name', `items[${i}][description]`);
            tr.querySelector('input[name*="[quantity]"]').setAttribute('name', `items[${i}][quantity]`);
            tr.querySelector('input[name*="[unit]"]').setAttribute('name', `items[${i}][unit]`);
        });
    }

    addBtn.addEventListener('click', function() {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td class="border px-2 py-1 text-center">0</td>
            <td class="border px-2 py-1">
                <input type="text" name="items[0][description]" class="w-full rounded-md border-gray-300 shadow-sm" required>
            </td>
            <td class="border px-2 py-1">
                <input type="number" name="items[0][quantity]" min="1" class="w-full rounded-md border-gray-300 shadow-sm" required>
            </td>
            <td class="border px-2 py-1">
                <input type="text" name="items[0][unit]" class="w-full rounded-md border-gray-300 shadow-sm" required>
            </td>
            <td class="border px-2 py-1 text-center">
                <button type="button" class="remove-row bg-red-600 text-white p-1 rounded hover:bg-red-700 transition inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </td>
        `;
        tableBody.appendChild(newRow);
        updateSerialNumbers();
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
            updateSerialNumbers();
        }
    });

    // Initial S.No update
    updateSerialNumbers();
});
</script>
@endpush
