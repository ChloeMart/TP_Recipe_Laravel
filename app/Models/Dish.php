<?php

namespace App\Models;

use App\Traits\Encryptable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dish extends Model
{
    /** @use HasFactory<\Database\Factories\DishFactory> */
    use HasFactory, SoftDeletes, Encryptable;

    protected $fillable = [
        'title',
        'recipe',
        'likes',
        'image',
        'liked',
    ];

    protected $encryptable = [
        'recipe',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
