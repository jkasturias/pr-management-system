<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequestItem extends Model
{
    public function pr()
{
    return $this->belongsTo(PurchaseRequisition::class, 'purchase_requisition_id');
}

protected $fillable = ['category','description', 'quantity', 'unit', 'remarks'];

}
