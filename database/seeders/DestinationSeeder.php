<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Palawan, Philippines',
                'location' => 'Palawan',
                'description' => 'Discover pristine beaches, crystal-clear waters, and stunning limestone cliffs in this paradise island, home to underground rivers and world-class diving spots.',
                'long_description' => "Palawan is a slice of heaven on earth, known for its breathtaking natural beauty, pristine beaches, and crystal-clear waters. From the stunning limestone karsts of El Nido to the underground river in Puerto Princesa, Palawan offers unforgettable experiences for nature lovers and adventure seekers alike.",
                'price' => 8999.00,
                'image' => 'https://picsum.photos/seed/palawan-beach/1350/900',
                'highlights' => ['Island Hopping', 'Underground River', 'El Nido', 'Coron', 'Diving', 'White Beaches'],
                'rating' => 4.9,
                'reviews' => 2847,
                'duration' => '5-7 days',
                'best_time' => 'November to May',
                'images' => [
                    'https://picsum.photos/seed/palawan-beach/1350/900',
                    'https://picsum.photos/seed/palawan-elnido/1350/900',
                    'https://picsum.photos/seed/palawan-coron/1350/900',
                    'https://picsum.photos/seed/palawan-lagoon/1350/900',
                ],
                'itinerary' => [
                    [
                        'day' => 'Day 1',
                        'title' => 'Arrival in Puerto Princesa',
                        'description' => 'Arrive in Puerto Princesa and check into your hotel. Evening city tour and visit to the Immaculate Conception Cathedral.',
                    ],
                    [
                        'day' => 'Day 2',
                        'title' => 'Underground River Tour',
                        'description' => 'Visit the world-famous Puerto Princesa Underground River, a UNESCO World Heritage Site. Explore the stunning limestone caves.',
                    ],
                    [
                        'day' => 'Day 3',
                        'title' => 'El Nido Island Hopping',
                        'description' => 'Travel to El Nido and enjoy island hopping tours to the Big and Small Lagoons, Secret Beach, and stunning limestone formations.',
                    ],
                ],
                'included' => [
                    '5 nights accommodation in beach resorts',
                    'Daily breakfast',
                    'Airport and land transfers',
                    'Island hopping tours',
                    'Underground River tour with permit',
                    'English-speaking tour guide',
                ],
                'not_included' => [
                    'Airfare',
                    'Travel insurance',
                    'Meals not mentioned',
                    'Personal expenses',
                    'Environmental fees',
                ],
            ],
            [
                'name' => 'Boracay, Philippines',
                'location' => 'Aklan',
                'description' => 'Experience the world-famous white sand beaches, vibrant nightlife, and exciting water sports in this tropical paradise.',
                'long_description' => "Boracay is a small island in the central Philippines renowned for its powdery white sand beaches and crystal-clear turquoise waters. White Beach, the main beach, is backed by palm trees, bars and restaurants. On the east coast, Bulabog Beach is known for strong winds ideal for water sports like kitesurfing.",
                'price' => 6999.00,
                'image' => 'https://picsum.photos/seed/boracay-white/1350/900',
                'highlights' => ['White Beach', 'Water Sports', 'Island Hopping', 'Nightlife', 'Diving', 'Parasailing'],
                'rating' => 4.8,
                'reviews' => 3421,
                'duration' => '4-5 days',
                'best_time' => 'November to April',
                'images' => [
                    'https://picsum.photos/seed/boracay-white/1350/900',
                    'https://picsum.photos/seed/boracay-sunset/1350/900',
                    'https://picsum.photos/seed/boracay-island/1350/900',
                ],
                'itinerary' => [
                    [
                        'day' => 'Day 1',
                        'title' => 'Arrival & White Beach',
                        'description' => 'Arrive in Caticlan and transfer to Boracay. Check into your beachfront resort and enjoy the famous White Beach sunset.',
                    ],
                    [
                        'day' => 'Day 2',
                        'title' => 'Island Activities',
                        'description' => 'Try water sports like parasailing, helmet diving, or stand-up paddleboarding. Visit Puka Shell Beach and Diniwid Beach.',
                    ],
                ],
                'included' => [
                    '4 nights beachfront accommodation',
                    'Daily breakfast',
                    'Ferry and tricycle transfers',
                    'Island hopping tour',
                    'Sunset sailing',
                ],
                'not_included' => [
                    'Airfare',
                    'Environmental and terminal fees',
                    'Lunches and dinners',
                    'Water sports activities',
                    'Travel insurance',
                ],
            ],
            [
                'name' => 'Banaue Rice Terraces, Philippines',
                'location' => 'Ifugao',
                'description' => 'Marvel at the 2,000-year-old rice terraces carved into the mountains, a UNESCO World Heritage Site and testament to Filipino ingenuity.',
                'long_description' => "The Banaue Rice Terraces are 2,000-year-old terraces carved into the mountains of Ifugao by the ancestors of the indigenous people. Often called the 'Eighth Wonder of the World,' these magnificent terraces are a testament to the ingenuity and engineering skills of the Ifugao people.",
                'price' => 5999.00,
                'image' => 'https://picsum.photos/seed/banaue-terraces/1350/900',
                'highlights' => ['Rice Terraces', 'Ifugao Culture', 'Trekking', 'Villages', 'Waterfalls', 'Photography'],
                'rating' => 4.7,
                'reviews' => 1543,
                'duration' => '3-4 days',
                'best_time' => 'December to February',
                'images' => [
                    'https://picsum.photos/seed/banaue-terraces/1350/900',
                    'https://picsum.photos/seed/banaue-ifugao/1350/900',
                    'https://picsum.photos/seed/banaue-mountains/1350/900',
                ],
                'itinerary' => [
                    [
                        'day' => 'Day 1',
                        'title' => 'Journey to Banaue',
                        'description' => 'Overnight bus or drive from Manila to Banaue. Arrive and check into your hotel with views of the rice terraces.',
                    ],
                    [
                        'day' => 'Day 2',
                        'title' => 'Rice Terraces Tour',
                        'description' => 'Visit the Banaue Rice Terraces viewpoint, Batad Rice Terraces, and Tappiya Falls. Trek through the terraces and Ifugao villages.',
                    ],
                ],
                'included' => [
                    '3 nights accommodation',
                    'Daily breakfast',
                    'Land transfers',
                    'Local guides',
                    'Entrance fees',
                ],
                'not_included' => [
                    'Manila to Banaue transportation',
                    'Lunches and dinners',
                    'Travel insurance',
                    'Tips and personal expenses',
                ],
            ],
            [
                'name' => 'Siargao, Philippines',
                'location' => 'Surigao del Norte',
                'description' => 'Surf the famous Cloud 9 waves, explore island lagoons, and experience the laid-back island vibe of the Philippines\' surfing capital.',
                'long_description' => "Siargao is a tear-drop shaped island in the Philippine Sea known as the 'Surfing Capital of the Philippines.' Beyond its world-class surf breaks, particularly Cloud 9, the island offers pristine beaches, enchanting lagoons, cave pools, and a relaxed island atmosphere that attracts adventurers and beach lovers alike.",
                'price' => 7499.00,
                'image' => 'https://picsum.photos/seed/siargao-cloud9/1350/900',
                'highlights' => ['Cloud 9 Surfing', 'Island Hopping', 'Magpupungko Pools', 'Sugba Lagoon', 'Palm Trees', 'Beaches'],
                'rating' => 4.8,
                'reviews' => 2156,
                'duration' => '5-7 days',
                'best_time' => 'September to November',
                'images' => [
                    'https://picsum.photos/seed/siargao-cloud9/1350/900',
                    'https://picsum.photos/seed/siargao-lagoon/1350/900',
                    'https://picsum.photos/seed/siargao-palms/1350/900',
                ],
                'itinerary' => [
                    [
                        'day' => 'Day 1',
                        'title' => 'Arrival & Cloud 9',
                        'description' => 'Arrive in Siargao and transfer to your accommodation. Visit the iconic Cloud 9 boardwalk and watch surfers ride the famous waves.',
                    ],
                    [
                        'day' => 'Day 2',
                        'title' => 'Island Hopping Tour',
                        'description' => 'Explore Naked Island, Daku Island, and Guyam Island. Enjoy swimming, snorkeling, and a beachside picnic lunch.',
                    ],
                ],
                'included' => [
                    '5 nights accommodation',
                    'Daily breakfast',
                    'Airport transfers',
                    'Island hopping tour',
                    'Surfboard rental',
                ],
                'not_included' => [
                    'Airfare',
                    'Surf lessons',
                    'Meals not mentioned',
                    'Travel insurance',
                    'Personal expenses',
                ],
            ],
            [
                'name' => 'Vigan, Philippines',
                'location' => 'Ilocos Sur',
                'description' => 'Step back in time in this UNESCO Heritage City, featuring Spanish colonial architecture, cobblestone streets, and rich cultural heritage.',
                'long_description' => "Vigan is a UNESCO World Heritage Site and one of the few Hispanic towns left in the Philippines. Its well-preserved Spanish colonial architecture, ancestral houses, cobblestone streets, and kalesa (horse-drawn carriages) transport visitors back to the Spanish era, making it a living museum of Philippine history and culture.",
                'price' => 4999.00,
                'image' => 'https://picsum.photos/seed/vigan-crisologo/1350/900',
                'highlights' => ['Calle Crisologo', 'Ancestral Houses', 'Kalesa Ride', 'Vigan Empanada', 'Pottery', 'Colonial Architecture'],
                'rating' => 4.6,
                'reviews' => 1247,
                'duration' => '2-3 days',
                'best_time' => 'November to February',
                'images' => [
                    'https://picsum.photos/seed/vigan-crisologo/1350/900',
                    'https://picsum.photos/seed/vigan-heritage/1350/900',
                    'https://picsum.photos/seed/vigan-colonial/1350/900',
                ],
                'itinerary' => [
                    [
                        'day' => 'Day 1',
                        'title' => 'Vigan Heritage Tour',
                        'description' => 'Walk along Calle Crisologo, visit ancestral houses, St. Paul Cathedral, and the Syquia Mansion. Try authentic Vigan empanada.',
                    ],
                    [
                        'day' => 'Day 2',
                        'title' => 'Pottery & Surroundings',
                        'description' => 'Visit Pagburnayan pottery, Bantay Bell Tower, and enjoy a kalesa ride around the heritage city.',
                    ],
                ],
                'included' => [
                    '2 nights heritage hotel accommodation',
                    'Daily breakfast',
                    'City tour with guide',
                    'Kalesa ride',
                    'Museum entrance fees',
                ],
                'not_included' => [
                    'Transportation to/from Vigan',
                    'Lunches and dinners',
                    'Shopping and souvenirs',
                    'Travel insurance',
                ],
            ],
            [
                'name' => 'Cebu, Philippines',
                'location' => 'Cebu',
                'description' => 'Explore the Queen City of the South with its historical landmarks, pristine beaches, diving spots, and vibrant city life.',
                'long_description' => "Cebu is a province in the Philippines known for its beaches and coral reefs. The capital, Cebu City, is the oldest city in the country and a bustling metropolis. Beyond the city, Cebu offers stunning beaches in Mactan, Malapascua, and Moalboal, world-class diving with whale sharks in Oslob, and historical sites that tell the story of Philippine Christianity.",
                'price' => 6499.00,
                'image' => 'https://picsum.photos/seed/cebu-beach/1350/900',
                'highlights' => ['Whale Sharks', 'Kawasan Falls', 'Magellan\'s Cross', 'Island Hopping', 'Diving', 'Heritage Sites'],
                'rating' => 4.7,
                'reviews' => 2897,
                'duration' => '4-6 days',
                'best_time' => 'December to May',
                'images' => [
                    'https://picsum.photos/seed/cebu-beach/1350/900',
                    'https://picsum.photos/seed/cebu-oslob/1350/900',
                    'https://picsum.photos/seed/cebu-kawasan/1350/900',
                ],
                'itinerary' => [
                    [
                        'day' => 'Day 1',
                        'title' => 'Cebu City Heritage Tour',
                        'description' => 'Visit Magellan\'s Cross, Basilica del Santo Niño, Fort San Pedro, and the Temple of Leah. Explore Carbon Market.',
                    ],
                    [
                        'day' => 'Day 2',
                        'title' => 'Oslob Whale Shark Watching',
                        'description' => 'Swim with gentle whale sharks in Oslob, then visit Tumalog Falls and Sumilon Island sandbar.',
                    ],
                ],
                'included' => [
                    '4 nights accommodation',
                    'Daily breakfast',
                    'Airport transfers',
                    'Whale shark watching',
                    'Island hopping tour',
                    'City tour guide',
                ],
                'not_included' => [
                    'Airfare',
                    'Lunches and dinners',
                    'Travel insurance',
                    'Additional activities',
                    'Personal expenses',
                ],
            ],
        ];

        foreach ($destinations as $destination) {
            Destination::create($destination);
        }
    }
}
