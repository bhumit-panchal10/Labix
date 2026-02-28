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
        'Preparation',
        'TurnaroundTime',
        'meta_title',
        'meta_keyword',
        'meta_desc',
        'head',
        'body',
        'created_at',
        'updated_at',
    ];

    public function tests()
    {
        return $this->belongsToMany(TestMaster::class, 'package_tests', 'package_id', 'test_ids');
    }

    public function packageDescription()
    {
        return $this->hasOne(PackageDescription::class, 'Package_id');
    }
}
