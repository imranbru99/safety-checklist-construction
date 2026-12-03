<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistConstructionCrew extends Model
{
    protected $table = 'b0228_crew';

    protected $fillable = ['role_title', 'phone_no', 'hired_on', 'active_crew', 'station_name', 'badge_code'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
