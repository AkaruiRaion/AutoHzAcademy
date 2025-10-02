<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'publish_date',
        'image',
        'content'
    ];

    protected $casts = [
        'publish_date' => 'datetime'
    ];
}
