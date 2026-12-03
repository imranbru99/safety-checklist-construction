<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistConstructionRecord extends Model
{
    protected $table = 'b0228_record';

    protected $fillable = ['checklist_name', 'site_name', 'checked_at', 'reference_code', 'due_on', 'money_amount'];

    protected $casts = ['checked_at' => 'datetime', 'due_on' => 'date', 'money_amount' => 'decimal:2'];
}
