<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\PurchaseRequisition;
use App\Models\SectionUser;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all sections assigned to the user
        $userSections = SectionUser::where('user_id', $user->id)->pluck('section')->toArray();

        // PR counts for sidebar
        $counts = [
            'for_checking' => 0,
            'for_approval' => 0,
            'for_receiving' => 0,
        ];

        if ($user->role === 'superadmin') {
            $counts['for_checking'] = PurchaseRequisition::where('status', 'pending')->count();
            $counts['for_approval'] = PurchaseRequisition::where('status', 'for_approval')->count();
            $counts['for_receiving'] = PurchaseRequisition::where('status', 'received')->count();
        } else {
            if ($user->role === 'checker') {
                $counts['for_checking'] = PurchaseRequisition::where('status', 'pending')
                    ->whereIn('section', $userSections)
                    ->count();
            }
            if ($user->role === 'approver') {
                $counts['for_approval'] = PurchaseRequisition::where('status', 'for_approval')
                    ->whereIn('section', $userSections)
                    ->count();
            }
            if ($user->role === 'receiver') {
                $counts['for_receiving'] = PurchaseRequisition::where('status', 'received')
                    ->whereIn('section', $userSections)
                    ->count();
            }
        }

        // Total requisitions
        $totalRequisitions = PurchaseRequisition::count();

        // Pending approvals
        if ($user->role === 'superadmin') {
            $pendingApprovals = PurchaseRequisition::whereIn('status', ['pending', 'for_approval'])->count();
        } elseif ($user->role === 'checker') {
            $pendingApprovals = PurchaseRequisition::where('status', 'pending')
                ->whereIn('section', $userSections)
                ->count();
        } elseif ($user->role === 'approver') {
            $pendingApprovals = PurchaseRequisition::where('status', 'for_approval')
                ->whereIn('section', $userSections)
                ->count();
        } else {
            $pendingApprovals = 0;
        }

        // Approved this month
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $approvedThisMonth = PurchaseRequisition::whereNotNull('received_at')
            ->whereBetween('received_at', [$startOfMonth, $endOfMonth])
            ->count();

        // Total value
        $totalValue = PurchaseRequisition::sum('total_amount');

        // Recent requisitions (last 5)
        $recentRequisitionsQuery = PurchaseRequisition::orderBy('updated_at', 'desc');
        if (in_array($user->role, ['checker', 'approver', 'receiver'])) {
            $recentRequisitionsQuery->whereIn('section', $userSections);
        }
        $recentRequisitions = $recentRequisitionsQuery->take(5)->get();

        return view('dashboard', compact(
            'totalRequisitions',
            'pendingApprovals',
            'approvedThisMonth',
            'totalValue',
            'recentRequisitions',
            'counts'
        ));
    }
}
