<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PurchaseRequisitionsExport;
use Maatwebsite\Excel\Facades\Excel;

class PRExportController extends Controller
{
    public function exportExcel(Request $request)
    {
        $prs = PurchaseRequest::with('items')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Purchase Requisitions');

        // Headers
        $sheet->fromArray(['PR No', 'Requested By', 'Branch', 'Date', 'Status'], null, 'A1');

        // Data
        $row = 2;
        foreach ($prs as $pr) {
            $sheet->fromArray([
                $pr->pr_no,
                $pr->requested_by,
                $pr->branch,
                $pr->pr_date,
                ucfirst($pr->status),
            ], null, "A{$row}");
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'purchase_requisitions.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);

        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }

    public function exportPDF(Request $request)
    {
        $prs = PurchaseRequest::with('items')->get();
        $pdf = Pdf::loadView('pr.exports.pdf', compact('prs'));

        return $pdf->download('purchase_requisitions.pdf');
    }
    public function exportExcelExport()
    {
        return Excel::download(new PurchaseRequisitionsExport, 'purchase_requisitions.xlsx');
    }
}
