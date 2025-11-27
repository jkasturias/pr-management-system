<?php

namespace App\Exports;

use App\Models\PurchaseRequisition;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStartRow;

class PurchaseRequisitionTemplateExport implements FromCollection, WithMapping, WithStartRow
{
    public function collection()
    {
        return PurchaseRequisition::select('pr_number', 'status', 'total_amount', 'created_at')->get();
    }

    public function map($row): array
    {
        return [
            $row->pr_number,
            $row->status,
            $row->total_amount,
            $row->created_at->format('Y-m-d'),
        ];
    }

    public function startRow(): int
    {
        return 6; // adjust to match where data starts in your template
    }


}
