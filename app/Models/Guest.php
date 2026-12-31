<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Concerns\HasSlug;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone'];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    use HasSlug;

    protected function slugSource(): string
    {
        return 'name';
    }
}
