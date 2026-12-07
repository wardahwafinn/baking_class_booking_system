<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BakingClass extends Model
{
    // Single source of truth for categories (used in forms + validation)
    public const CATEGORIES = ['Cake', 'Cookies', 'Bread', 'Pastry', 'Decoration'];

    protected $fillable = ['name', 'category', 'description', 'price', 'image', 'is_new'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_new' => 'boolean',
        ];
    }

    // One class can be scheduled on many dates
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
    // Uploaded photo, or a placeholder showing the class name
    public function imageUrl(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        return 'https://placehold.co/600x400?text=' . urlencode((string) $this->name);
    }
}