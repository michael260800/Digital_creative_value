<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'icon', 'short_description',
        'full_description', 'image', 'sort_order',
        'is_active', 'is_featured',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function packages()
    {
        return $this->hasMany(Package::class)->orderBy('sort_order');
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
