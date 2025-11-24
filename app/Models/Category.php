<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Computer;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
    protected $fillable = ['name', 'description', 'discount_percentage', 'is_active'];

    public function computers(): HasMany
    {
        return $this->hasMany(Computer::class, 'category_id', 'id');
    }
}
