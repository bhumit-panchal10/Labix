<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageMaster extends Model
{
    use HasFactory;
    public $table = 'Package_master';
    protected $fillable = [
        'name',
        'title',
        'rate',
        'image',
        'slugname',
        'description',
        'created_at',
        'updated_at',
    ];
}
