<?php

namespace App\Models;

use Database\Factories\RequirementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Requirement extends Model
{
    /** @use HasFactory<RequirementFactory> */
    use HasFactory;

    protected $fillable = [
        'goal_id',
        'slug',
        'title',
        'description',
        'notes',
        'guide_instructions',
        'requirement_type',
        'copies',
        'validity_months',
        'time_sensitive',
        'source_url',
        'application_url',
        'verification_status',
        'last_verified_at',
        'revision',
        'condition_rules',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'copies' => 'integer',
            'validity_months' => 'integer',
            'time_sensitive' => 'boolean',
            'last_verified_at' => 'date',
            'revision' => 'integer',
            'condition_rules' => 'array',
            'is_demo' => 'boolean',
        ];
    }

    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }

    public function sources(): BelongsToMany
    {
        return $this->belongsToMany(
            RequirementSource::class,
            'requirement_source_links',
            'requirement_id',
            'requirement_source_id'
        );
    }
}
