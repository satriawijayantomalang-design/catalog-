<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarehouseTransfer extends Model
{
    protected $fillable = ['transfer_number', 'date', 'from_warehouse_id', 'to_warehouse_id', 'notes', 'user_id', 'status'];

    public function items() { return $this->hasMany(WarehouseTransferItem::class); }
    public function fromWarehouse() { return $this->belongsTo(Warehouse::class, 'from_warehouse_id'); }
    public function toWarehouse() { return $this->belongsTo(Warehouse::class, 'to_warehouse_id'); }
    public function user() { return $this->belongsTo(User::class); }
}