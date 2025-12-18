<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the home page.
     */
    public function home(): View
    {
        // Get top 3 featured destinations by rating
        $featuredDestinations = Destination::orderBy('rating', 'desc')
            ->take(3)
            ->get();

        // Get all testimonials
        $testimonials = Testimonial::all();

        return view('home', compact('featuredDestinations', 'testimonials'));
    }

    /**
     * Display the about page.
     */
    public function about(): View
    {
        // Get team members ordered by their display order
        $team = TeamMember::orderBy('order')->get();

        return view('about', compact('team'));
    }

    /**
     * Display the contact page.
     */
    public function contact(): View
    {
        return view('contact');
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request): RedirectResponse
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
