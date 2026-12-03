<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistConstructionSupply extends Model
{
    protected $table = 'b0228_supply';

    protected $fillable = ['item_name', 'last_cost', 'next_delivery', 'min_order', 'contract_until', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
