@extends('layouts.app')

@section('title', 'Home - Travel Guide')

@section('content')
    <!-- Hero Section -->
    <x-hero 
        title="Discover Amazing Travel Destinations"
        subtitle="Explore the world's most beautiful places. Find your next adventure with our comprehensive travel guides and insider tips."
        background-image="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=2835&q=80"
        height="h-screen"
        overlay="bg-gradient-to-r from-black via-black/70 to-transparent"
        align="left"
    >
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('destinations.index') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-lg text-white bg-primary hover:bg-secondary transform hover:scale-105 transition-all duration-200 shadow-xl hover:shadow-2xl">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Explore Destinations
            </a>
            <a href="{{ route('about') }}" class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-base font-medium rounded-lg text-white hover:bg-white hover:text-primary transform hover:scale-105 transition-all duration-200 shadow-xl">
                Learn More
            </a>
        </div>
    </x-hero>

    <!-- Featured Destinations -->
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Popular Destinations
                </h2>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Discover our most popular travel destinations
                </p>
            </div>

            <div class="mt-10">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($featuredDestinations as $destination)
                    <div class="pt-6">
                        <div class="flow-root bg-gray-50 rounded-lg px-6 pb-8">
                            <div class="-mt-6">
                                <div class="relative">
                                    <a href="{{ route('destinations.show', $destination['id']) }}">
                                        <img class="relative w-full h-48 object-cover rounded-lg shadow-lg" src="{{ $destination['image'] }}" alt="{{ $destination['name'] }}">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-50 rounded-lg"></div>
                                        <div class="absolute bottom-0 left-0 p-4">
                                            <h3 class="text-xl font-semibold text-white">{{ $destination['name'] }}</h3>
                                            <p class="text-gray-200">{{ $destination['location'] }}</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="mt-4">
                                    <p class="text-gray-600 line-clamp-3">{{ $destination['description'] }}</p>
                                    <div class="mt-4 flex justify-between items-center">
                                        <span class="text-primary font-medium">From ${{ $destination['price'] }}</span>
                                        <a href="{{ route('destinations.show', $destination['id']) }}" class="text-sm font-medium text-primary hover:text-secondary">
                                            View details <span aria-hidden="true">→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-primary">
        <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="block">Ready to start your next adventure?</span>
            </h2>
            <p class="mt-4 text-lg leading-6 text-indigo-200">
                Join thousands of travelers who have discovered amazing destinations with us.
            </p>
            <a href="{{ route('destinations.index') }}" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary bg-white hover:bg-indigo-50 sm:w-auto">
                Explore Destinations
            </a>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    What Travelers Say
                </h2>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Hear from our community of travelers
                </p>
            </div>

            <div class="mt-16">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($testimonials as $testimonial)
                    <div class="pt-6">
                        <div class="flow-root bg-gray-50 rounded-lg px-6 pb-8 h-full">
                            <div class="-mt-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <img class="h-16 w-16 rounded-full" src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] }}">
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $testimonial['name'] }}</h3>
                                        <p class="text-gray-500">{{ $testimonial['location'] }}</p>
                                    </div>
                                </div>
                                <div class="mt-5">
                                    <p class="text-gray-600">"{{ $testimonial['comment'] }}"</p>
                                    <div class="mt-4 flex items-center">
                                        @for ($i = 0; $i < $testimonial['rating']; $i++)
                                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
