<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Destination>
 */
class DestinationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Destination::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city() . ', ' . fake()->country(),
            'location' => fake()->country(),
            'description' => fake()->paragraph(),
            'long_description' => fake()->paragraphs(3, true),
            'price' => fake()->randomFloat(2, 500, 3000),
            'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            'highlights' => [
                fake()->word(),
                fake()->word(),
                fake()->word(),
                fake()->word(),
            ],
            'rating' => fake()->randomFloat(1, 3.5, 5.0),
            'reviews' => fake()->numberBetween(100, 5000),
            'duration' => fake()->randomElement(['3-5 days', '5-7 days', '7-10 days', '10-14 days']),
            'best_time' => fake()->randomElement([
                'April to June',
                'March to May',
                'September to November',
                'May to October',
                'Year-round',
            ]),
            'images' => [
                'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'https://images.unsplash.com/photo-1506744038136-46273834b3fb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'https://images.unsplash.com/photo-1506929562872-bb421503ef21?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
            'itinerary' => [
                [
                    'day' => 'Day 1',
                    'title' => 'Arrival',
                    'description' => fake()->sentence(),
                ],
                [
                    'day' => 'Day 2',
                    'title' => 'City Tour',
                    'description' => fake()->sentence(),
                ],
            ],
            'included' => [
                'Accommodation',
                'Daily breakfast',
                'Airport transfers',
                'Guided tours',
                'Entrance fees',
            ],
            'not_included' => [
                'International flights',
                'Travel insurance',
                'Personal expenses',
                'Tips',
            ],
        ];
    }
}
