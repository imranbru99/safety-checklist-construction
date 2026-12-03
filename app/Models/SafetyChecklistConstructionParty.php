<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistConstructionParty extends Model
{
    protected $table = 'b0228_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'location_name', 'handler_name', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
