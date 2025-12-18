<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'location' => 'New York, USA',
                'comment' => 'The travel guide was incredibly helpful for my trip to Japan. The detailed itineraries and local tips made my journey seamless.',
                'rating' => 5,
                'avatar' => 'https://i.pravatar.cc/300?img=47',
            ],
            [
                'name' => 'Michael Chen',
                'location' => 'Toronto, Canada',
                'comment' => 'Best travel resource I\'ve ever used. The recommendations were spot on and helped me discover hidden gems.',
                'rating' => 5,
                'avatar' => 'https://i.pravatar.cc/300?img=15',
            ],
            [
                'name' => 'Emma Wilson',
                'location' => 'London, UK',
                'comment' => 'As a solo traveler, I found the safety tips and local insights invaluable. Will definitely use this for my next adventure!',
                'rating' => 4,
                'avatar' => 'https://i.pravatar.cc/300?img=32',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
