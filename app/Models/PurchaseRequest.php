<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{
  protected $fillable = [
    'pr_number',
    'requested_by',
    'department',
    'pr_date',
    'status',
];

}
