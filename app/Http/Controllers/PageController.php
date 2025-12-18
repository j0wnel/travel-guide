<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        $featuredDestinations = [
            [
                'id' => 1,
                'name' => 'Bali, Indonesia',
                'location' => 'Indonesia',
                'description' => 'Discover the enchanting island of Bali, known for its forested volcanic mountains, iconic rice paddies, beaches, and coral reefs.',
                'price' => 899,
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
            [
                'id' => 2,
                'name' => 'Santorini, Greece',
                'location' => 'Greece',
                'description' => 'Experience the stunning white-washed buildings, blue domes, and breathtaking sunsets of this iconic Greek island.',
                'price' => 1299,
                'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
            [
                'id' => 3,
                'name' => 'Kyoto, Japan',
                'location' => 'Japan',
                'description' => 'Immerse yourself in the rich culture and history of Japan in Kyoto, home to numerous Buddhist temples, Shinto shrines, and traditional wooden houses.',
                'price' => 1499,
                'image' => 'https://images.unsplash.com/photo-1492571350019-22de08371fd3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
        ];

        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'location' => 'New York, USA',
                'comment' => 'The travel guide was incredibly helpful for my trip to Japan. The detailed itineraries and local tips made my journey seamless.',
                'rating' => 5,
                'avatar' => 'https://randomuser.me/api/portraits/women/44.jpg',
            ],
            [
                'name' => 'Michael Chen',
                'location' => 'Toronto, Canada',
                'comment' => 'Best travel resource I\'ve ever used. The recommendations were spot on and helped me discover hidden gems.',
                'rating' => 5,
                'avatar' => 'https://randomuser.me/api/portraits/men/32.jpg',
            ],
            [
                'name' => 'Emma Wilson',
                'location' => 'London, UK',
                'comment' => 'As a solo traveler, I found the safety tips and local insights invaluable. Will definitely use this for my next adventure!',
                'rating' => 4,
                'avatar' => 'https://randomuser.me/api/portraits/women/68.jpg',
            ],
        ];

        return view('home', compact('featuredDestinations', 'testimonials'));
    }

    /**
     * Display the about page.
     *
     * @return \Illuminate\View\View
     */
    public function about()
    {
        $team = [
            [
                'name' => 'Alex Johnson',
                'role' => 'Founder & CEO',
                'bio' => 'Travel enthusiast with over 15 years of experience exploring the globe.',
                'image' => 'https://randomuser.me/api/portraits/men/41.jpg',
            ],
            [
                'name' => 'Maria Garcia',
                'role' => 'Head of Content',
                'bio' => 'Travel writer and photographer with a passion for cultural experiences.',
                'image' => 'https://randomuser.me/api/portraits/women/63.jpg',
            ],
            [
                'name' => 'James Wilson',
                'role' => 'Travel Expert',
                'bio' => 'Adventure seeker and outdoor activities specialist.',
                'image' => 'https://randomuser.me/api/portraits/men/22.jpg',
            ],
        ];

        return view('about', compact('team'));
    }

    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Here you would typically send an email or save the contact form data
        // For now, we'll just redirect back with a success message
        return redirect()->back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
