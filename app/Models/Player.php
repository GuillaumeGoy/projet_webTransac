<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo as RelationsBelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    //
    use HasFactory;

    protected $fillable = ['name', 'user_id', 'team_id'];

    public function user(): BelongsTo // Changed from protected to public
    {
        return $this->belongsTo(User::class);
    }
    public function teams(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'teams_id');
    }
}
