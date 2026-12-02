<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitzvahCheck extends Model
{
    protected $table = 'mitzvah_checks';

    protected $fillable = ['practice_name', 'checked_on', 'kept', 'streak', 'missed', 'sphere', 'note'];

    protected $casts = ['checked_on' => 'date', 'kept' => 'boolean', 'missed' => 'boolean'];
}
