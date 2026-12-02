<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuietSit extends Model
{
    protected $table = 'quiet_sits';

    protected $fillable = ['sit_name', 'sat_on', 'verse_line', 'minutes', 'alone', 'method', 'afterword'];

    protected $casts = ['sat_on' => 'date', 'alone' => 'boolean'];
}
