<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseRequisition;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
   public function boot()
{
    View::composer('*', function ($view) {
        $user = Auth::user();
        $pendingApprovalCount = 0;

        if ($user) {
            $level = match ($user->role) {
                'approver_1' => 1,
                'approver_2' => 2,
                'approver_final' => 3,
                default => null,
            };

            if ($level) {
                $pendingApprovalCount = PurchaseRequisition::where('status', 'pending')
                    ->where('approval_level', $level)
                    ->count();
            }
        }

        $view->with('pendingApprovalCount', $pendingApprovalCount);
    });
}
}
