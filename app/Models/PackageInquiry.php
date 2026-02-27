<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageInquiry extends Model
{
    protected $table = 'Package_inquiry';

    protected $fillable = [
        'name',
        'address',
        'whatsapp',
        'email',
        'query',
        'type',
        'created_at',
        'updated_at'
    ];
}
