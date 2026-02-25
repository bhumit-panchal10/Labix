<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    protected $table = 'Specialty';

    protected $fillable = [
        'name',
        'image',
        'iStatus',
        'isDelete',
        'strIP',
    ];
}
