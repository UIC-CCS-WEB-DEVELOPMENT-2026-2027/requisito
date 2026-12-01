<?php

namespace App\Models;

use Database\Factories\GoalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Goal extends Model
{
    /** @use HasFactory<GoalFactory> */
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'description',
        'category',
        'audience',
        'agency',
        'verification_status',
        'is_demo',
        'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
            'is_sample' => 'boolean',
        ];
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(Requirement::class);
    }
}
