<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class RequirementSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_key',
        'agency',
        'title',
        'url',
        'evidence_type',
        'statement_date',
        'effective_date',
        'last_checked_at',
        'verification_status',
        'limitations',
    ];

    protected function casts(): array
    {
        return [
            'statement_date' => 'date',
            'effective_date' => 'date',
            'last_checked_at' => 'date',
        ];
    }

    public function requirements(): BelongsToMany
    {
        return $this->belongsToMany(
            Requirement::class,
            'requirement_source_links',
            'requirement_source_id',
            'requirement_id'
        );
    }
}
