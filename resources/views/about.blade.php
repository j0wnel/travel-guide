@extends('layouts.app')

@section('title', 'About Us - Travel Guide')

@section('content')
    <!-- Hero Section -->
    <div class="relative min-h-[60vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=2821&q=80" 
                 alt="About Us" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-linear-to-br from-primary/90 via-secondary/85 to-accent/80"></div>
        </div>

        <div class="absolute inset-0 z-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-accent/20 rounded-full blur-3xl animate-float-delay"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 animate-fade-in">
                About TravelGuide PH
            </h1>
            <p class="text-xl md:text-2xl text-white/90 animate-fade-in animation-delay-200">
                Your trusted companion in discovering the Philippines' most beautiful destinations
            </p>
        </div>
    </div>

    <!-- Our Story -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="badge badge-primary text-sm font-semibold mb-4">Our Story</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Showcasing Philippine Paradise
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Founded by passionate Filipino travelers, TravelGuide PH is dedicated to showcasing the incredible beauty and diversity of the Philippines. From pristine beaches to historic cities, mountain terraces to vibrant urban centers, we help you discover the best of our 7,641 islands. 
                    Our mission is to promote sustainable tourism while providing comprehensive travel information for both local and international travelers.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 rounded-2xl bg-linear-to-br from-primary to-secondary flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        To be the leading travel platform showcasing the Philippines as a world-class destination, inspiring both Filipinos and international travelers to explore our beautiful islands.
                    </p>
                </div>

                <div class="p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 rounded-2xl bg-linear-to-br from-secondary to-accent flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        To promote sustainable tourism in the Philippines by providing authentic, comprehensive travel guides that celebrate our natural wonders, rich culture, and warm Filipino hospitality.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="badge badge-primary text-sm font-semibold mb-4">Our Team</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Meet the Experts
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Passionate Filipino travelers dedicated to showcasing the beauty of our islands
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($team as $member)
                <div class="p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 text-center">
                    <div class="relative inline-block mb-6">
                        <img class="w-32 h-32 rounded-full object-cover mx-auto ring-4 ring-white shadow-xl" 
                             src="{{ $member->image }}" 
                             alt="{{ $member->name }}">
                        <div class="absolute inset-0 rounded-full bg-linear-to-br from-primary/20 to-secondary/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $member->name }}</h3>
                    <p class="text-primary font-semibold mb-4">{{ $member->role }}</p>
                    <p class="text-gray-600 leading-relaxed">{{ $member->bio }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="relative py-20 overflow-hidden">
        <div class="absolute inset-0 bg-linear-to-br from-primary via-secondary to-accent"></div>
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        </div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to start your journey?
            </h2>
            <p class="text-xl text-white/90 mb-8">
                Start exploring amazing destinations today
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('destinations.index') }}" class="btn btn-primary bg-white text-primary hover:bg-gray-100">
                    Explore Destinations
                </a>
                <a href="{{ route('contact') }}" class="btn bg-white/10 backdrop-blur-sm text-white border-2 border-white hover:bg-white/20">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
@endsection
