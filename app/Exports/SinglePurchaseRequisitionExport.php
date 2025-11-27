<?php

namespace App\Exports;

use App\Models\PurchaseRequisition;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Storage;

class SinglePurchaseRequisitionExport
{
    protected $pr;

    public function __construct(PurchaseRequisition $pr)
    {
        $this->pr = $pr;
    }

    public function download()
    {
        $templatePath = storage_path('app/templates/pr_template.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Header Info
        $sheet->setCellValue('C4', $this->pr->pr_no);
        $sheet->setCellValue('C5', $this->pr->pr_date);
        $sheet->setCellValue('C6', $this->pr->requested_by);
        $sheet->setCellValue('C7', $this->pr->section);
        $sheet->setCellValue('C8', $this->pr->branch);
        $sheet->setCellValue('C9', $this->pr->category);
        $sheet->setCellValue('C10', $this->pr->remarks);

        // Items
        $startRow = 13;
        foreach ($this->pr->items as $index => $item) {
            $row = $startRow + $index;
            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $item->description);
            $sheet->setCellValue("C{$row}", $item->quantity);
            $sheet->setCellValue("D{$row}", $item->unit);
        }

        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'pr') . '.xlsx';
        $writer->save($tempFile);

        return response()->download($tempFile, "{$this->pr->pr_no}.xlsx")->deleteFileAfterSend(true);
    }
}
