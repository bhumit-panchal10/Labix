<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsMaster extends Model
{
    use HasFactory;
    public $table = 'cms';

    protected $fillable = [
        'strTitle',
        'strDescription',
        'slugname',
    ];

    protected $dates = [
        'created_at',
        'updated_at',

    ];
}
