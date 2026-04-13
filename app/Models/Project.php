<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['member_id', 'slug', 'title', 'short_description', 'full_description', 'tech_stack'])]
class Project extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
