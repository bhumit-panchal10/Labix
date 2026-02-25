<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    protected $table = 'Risk';

    protected $fillable = [
        'name',
        'image',
        'iStatus',
        'isDelete',
        'strIP',
    ];
}
