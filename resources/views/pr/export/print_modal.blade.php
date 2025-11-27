<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PR - {{ $pr->pr_no }}</title>

    <!-- Tailwind compiled by Vite -->
    <link rel="stylesheet" href="{{ Vite::asset('resources/css/app.css') }}">

    <style>
        .print-area .pr-logo {
            margin-top: 30px;
            /* increases space above the logo */
            display: block;
            margin-left: auto;
            margin-right: auto;
        }


        /* Make print-area match A4 printable area */
        .print-area {
            width: 190mm;
            /* inside A4 210mm with 15mm left/right margin */
            margin: 0 auto !important;
            background: white;
        }

        .print-area tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        /* For long tables, allow clean page breaking */
        .print-area .page-break {
            page-break-before: always;
        }

        .print-area .pr-wrapper {
            width: 100%;
        }

        /* TABLE */
        .print-area table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            page-break-inside: avoid;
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
            margin-left: auto;
            margin-right: auto;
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
        /* CATEGORY SECTION SCOPED FOR PRINT */
        .print-area .print-category-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            /* smaller gap for printing */
            margin-bottom: 12px;
        }

        .print-area .print-category-item {
            display: flex;
            align-items: center;
            gap: 6px;
            /* smaller gap between box and label */
            min-width: 150px;
            /* ensure it fits on A4 */
        }


        /* PRINT SPECIFIC */
        @media print {
            .print-area .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="p-6 bg-white text-gray-900">

    <div class="print-area">
        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-20">
        </div>

        <!-- Title + PR No -->
        <div class="relative text-center mb-4">
            <h1 class="text-2xl font-bold">PURCHASE REQUISITION</h1>
            <div class="absolute right-0 top-0 text-lg font-semibold">
                PR No: {{ $pr->pr_no }}
            </div>
        </div>

        <!-- Category Checkboxes -->
        @php
            $categories = [
                'Supplies',
                'Office Equipment',
                'Service',
                'Spareparts',
                'Machine/Equipment/Tools',
                'Others',
            ];
        @endphp

        <div class="flex flex-wrap justify-center gap-5 mb-4">
            @foreach ($categories as $cat)
                <div class="flex items-center gap-2 min-w-[200px]">
                    <div class="w-4 h-4 border border-black flex items-center justify-center">
                        {!! strtolower($pr->category) === strtolower($cat) ? '&#10003;' : '' !!}
                    </div>
                    <span class="text-sm font-semibold">{{ strtoupper($cat) }}</span>
                </div>
            @endforeach
        </div>

        <!-- Department & Date Needed -->
        <div class="flex justify-between mb-4 text-sm font-medium">
            <div>Requesting Department / Section: <span class="font-normal">{{ $pr->section }}</span></div>
            <div>Date Needed: <span
                    class="font-normal">{{ \Carbon\Carbon::parse($pr->pr_date)->format('Y-m-d') }}</span>
            </div>
        </div>

        <!-- Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full border border-black border-collapse text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th colspan="4" class="border border-black px-2 py-1 text-center">To be filled up by
                            Requesting
                            Department</th>
                        <th colspan="3" class="border border-black px-2 py-1 text-center">To be filled up by
                            Purchasing
                        </th>
                    </tr>
                    <tr>
                        <th class="border border-black px-2 py-1 w-1/12">Item No</th>
                        <th class="border border-black px-2 py-1">Description</th>
                        <th class="border border-black px-2 py-1 w-1/12">Qty</th>
                        <th class="border border-black px-2 py-1 w-1/12">UOM</th>
                        <th class="border border-black px-2 py-1 w-1/12">Unit Cost</th>
                        <th class="border border-black px-2 py-1 w-1/12">Total Cost</th>
                        <th class="border border-black px-2 py-1 w-1/5">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pr->items as $index => $item)
                        <tr>
                            <td class="border border-black px-2 py-1">{{ $index + 1 }}</td>
                            <td class="border border-black px-2 py-1">{{ $item->description }}</td>
                            <td class="border border-black px-2 py-1">{{ $item->quantity }}</td>
                            <td class="border border-black px-2 py-1">{{ $item->unit }}</td>
                            <td class="border border-black px-2 py-1">{{ number_format($item->unit_cost, 2) }}</td>
                            <td class="border border-black px-2 py-1">
                                {{ number_format($item->unit_cost * $item->quantity, 2) }}</td>
                            <td class="border border-black px-2 py-1">{{ $item->remarks }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="7" class="border border-black px-2 py-1">
                            <strong>Notes / Special Instruction/s:</strong> {{ $pr->remarks ?? 'N/A' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Signatures -->
        @php
            $signatures = [
                ['label' => 'Prepared By:', 'name' => $pr->requested_by, 'date' => $pr->created_at->format('Y-m-d')],
                [
                    'label' => 'Checked / Recommended By:',
                    'name' => $pr->checked_by ?? '________________',
                    'date' => $pr->checked_at,
                ],
                [
                    'label' => 'Approved By:',
                    'name' => $pr->approved_by ?? '________________',
                    'date' => $pr->approved_at,
                ],
                [
                    'label' => 'Received By (Purchasing):',
                    'name' => $pr->received_by ?? '________________',
                    'date' => $pr->received_at,
                ],
            ];
        @endphp

        <table class="w-full mt-8 text-sm">
            <tr>
                @foreach ($signatures as $sig)
                    <td class="border-t border-black text-center pt-2">
                        <span class="font-semibold block mb-2">{{ $sig['label'] }}</span>
                        <div>{{ $sig['name'] }}</div>
                        <div class="text-xs">{{ $sig['date'] }}</div>
                    </td>
                @endforeach
            </tr>
        </table>

        <div class="text-right mt-4 text-xs">
            HRGA-F-PL-0002-B PR
        </div>
    </div>

</body>

</html>
