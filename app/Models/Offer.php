<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Offer extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'badge',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public function scopeScheduledActive(Builder $query): Builder
    {
        $today = CarbonImmutable::now(config('app.timezone'))->toDateString();

        return $query->where('is_active', true)
            ->where(function (Builder $q) use ($today): void {
                $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today);
            })
            ->where(function (Builder $q) use ($today): void {
                $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today);
            });
    }

    public function getScheduleStatusAttribute(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        $today = CarbonImmutable::now(config('app.timezone'))->toDateString();
        if ($this->starts_at && $this->starts_at->toDateString() > $today) {
            return 'upcoming';
        }
        if ($this->ends_at && $this->ends_at->toDateString() < $today) {
            return 'expired';
        }

        return 'active';
    }

    public function getScheduleStatusLabelAttribute(): string
    {
        return ucfirst($this->schedule_status);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image
            : asset('storage/' . ltrim($this->image, '/'));
    }
}
