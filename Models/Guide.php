<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Guide extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'experience_years',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'experience_years' => 'integer',
    ];

    public function huntingBookings(): HasMany
    {
        return $this->hasMany(HuntingBooking::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeWithMinExperience(Builder $query, int $years): Builder
    {
        return $query->where('experience_years', '>=', $years);
    }

    public function scopeWithMaxExperience(Builder $query, int $years): Builder
    {
        return $query->where('experience_years', '<=', $years);
    }

    public function scopeWithExperienceBetween(Builder $query, int $minYears, int $maxYears): Builder
    {
        return $query->whereBetween('experience_years', [$minYears, $maxYears]);
    }
}