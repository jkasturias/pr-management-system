<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequisition extends Model
{
    // Explicit table name
    protected $table = 'purchase_requisitions';

    protected $fillable = [
        'pr_no',
        'branch',
        'section',
        'pr_date',
        'urgency',
        'requested_by',
        'category',
        'remarks',
        'status',
        'approval_level',
        'user_id',
        'created_by',    // Add if you have this column
        'updated_by',    // Add if you have this column
        'approved_by',   // Already present
    ];

    protected $casts = [
        'pr_date' => 'date',
        'final_approved_at' => 'datetime',
    ];

    // Relationships
    public function items()
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Original user relationship (usually creator)
    public function user()
    {
         return $this->belongsTo(User::class, 'requested_by', 'name');
    }

    // Helper: get last modified by (updater if exists, else creator)
    public function getLastModifiedByAttribute()
    {
        return $this->updater ?? $this->creator;
    }

 public function finalApproval(User $user, PurchaseRequisition $pr)
{
    if ($user->role === 'superadmin') return true;
    if ($user->role === 'approver' && $pr->section === $user->section) return true;
    return false;
}

}
