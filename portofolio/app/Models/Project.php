<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'short_description' => 'array',
        'blog_content' => 'array',
    ];
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
