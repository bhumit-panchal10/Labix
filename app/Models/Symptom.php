<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Symptom extends Model
{
    protected $table = 'Symptom';

    protected $fillable = [
        'name',
        'image',
        'iStatus',
        'isDelete',
        'strIP',
    ];
}
