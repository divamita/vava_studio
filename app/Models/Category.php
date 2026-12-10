<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'parent_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Kategori memiliki banyak paket
    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }

    // Mengambil kategori induk
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Mengambil subkategori
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
