<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'code',
        'category_id',
        'name',
        'description',
        'price',
        'is_active',
    ];

    protected $appends = [
        'availability_status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    public function getAvailabilityStatusAttribute(): string
    {
        if (!$this->is_active) {
            return 'Nonaktif';
        }

        $this->loadMissing('recipes.ingredient');

        if ($this->recipes->isEmpty()) {
            return 'Belum ada resep';
        }

        foreach ($this->recipes as $recipe) {
            $ingredient = $recipe->ingredient;

            if (
                !$ingredient ||
                (float) $ingredient->current_stock
                    < (float) $recipe->quantity
            ) {
                return 'Habis';
            }
        }

        return 'Tersedia';
    }
}
