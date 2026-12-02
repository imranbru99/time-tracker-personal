<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalHour extends Model
{
    protected $table = 'personal_hours';

    protected $fillable = ['label', 'minutes', 'on_date', 'planned'];

    protected $casts = ['on_date' => 'date', 'planned' => 'boolean'];
}
