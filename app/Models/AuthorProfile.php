<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthorProfile extends Model
{
    protected $fillable = ['name', 'headline', 'biography', 'website', 'social_links'];

    protected function casts(): array
    {
        return ['social_links' => 'array'];
    }
}
