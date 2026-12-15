<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'location', 'starts_at', 'capacity', 'published'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'published' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Pouze publikované akce, které teprve začnou. */
    public function scopePublicUpcoming(Builder $query): void
    {
        $query->where('published', true)->where('starts_at', '>', now());
    }

    /** Filtr podle měsíce (YYYY-MM) a přesného místa konání. */
    public function scopeFilter(Builder $query, ?string $month, ?string $location): void
    {
        if ($month && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $start = Carbon::parse($month . '-01')->startOfMonth();
            $query->whereBetween('starts_at', [$start, $start->copy()->endOfMonth()]);
        }

        if ($location) {
            $query->where('location', $location);
        }
    }

    public function isPublicUpcoming(): bool
    {
        return $this->published && $this->starts_at->isFuture();
    }

    public function registrationsTaken(): int
    {
        // withCount('registrations') ušetří dotaz v seznamech
        return (int) ($this->registrations_count ?? $this->registrations()->count());
    }

    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->registrationsTaken());
    }

    public function isFull(): bool
    {
        return $this->remainingCapacity() === 0;
    }

    public function isRegistrationOpen(): bool
    {
        return $this->isPublicUpcoming() && ! $this->isFull();
    }
}
