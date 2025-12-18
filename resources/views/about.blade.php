@extends('layouts.app')

@section('title', 'About Us - Travel Guide')

@section('content')
    <!-- Hero Section -->
    <x-hero 
        title="About TravelGuide"
        subtitle="Your trusted companion in discovering the world's most amazing destinations."
        background-image="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=2821&q=80"
        height="h-96"
        overlay="bg-black bg-opacity-60"
    />


    <!-- Our Story -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <h2 class="text-base text-primary font-semibold tracking-wide uppercase">Our Story</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    A better way to explore the world
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Founded in 2023, TravelGuide was born out of a passion for travel and a desire to make exploring the world more accessible to everyone. 
                    Our mission is to provide comprehensive, up-to-date travel information that helps travelers make the most of their journeys.
                </p>
            </div>

            <div class="mt-20">
                <div class="space-y-10 md:space-y-0 md:grid md:grid-cols-2 md:gap-x-8 md:gap-y-10">
                    <div class="relative">
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-primary text-white">
                            <i class="fas fa-globe-americas text-xl"></i>
                        </div>
                        <div class="ml-16">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Our Vision</h3>
                            <p class="mt-2 text-base text-gray-500">
                                To be the most trusted and comprehensive travel resource, inspiring and enabling people to explore the world with confidence.
                            </p>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-primary text-white">
                            <i class="fas fa-bullseye text-xl"></i>
                        </div>
                        <div class="ml-16">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Our Mission</h3>
                            <p class="mt-2 text-base text-gray-500">
                                To provide travelers with reliable, up-to-date information and inspiration to help them plan and enjoy their perfect trip.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Our Team
                </h2>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Meet the passionate team behind TravelGuide
                </p>
            </div>

            <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($team as $member)
                <div class="pt-6">
                    <div class="flow-root bg-white rounded-lg px-6 pb-8 h-full">
                        <div class="-mt-6">
                            <div class="flex items-center justify-center">
                                <img class="h-32 w-32 rounded-full object-cover" src="{{ $member['image'] }}" alt="{{ $member['name'] }}">
                            </div>
                            <h3 class="mt-4 text-lg font-medium text-gray-900 text-center">{{ $member['name'] }}</h3>
                            <p class="text-primary text-center">{{ $member['role'] }}</p>
                            <p class="mt-2 text-base text-gray-500 text-center">{{ $member['bio'] }}</p>
                            <div class="mt-4 flex justify-center space-x-4">
                                <a href="#" class="text-gray-400 hover:text-gray-500">
                                    <span class="sr-only">Twitter</span>
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-gray-500">
                                    <span class="sr-only">LinkedIn</span>
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                <span class="block">Ready to start your journey?</span>
                <span class="block text-primary">Start exploring today.</span>
            </h2>
            <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
                <div class="inline-flex rounded-md shadow">
                    <a href="{{ route('destinations.index') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-secondary">
                        Explore Destinations
                    </a>
                </div>
                <div class="ml-3 inline-flex rounded-md shadow">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary bg-white hover:bg-gray-50">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
