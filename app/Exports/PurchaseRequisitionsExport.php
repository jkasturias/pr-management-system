<?php

namespace App\Exports;

use App\Models\PurchaseRequisition;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PurchaseRequisitionsExport implements FromCollection, WithHeadings
{
    /**
     * Return a collection of data for the export
     */
    public function collection()
    {
        return PurchaseRequisition::select('id', 'pr_number', 'section', 'requested_by', 'created_at')->get();
    }

    /**
     * Define Excel column headings
     */
    public function headings(): array
    {
        return [
            'ID',
            'PR Number',
            'Branch',
            'Requested By',
            'Created At'
        ];
    }
}
