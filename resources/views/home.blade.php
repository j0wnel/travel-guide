@extends('layouts.app')

@section('title', 'Home - Travel Guide')

@section('content')
    <!-- Hero Section -->
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-linear-to-br from-gray-900 via-gray-800 to-gray-900">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=2835&q=80" 
                 alt="Travel destinations" 
                 class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-linear-to-b from-transparent via-gray-900/50 to-gray-900"></div>
        </div>
        
        <!-- Animated Background Shapes -->
        <div class="absolute inset-0 overflow-hidden z-0">
            <div class="absolute top-20 -left-20 w-72 h-72 bg-primary rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
            <div class="absolute bottom-20 -right-20 w-72 h-72 bg-secondary rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white mb-6 animate-fade-in-up">
                Discover Amazing 
                <span class="block gradient-text">Travel Destinations</span>
            </h1>
            <p class="text-xl sm:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto animate-fade-in-up animation-delay-200">
                Explore the world's most beautiful places. Find your next adventure with our comprehensive travel guides and insider tips.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up animation-delay-400">
                <a href="{{ route('destinations.index') }}" class="btn btn-primary text-lg px-8 py-4">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Explore Destinations
                </a>
                <a href="{{ route('about') }}" class="btn btn-outline text-lg px-8 py-4 bg-white/10 backdrop-blur-sm border-white text-white hover:bg-white hover:text-gray-900">
                    Learn More
                </a>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-primary mb-2">100+</div>
                    <div class="text-gray-600 font-medium">Destinations</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-primary mb-2">50K+</div>
                    <div class="text-gray-600 font-medium">Happy Travelers</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-primary mb-2">4.9</div>
                    <div class="text-gray-600 font-medium">Average Rating</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-primary mb-2">24/7</div>
                    <div class="text-gray-600 font-medium">Support</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Destinations -->
    <div class="py-20 bg-linear-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-primary/10 text-primary rounded-full text-sm font-semibold mb-4">
                    Featured Collection
                </span>
                <h2 class="text-4xl font-extrabold text-gray-900 sm:text-5xl mb-4">
                    Popular Destinations
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Discover our most loved travel destinations around the world
                </p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($featuredDestinations as $index => $destination)
                <div class="group card animate-fade-in-up" style="animation-delay: {{ $index * 0.1 }}s">
                    <div class="relative overflow-hidden aspect-4/3">
                        <img src="{{ $destination->image }}" 
                             alt="{{ $destination->name }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/40 to-transparent"></div>
                        
                        <!-- Rating Badge -->
                        <div class="absolute top-4 right-4 glass px-3 py-1.5 rounded-full">
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span class="text-white font-bold text-sm">{{ $destination->rating }}</span>
                            </div>
                        </div>
                        
                        <!-- Content Overlay -->
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-2xl font-bold text-white mb-2">{{ $destination->name }}</h3>
                            <p class="text-gray-200 text-sm flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ $destination->location }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ $destination->description }}</p>
                        
                        <!-- Highlights -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach(array_slice($destination->highlights, 0, 3) as $highlight)
                                <span class="badge badge-primary text-xs">{{ $highlight }}</span>
                            @endforeach
                        </div>
                        
                        <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                            <div>
                                <span class="text-sm text-gray-500">Starting from</span>
                                <div class="text-2xl font-bold text-primary">₱{{ number_format($destination->price, 0) }}</div>
                            </div>
                            <a href="{{ route('destinations.show', $destination) }}" class="inline-flex items-center text-primary font-semibold hover:text-primary-dark transition-colors duration-200 group">
                                View Details
                                <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('destinations.index') }}" class="btn btn-primary text-lg">
                    View All Destinations
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="relative py-20 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-accent"></div>
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.05&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        
        <div class="relative max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-extrabold text-white sm:text-5xl mb-6">
                Ready to Start Your Next Adventure?
            </h2>
            <p class="text-xl text-white/90 mb-8">
                Join thousands of travelers who have discovered amazing destinations with us.
            </p>
            <a href="{{ route('destinations.index') }}" class="btn bg-white text-primary hover:bg-gray-100 hover:scale-105 text-lg shadow-2xl">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
                Start Exploring Now
            </a>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-secondary/10 text-secondary rounded-full text-sm font-semibold mb-4">
                    Testimonials
                </span>
                <h2 class="text-4xl font-extrabold text-gray-900 sm:text-5xl mb-4">
                    What Travelers Say
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Hear from our community of happy travelers
                </p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                @foreach($testimonials as $index => $testimonial)
                <div class="card p-8 animate-fade-in-up" style="animation-delay: {{ $index * 0.15 }}s">
                    <!-- Stars -->
                    <div class="flex items-center space-x-1 mb-4">
                        @for ($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    
                    <!-- Quote -->
                    <blockquote class="text-gray-700 mb-6 text-lg">
                        "{{ $testimonial->comment }}"
                    </blockquote>
                    
                    <!-- Author -->
                    <div class="flex items-center">
                        <img src="{{ $testimonial->avatar }}" 
                             alt="{{ $testimonial->name }}" 
                             class="w-12 h-12 rounded-full mr-4 ring-2 ring-primary/20">
                        <div>
                            <div class="font-semibold text-gray-900">{{ $testimonial->name }}</div>
                            <div class="text-sm text-gray-500">{{ $testimonial->location }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
