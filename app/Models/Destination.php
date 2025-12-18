<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    /** @use HasFactory<\Database\Factories\DestinationFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'location',
        'description',
        'long_description',
        'price',
        'image',
        'highlights',
        'rating',
        'reviews',
        'duration',
        'best_time',
        'images',
        'itinerary',
        'included',
        'not_included',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'images' => 'array',
            'itinerary' => 'array',
            'included' => 'array',
            'not_included' => 'array',
            'rating' => 'decimal:1',
            'price' => 'decimal:2',
        ];
    }
}
