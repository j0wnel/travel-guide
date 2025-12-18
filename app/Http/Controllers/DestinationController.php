<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DestinationController extends Controller
{
    /**
     * Display a listing of the destinations.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $destinations = [
            [
                'id' => 1,
                'name' => 'Bali, Indonesia',
                'location' => 'Indonesia',
                'description' => 'Discover the enchanting island of Bali, known for its forested volcanic mountains, iconic rice paddies, beaches, and coral reefs.',
                'price' => 899,
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'highlights' => ['Beaches', 'Temples', 'Rice Terraces', 'Culture'],
                'rating' => 4.8,
                'reviews' => 1247,
                'duration' => '7-10 days',
                'best_time' => 'April to October',
                'images' => [
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1528164344705-47542687001d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                ]
            ],
            [
                'id' => 2,
                'name' => 'Santorini, Greece',
                'location' => 'Greece',
                'description' => 'Experience the stunning white-washed buildings, blue domes, and breathtaking sunsets of this iconic Greek island.',
                'price' => 1299,
                'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'highlights' => ['Sunsets', 'Beaches', 'White-washed Houses', 'Greek Cuisine'],
                'rating' => 4.9,
                'reviews' => 1893,
                'duration' => '5-7 days',
                'best_time' => 'May to October',
                'images' => [
                    'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1533929736458-ca588d08c8be?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1519457431-44ccd64a579b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                ]
            ],
            [
                'id' => 3,
                'name' => 'Kyoto, Japan',
                'location' => 'Japan',
                'description' => 'Immerse yourself in the rich culture and history of Japan in Kyoto, home to numerous Buddhist temples, Shinto shrines, and traditional wooden houses.',
                'price' => 1499,
                'image' => 'https://images.unsplash.com/photo-1492571350019-22de08371fd3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'highlights' => ['Temples', 'Cherry Blossoms', 'Traditional Culture', 'Gardens'],
                'rating' => 4.7,
                'reviews' => 2156,
                'duration' => '5-7 days',
                'best_time' => 'March to May, October to November',
                'images' => [
                    'https://images.unsplash.com/photo-1492571350019-22de08371fd3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1526481280693-3bfa7568e0f3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1492571350019-22de08371fd3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                ]
            ],
            [
                'id' => 4,
                'name' => 'Paris, France',
                'location' => 'France',
                'description' => 'Experience the romance and charm of the City of Light, with its iconic landmarks, world-class museums, and exquisite cuisine.',
                'price' => 1199,
                'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'highlights' => ['Eiffel Tower', 'Louvre Museum', 'French Cuisine', 'Shopping'],
                'rating' => 4.8,
                'reviews' => 3421,
                'duration' => '4-7 days',
                'best_time' => 'April to June, September to October',
                'images' => [
                    'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1431274177511-4f0e0a0f2b2b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                ]
            ],
            [
                'id' => 5,
                'name' => 'New York City, USA',
                'location' => 'United States',
                'description' => 'The city that never sleeps offers endless possibilities with its iconic skyline, world-class museums, Broadway shows, and diverse neighborhoods.',
                'price' => 1099,
                'image' => 'https://images.unsplash.com/photo-1485871981521-5b1fd3805eee?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'highlights' => ['Statue of Liberty', 'Times Square', 'Central Park', 'Broadway'],
                'rating' => 4.6,
                'reviews' => 2897,
                'duration' => '5-7 days',
                'best_time' => 'April to June, September to November',
                'images' => [
                    'https://images.unsplash.com/photo-1485871981521-5b1fd3805eee?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1499092346589-2f6d5655d8f8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1483653364400-7c2f0f4d9d7e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                ]
            ],
            [
                'id' => 6,
                'name' => 'Cape Town, South Africa',
                'location' => 'South Africa',
                'description' => 'Discover the stunning natural beauty of Cape Town, from Table Mountain to the Cape of Good Hope, with its diverse culture and wildlife.',
                'price' => 1399,
                'image' => 'https://images.unsplash.com/photo-1516024227323-7f9cfd3bfb7f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'highlights' => ['Table Mountain', 'Cape Point', 'Wine Country', 'Penguins'],
                'rating' => 4.7,
                'reviews' => 1543,
                'duration' => '7-10 days',
                'best_time' => 'March to May, September to November',
                'images' => [
                    'https://images.unsplash.com/photo-1516024227323-7f9cfd3bfb7f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1508885477390-9c50c4d5f1c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1510414842594-a07c1d4eb5cb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                ]
            ],
        ];

        return view('destinations.index', compact('destinations'));
    }

    /**
     * Display the specified destination.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $destinations = [
            1 => [
                'id' => 1,
                'name' => 'Bali, Indonesia',
                'location' => 'Indonesia',
                'description' => 'Discover the enchanting island of Bali, known for its forested volcanic mountains, iconic rice paddies, beaches, and coral reefs. Bali is a province of Indonesia and the westernmost of the Lesser Sunda Islands. East of Java and west of Lombok, the province includes the island of Bali and a few smaller neighboring islands, notably Nusa Penida, Nusa Lembongan, and Nusa Ceningan.',
                'long_description' => "Bali is a living postcard, an Indonesian paradise that feels like a fantasy. The island's diverse landscape of hills and mountains, rugged coastlines and sandy beaches, lush rice terraces and barren volcanic hillsides provide a picturesque backdrop to its colorful, deeply spiritual, and unique culture.",
                'price' => 899,
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'highlights' => ['Beaches', 'Temples', 'Rice Terraces', 'Culture', 'Waterfalls', 'Diving'],
                'rating' => 4.8,
                'reviews' => 1247,
                'duration' => '7-10 days',
                'best_time' => 'April to October',
                'images' => [
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1528164344705-47542687001d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1518977676601-b53f1c06752c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                ],
                'itinerary' => [
                    [
                        'day' => 'Day 1',
                        'title' => 'Arrival in Ubud',
                        'description' => 'Arrive in Bali and transfer to your hotel in Ubud. Spend the rest of the day at leisure, exploring the local markets and enjoying a traditional Balinese massage.'
                    ],
                    [
                        'day' => 'Day 2',
                        'title' => 'Ubud Highlights',
                        'description' => 'Visit the Sacred Monkey Forest, Ubud Palace, and Tegalalang Rice Terraces. Enjoy a traditional Balinese dance performance in the evening.'
                    ],
                    // Add more days as needed
                ],
                'included' => [
                    '7 nights accommodation in 4-star hotels',
                    'Daily breakfast',
                    'Airport transfers',
                    'Guided tours as per itinerary',
                    'Entrance fees to attractions',
                    'English-speaking guide'
                ],
                'not_included' => [
                    'International flights',
                    'Travel insurance',
                    'Meals not mentioned',
                    'Personal expenses',
                    'Tips for guides and drivers'
                ]
            ],
            // Add other destinations with their IDs as keys
        ];

        $destination = $destinations[$id] ?? null;

        if (!$destination) {
            abort(404);
        }

        return view('destinations.show', compact('destination'));
    }
}
