<?php
namespace App\Http\Controllers;

use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequestItem;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SinglePurchaseRequisitionExport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class PurchaseRequisitionController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Base query
        $query = PurchaseRequisition::query();

        if ($user->role === 'superadmin') {
            // Superadmin sees all PRs, no section restriction
            $query->latest();
        } elseif ($user->role === 'approver') {
            // Get all assigned sections for this approver
            $assignedSections = $user->sectionUsers()->pluck('section')->toArray();

            $query->where('status', 'for_approval')
                ->whereIn('section', $assignedSections)
                ->latest();
        } elseif ($user->role === 'checker') {
            $assignedSections = $user->sectionUsers()->pluck('section')->toArray();

            $query->where('status', 'pending')
                ->whereIn('section', $assignedSections)
                ->latest();
        } elseif ($user->role === 'receiver') {
            // Receivers see all sections for 'for_receiving'
            $query->where('status', 'for_receiving')
                ->latest();
        } elseif ($user->role === 'requester') {
            $query->where('requested_by', $user->name)
                ->latest();
        }

        // Apply search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('pr_no', 'like', '%' . $request->search . '%')
                    ->orWhere('requested_by', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by branch
        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }

        // Filter by section (optional)
        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }

        $prs = $query->paginate(10); // Use pagination

        return view('pr.index', compact('prs', 'user'));
    }



    public function create()
    {
        $user = auth()->user();

        // Raw user values
        $fullBranch = $user->branch ?? 'Head Office';
        $fullSection = $user->section ?? 'General';

        // Mappings
        $branchAcronyms = [
            'Head Office' => 'HO',
            'Makati' => 'MO',
            'VLD' => 'VLD',
            'Warehouse' => 'WHS',
            'Batangas' => 'BTG',
            'Bacolod' => 'BDC',
            'Ilo-ilo' => 'ILO',
            'Cabuyao' => 'CBY',
            'Cagayan De Oro' => 'CDO',
            'Cebu' => 'CEB',
            'Davao' => 'DVO',
        ];

        $sectionAcronyms = [
            'HR & GA' => 'HRD',
            'Accounting & Finance' => 'ACC',
            'Forwarding' => 'FWD',
            'Safety' => 'SAF',
            'Shipping' => 'VLS',
            'Trucking' => 'VLT',
            'MHO' => 'MHO',
            'SPD' => 'SPD',
            'IT' => 'ITS',
            'Purchasing' => 'PUR',
        ];

        // Resolve acronyms (codes)
        $branchCode = $branchAcronyms[$fullBranch] ?? 'HO';
        $sectionCode = $sectionAcronyms[$fullSection] ?? strtoupper(preg_replace('/[^A-Z]/', '', $fullSection));

        // Generate PR number
        $year = now()->year;

        $latest = PurchaseRequisition::where('branch', $fullBranch)
            ->where('section', $fullSection)
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'desc')
            ->first();

        $lastNumber = 0;
        if ($latest && preg_match('/(\d{3})$/', $latest->pr_no, $matches)) {
            $lastNumber = intval($matches[1]);
        }

        $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        $pr_no = "{$branchCode}-{$sectionCode}-{$year}-{$newNumber}";

        $categories = ['Supplies', 'Office Equipment', 'Machine/Equipment/Tools', 'Spare Parts', 'Services', 'Other'];

        return view('pr.create', compact('pr_no', 'categories', 'fullBranch', 'fullSection'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pr_date' => 'required|date',
            'items' => 'required|array',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string',
            'section' => 'required|string',
        ]);

        $user = auth()->user();
        $branch = $user->branch ?? 'Head Office';
        $requested_by = $user->name;
        $sectionInput = $request->input('section');

        $sectionMap = [
            'HR & GA' => 'HRD',
            'Accounting & Finance' => 'ACC',
            'Forwarding' => 'FWD',
            'Safety' => 'SAF',
            'Shipping' => 'VLS',
            'Trucking' => 'VLT',
            'MHO' => 'MHO',
            'SPD' => 'SPD',
            'IT' => 'ITS',
            'Purchasing' => 'PUR',
        ];

        $section = $sectionMap[$sectionInput] ?? strtoupper(preg_replace('/[^A-Z]/', '', $sectionInput));

        $year = now()->year;

        $latest = PurchaseRequisition::where('section', $section)
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'desc')
            ->first();

        $lastNumber = 0;
        if ($latest && preg_match('/(\d{3})$/', $latest->pr_no, $matches)) {
            $lastNumber = intval($matches[1]);
        }

        $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        $pr_no = "HO-{$section}-{$year}-{$newNumber}";

        $pr = PurchaseRequisition::create([
            'pr_no' => $pr_no,
            'branch' => $branch,
            'section' => $section,
            'pr_date' => $request->pr_date,
            'urgency' => $request->input('urgency', 'Low'),
            'requested_by' => $requested_by,
            'status' => 'pending',
            'category' => $request->category,
            'remarks' => $request->remarks
        ]);

        foreach ($request->items as $item) {
            $pr->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'PR submitted with number: ' . $pr_no);
    }

    public function show($id)
    {
        $pr = PurchaseRequisition::with('items')->findOrFail($id);
        return view('pr.show', compact('pr'));
    }

    public function edit($id)
    {
        $pr = PurchaseRequisition::with('items')->findOrFail($id);

        if (auth()->user()->name !== $pr->requested_by || $pr->status !== 'pending') {
            abort(403, 'Unauthorized to edit this PR.');
        }

        return view('pr.edit', compact('pr'));
    }

    public function update(Request $request, $id)
    {
        $pr = PurchaseRequisition::with('items')->findOrFail($id);

        if (auth()->user()->name !== $pr->requested_by || $pr->status !== 'pending') {
            abort(403, 'Unauthorized to update this PR.');
        }

        $request->validate([
            'pr_date' => 'required|date',
            'items' => 'required|array',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string',
            'category' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        $pr->update([
            'pr_date' => $request->pr_date,
            'urgency' => $request->input('urgency', 'Low'),
            'category' => $request->category,
            'remarks' => $request->remarks,
        ]);

        $pr->items()->delete();
        foreach ($request->items as $item) {
            $pr->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
            ]);
        }

        return redirect()->route('pr.index')->with('success', 'PR updated successfully.');
    }

    public function pending()
    {
        $user = auth()->user();

        // If user is superadmin, show all pending PRs
        if ($user->role === 'superadmin') {
            $pendingRequisitions = PurchaseRequisition::where('status', 'pending')->get();
        } else {
            $roleLevelMap = [
                'checker' => 1,
                'approver' => 2,
            ];

            $level = $roleLevelMap[$user->role] ?? null;

            if (is_null($level)) {
                abort(403, 'Unauthorized access.');
            }

            $pendingRequisitions = PurchaseRequisition::where('status', 'pending')
                ->where('approval_level', $level)
                ->get();
        }

        return view('pr.pending', compact('pendingRequisitions'));
    }



    public function exportSingleExcel($id)
    {
        $pr = PurchaseRequisition::with('items')->findOrFail($id);
        return Excel::download(new SinglePurchaseRequisitionExport($pr), "{$pr->pr_no}.xlsx");
    }

    public function exportSinglePDF($id)
    {
        $pr = PurchaseRequisition::with('items')->findOrFail($id);
        $pdf = Pdf::loadView('pr.export.single_pdf', compact('pr'))->setPaper('a4');
        return $pdf->download("{$pr->pr_no}.pdf");
    }

    public function printModal($id)
    {
        $pr = PurchaseRequisition::with('items')->findOrFail($id);
        return view('pr.export.print_modal', compact('pr'));
    }

    public function previewExcelModal($id)
    {
        $pr = PurchaseRequisition::with('items')->findOrFail($id);

        $templatePath = storage_path('app/exports/pr_template.xlsx');
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Fill header info
        $sheet->setCellValue('B3', 'PR NO. ' . $pr->pr_no);
        $sheet->setCellValue('B4', $pr->section ?? '');
        $sheet->setCellValue('G4', optional($pr->required_date)->format('F d, Y'));

        // Fill item rows starting from row 8
        $startRow = 8;
        foreach ($pr->items as $index => $item) {
            $row = $startRow + $index;
            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $item->description);
            $sheet->setCellValue("E{$row}", $item->quantity);
            $sheet->setCellValue("F{$row}", $item->uom);
            $sheet->setCellValue("G{$row}", $item->unit_cost);
            $sheet->setCellValue("H{$row}", $item->total_cost);
        }

        // Convert to HTML
        $writer = IOFactory::createWriter($spreadsheet, 'Html');
        ob_start();
        $writer->save('php://output');
        $htmlOutput = ob_get_clean();

        return view('pr.export.print_modal', compact('htmlOutput'));
    }

    public function checkerIndex()
    {
        $user = auth()->user();

        $query = PurchaseRequisition::where('status', 'pending');

        // Checker sees only their section
        if ($user->role === 'checker') {
            $query->where('section', $user->section);
        }
        // Superadmin sees all pending PRs, no restrictions
        elseif ($user->role === 'superadmin') {
            // No additional filter
        }
        // Other roles should not access this page
        else {
            abort(403, 'Unauthorized access.');
        }

        $prs = $query->latest()->get();

        return view('pr.checker', compact('prs'));
    }


    public function check(Request $request, $id)
    {
        $pr = PurchaseRequisition::findOrFail($id);

        $user = auth()->user();

        // Only allow checker of same section OR superadmin
        if ($user->role !== 'superadmin' && $pr->section !== $user->section) {
            abort(403);
        }

        $decision = $request->input('decision');

        if ($decision === 'approved') {
            $pr->status = 'for_approval';  // << Moved to approver queue
            $pr->checked_by = $user->name;
            $pr->checked_at = now();
        } elseif ($decision === 'rejected') {
            $pr->status = 'rejected';
        }

        $pr->save();

        return back()->with('success', 'PR has been ' . $decision . '.');
    }

    public function finalApprovalsIndex()
    {
        $user = Auth::user();

        // Only allow superadmin or approver
        if (!in_array($user->role, ['superadmin', 'approver', 'final_approver'])) {
            abort(403, 'Unauthorized access.');
        }

        // Base query: PRs ready for final approval
        $query = PurchaseRequisition::where('status', 'for_approval');

        // Approver sees only PRs from their assigned sections
        if ($user->role === 'approver') {
            $assignedSections = $user->sectionUsers()->pluck('section')->toArray();
            $query->whereIn('section', $assignedSections);
        }

        $prs = $query->latest()->get();

        return view('pr.final_approvals', compact('prs'));
    }

    /**
     * Handle final approval or rejection
     */
    public function finalDecision(Request $request, $id)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['superadmin', 'approver', 'final_approver'])) {
            abort(403, 'Unauthorized access.');
        }

        $pr = PurchaseRequisition::findOrFail($id);

        if ($user->role === 'approver') {
            $assignedSections = $user->sectionUsers()->pluck('section')->toArray();
            if (!in_array($pr->section, $assignedSections)) {
                abort(403, 'Unauthorized access to this section.');
            }
        }

        $decision = $request->input('decision');   // approve or reject
        $comments = $request->input('comments');   // comments

        if ($decision === 'approved') {

            $pr->status = 'for_receiving';
            $pr->approved_by = $user->name;
            $pr->approval_comments = $comments;
            $pr->approved_at = now();

        } elseif ($decision === 'reject') {

            $pr->status = 'rejected';
            $pr->approved_by = $user->name;
            $pr->approval_comments = $comments;
            $pr->approved_at = now();

        } else {
            abort(400, 'Invalid decision.');
        }

        $pr->save();

        return redirect()->back()->with(
            'success',
            'PR ' . $pr->pr_no . ' has been ' . ($decision === 'approve' ? 'approved' : 'rejected') . '.'
        );
    }

       public function receiveIndex()
    {
        $user = Auth::user();

        if (!in_array($user->role, ['superadmin', 'receiver'])) {
            abort(403, 'Unauthorized access.');
        }

        $readyToReceive = PurchaseRequisition::where('status', 'for_receiving')
            ->latest()
            ->get();

        return view('pr.receive', compact('readyToReceive'));
    }

    /**
     * Mark a PR as received
     */
    public function markAsReceived($id)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['superadmin', 'receiver'])) {
            abort(403, 'Unauthorized access.');
        }

        $pr = PurchaseRequisition::findOrFail($id);

        if ($pr->status !== 'for_receiving') {
            return redirect()->back()->with('error', 'This PR is not ready to be received.');
        }

        $pr->status = 'received';
        $pr->received_by = $user->name;
        $pr->received_at = now();
        $pr->save();

        return redirect()->back()->with('success', 'PR ' . $pr->pr_no . ' has been marked as received.');
    }

}