<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo as RelationsBelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournoi extends Model
{
    //
    use HasFactory;

    protected $fillable = ['tour_id', 'user_id', 'tour_name', 'location_name', 'json_location', 'locked'];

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
