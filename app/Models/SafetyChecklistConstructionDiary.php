<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistConstructionDiary extends Model
{
    protected $table = 'b0228_diary';

    protected $fillable = ['location_name', 'witness_name', 'attachment_ref', 'cost_impact', 'diary_note', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
