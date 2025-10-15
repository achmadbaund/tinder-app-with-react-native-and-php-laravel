<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Swipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'swiper_id',
        'swiped_id',
        'direction',
    ];

    /**
     * Get the user who made the swipe
     */
    public function swiper()
    {
        return $this->belongsTo(User::class, 'swiper_id');
    }

    /**
     * Get the user who was swiped on
     */
    public function swiped()
    {
        return $this->belongsTo(User::class, 'swiped_id');
    }
}
