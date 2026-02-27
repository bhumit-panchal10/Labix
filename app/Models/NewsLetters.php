<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsLetters extends Model
{
    protected $table = 'News_Letter';

    protected $fillable = [
        'date',
        'title',
        'image',
        'created_at',
        'updated_at',
    ];
}
