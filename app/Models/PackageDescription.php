<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageDescription extends Model
{
    use HasFactory;
    public $table = 'Package_description';
    protected $fillable = [
        'Who_should_consider_it',
        'Package_id',
        'What_it_helps_with',
        'How_often_to_repeat',
        'created_at',
        'updated_at',
    ];

    public function Package()
    {
        return $this->belongsToMany(PackageMaster::class, 'Package_id', 'id');
    }

    public function PackageMaster()
    {
        return $this->belongsTo(PackageMaster::class, 'Package_id');
    }
}
