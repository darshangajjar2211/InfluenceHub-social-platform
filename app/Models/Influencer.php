<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Influencer extends Model
{
    protected $fillable = [
        'user_id', 'username', 'bio', 'category', 'platform', 'followers', 'image',
        'location', 'tiktok_link', 'youtube_link', 'package_price'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function requests()
    {
        return $this->hasMany(Request::class);
    }
}
