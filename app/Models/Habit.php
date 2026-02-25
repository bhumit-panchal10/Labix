<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    protected $table = 'Habit';

    protected $fillable = [
        'name',
        'image',
        'iStatus',
        'isDelete',
        'strIP',
    ];
}
