<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableNight extends Model
{
    protected $table = 'table_nights';

    protected $fillable = ['gathering_name', 'host_name', 'meets_on', 'traditions', 'seats', 'debate_off', 'question'];

    protected $casts = ['meets_on' => 'date', 'debate_off' => 'boolean'];
}
