<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    //
    use HasFactory;

    protected $fillable = ['tour_id', 'user_id', 'tour_name', 'location_name', 'image_path', 'locked'];

    public function user(): BelongsTo // Changed from protected to public
    {
        return $this->belongsTo(User::class);
    }
    public function teams(): HasMany
    {
        return $this->hasMany(Team::class, 'tournois_id');
    }

    /*protected function game(): HasMany
    {
        return $this->hasMany(Jeu::class);
    }*/
}
