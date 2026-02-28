<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestMaster extends Model
{
    use HasFactory;
    public $table = 'Test_master';
    protected $fillable = [
        'name',
        'title',
        'amount',
        'Specialty_id',
        'Habit_id',
        'Symptom_id',
        'Risk_id',
        'created_at',
        'updated_at',
    ];

    public function packages()
    {
        return $this->belongsToMany(PackageMaster::class, 'package_tests', 'test_ids', 'package_id');
    }
}
