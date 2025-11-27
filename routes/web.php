<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseRequisitionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\ForcePasswordChange;

// Root redirect to login
Route::get('/', function () {
    return view('auth.login');
});

// Authentication routes
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Routes accessible to logged-in users who may need to change temp password
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Show change password page (accessible even if temp password)
    Route::get('/password/change', [UserController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [UserController::class, 'updatePassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| All other routes require login AND force password change if temp_password = true
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', ForcePasswordChange::class])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users management
    Route::resource('users', UserController::class);

    // Purchase Requisition routes
    Route::prefix('pr')->group(function () {
        Route::get('/', [PurchaseRequisitionController::class, 'index'])->name('pr.index');
        Route::get('/create', [PurchaseRequisitionController::class, 'create'])->name('pr.create');
        Route::post('/', [PurchaseRequisitionController::class, 'store'])->name('pr.store');

        Route::get('/pending', [PurchaseRequisitionController::class, 'pending'])->name('pr.pending');
        Route::post('/{id}/approve-level', [PurchaseRequisitionController::class, 'approveLevel'])->name('pr.approve');

        Route::get('/checker', [PurchaseRequisitionController::class, 'checkerIndex'])->name('pr.checker');
        Route::post('/checker/{id}', [PurchaseRequisitionController::class, 'check'])->name('pr.checker.check');

        Route::get('/final-approvals', [PurchaseRequisitionController::class, 'finalApprovalsIndex'])->name('pr.final_approvals');
        Route::post('/final/{id}', [PurchaseRequisitionController::class, 'finalDecision'])->name('pr.final');

        Route::get('/receive', [PurchaseRequisitionController::class, 'receiveIndex'])->name('pr.receive.index');
        Route::patch('/{id}/receive', [PurchaseRequisitionController::class, 'markAsReceived'])->name('pr.receive.update');

        Route::get('/{id}/print', [PurchaseRequisitionController::class, 'printModal'])->name('pr.print');
        Route::get('/{id}/export/excel', [PurchaseRequisitionController::class, 'exportSingleExcel'])->name('pr.export.excel');
        Route::get('/{id}/export/pdf', [PurchaseRequisitionController::class, 'exportSinglePDF'])->name('pr.export.pdf');

        Route::get('/{id}', [PurchaseRequisitionController::class, 'show'])->name('pr.show');
        Route::get('/{id}/edit', [PurchaseRequisitionController::class, 'edit'])->name('pr.edit');
        Route::put('/{id}', [PurchaseRequisitionController::class, 'update'])->name('pr.update');
        Route::delete('/{id}', [PurchaseRequisitionController::class, 'destroy'])->name('pr.destroy');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
