<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Concerns\HasSlug;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'location', 'date', 'capacity', 'status'];

    protected $casts = ['date' => 'datetime'];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function remainingCapacity(): int
    {
        return $this->capacity - $this->registrations()->where('status', 'confirmed')->sum('reserved_spots');
    }

    use HasSlug;

    protected function slugSource(): string
    {
        return 'title';
    }
}
