<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'phone', 'address', 'dob', 'bio', 'profile_picture',
        'highest_qualification', 'university', 'passing_year'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
