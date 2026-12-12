<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = [
        'title',
        'author',
        'synopsis',
        'introduction',
        'full_story',
        'source_url',
        'gutenberg_id',
        'is_public_domain',
        'featured',
        'year',
        'cover',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class)->orderBy('number');
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRatingAttribute(): float
    {
        if (! array_key_exists('ratings_avg_rating', $this->attributes)) {
            return round((float) $this->ratings()->avg('rating') * 2) / 2;
        }

        $average = (float) $this->attributes['ratings_avg_rating'];

        return $average > 0 ? round($average * 2) / 2 : 0.0;
    }

    public function getRatingsCountAttribute(): int
    {
        if (array_key_exists('ratings_count', $this->attributes)) {
            return (int) $this->attributes['ratings_count'];
        }

        return $this->ratings()->count();
    }

    protected function casts(): array
    {
        return [
            'is_public_domain' => 'boolean',
            'featured' => 'boolean',
        ];
    }
}
