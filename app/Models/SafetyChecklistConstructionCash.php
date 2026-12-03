<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistConstructionCash extends Model
{
    protected $table = 'b0228_cash';

    protected $fillable = ['payer_name', 'due_on', 'method_name', 'reference_code', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'late_fee' => 'decimal:2'];
}
