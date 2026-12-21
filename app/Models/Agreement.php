<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'content', 'is_active'])]
class Agreement extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Agreement $agreement) {
            $agreement->slug ??= Str::slug($agreement->title);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
