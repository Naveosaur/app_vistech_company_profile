<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class TeamMember extends Model
{
    protected $fillable = ['name', 'role', 'photo_url', 'linkedin_url', 'order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }

    public function getPhotoAttribute(): string
    {
        if ($this->photo_url && str_starts_with($this->photo_url, 'http')) {
            return $this->photo_url;
        }
        return $this->photo_url ? asset('storage/' . $this->photo_url) : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=2E2D8F&color=fff&size=200';
    }
}
