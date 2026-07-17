<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = ['po_number', 'date', 'supplier_id', 'total_amount', 'status', 'user_id'];

    public function items() { return $this->hasMany(PurchaseOrderItem::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function debts(){ return $this->hasMany(SupplierDebt::class); }
}