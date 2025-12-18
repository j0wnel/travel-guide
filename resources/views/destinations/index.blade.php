@extends('layouts.app')

@section('title', 'Destinations - Travel Guide')

@section('content')
    <!-- Hero Section -->
    <x-hero 
        title="Explore Destinations"
        subtitle="Discover amazing places around the world with our handpicked destinations"
        background-image="https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&auto=format&fit=crop&w=2850&q=80"
        height="h-[32rem]"
        overlay="bg-gradient-to-t from-black via-black/60 to-black/30"
    >
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl mx-auto">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 text-center border border-white/20">
                <div class="text-3xl font-bold text-white">150+</div>
                <div class="text-sm text-white/80 mt-1">Destinations</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 text-center border border-white/20">
                <div class="text-3xl font-bold text-white">50K+</div>
                <div class="text-sm text-white/80 mt-1">Happy Travelers</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 text-center border border-white/20">
                <div class="text-3xl font-bold text-white">4.9★</div>
                <div class="text-sm text-white/80 mt-1">Average Rating</div>
            </div>
        </div>
    </x-hero>

    <!-- Search and Filter -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <form class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700">Destination</label>
                            <input type="text" name="location" id="location" placeholder="Where to?" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div>
                            <label for="date" class="block text-sm font-medium text-gray-700">When</label>
                            <input type="text" name="date" id="date" placeholder="Select dates" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div>
                            <label for="travelers" class="block text-sm font-medium text-gray-700">Travelers</label>
                            <select id="travelers" name="travelers" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                <option>1 Traveler</option>
                                <option>2 Travelers</option>
                                <option>3-5 Travelers</option>
                                <option>6+ Travelers</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" 
                                class="w-full bg-primary border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Destinations Grid -->
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Popular Destinations</h2>
                <div class="flex space-x-2">
                    <button class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Filter
                    </button>
                    <div class="relative">
                        <select class="appearance-none bg-white border border-gray-300 rounded-md pl-3 pr-10 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <option>Sort by: Popularity</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Rating: High to Low</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($destinations as $destination)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="relative">
                        <a href="{{ route('destinations.show', $destination['id']) }}">
                            <img class="w-full h-48 object-cover" src="{{ $destination['image'] }}" alt="{{ $destination['name'] }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-50"></div>
                            <div class="absolute bottom-0 left-0 p-4">
                                <h3 class="text-xl font-semibold text-white">{{ $destination['name'] }}</h3>
                                <p class="text-sm text-gray-200">{{ $destination['location'] }}</p>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="-ml-0.5 mr-1.5 h-3 w-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    {{ number_format($destination['rating'], 1) }} ({{ number_format($destination['reviews']) }} reviews)
                                </span>
                            </div>
                        </a>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $destination['description'] }}</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($destination['highlights'] as $highlight)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $highlight }}
                            </span>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-sm text-gray-500">From</span>
                                <p class="text-lg font-bold text-gray-900">${{ number_format($destination['price']) }}</p>
                                <p class="text-xs text-gray-500">per person</p>
                            </div>
                            <a href="{{ route('destinations.show', $destination['id']) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                View Details
                            </a>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="far fa-clock mr-1"></i>
                                <span>{{ $destination['duration'] }}</span>
                                <span class="mx-2">•</span>
                                <i class="far fa-calendar-alt mr-1"></i>
                                <span>Best time: {{ $destination['best_time'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 mt-8 rounded-lg">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Previous
                    </a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Next
                    </a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing
                            <span class="font-medium">1</span>
                            to
                            <span class="font-medium">6</span>
                            of
                            <span class="font-medium">24</span>
                            results
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Previous</span>
                                <i class="fas fa-chevron-left h-5 w-5"></i>
                            </a>
                            <a href="#" aria-current="page" class="z-10 bg-primary border-primary text-white relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                1
                            </a>
                            <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                2
                            </a>
                            <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                3
                            </a>
                            <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">
                                ...
                            </span>
                            <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                8
                            </a>
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Next</span>
                                <i class="fas fa-chevron-right h-5 w-5"></i>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Newsletter -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center">
            <div class="lg:w-0 lg:flex-1">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Sign up for our newsletter
                </h2>
                <p class="mt-3 max-w-3xl text-lg leading-6 text-gray-500">
                    Get the latest travel news, tips, and exclusive offers straight to your inbox.
                </p>
            </div>
            <div class="mt-8 lg:mt-0 lg:ml-8">
                <form class="sm:flex">
                    <label for="email-address" class="sr-only">Email address</label>
                    <input id="email-address" name="email" type="email" autocomplete="email" required 
                        class="w-full px-5 py-3 border border-gray-300 shadow-sm placeholder-gray-500 focus:ring-primary-500 focus:border-primary-500 sm:max-w-xs rounded-md" 
                        placeholder="Enter your email">
                    <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3 sm:flex-shrink-0">
                        <button type="submit" 
                            class="w-full flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            Subscribe
                        </button>
                    </div>
                </form>
                <p class="mt-3 text-sm text-gray-500">
                    We care about your data. Read our
                    <a href="#" class="text-primary font-medium underline">
                        Privacy Policy
                    </a>.
                </p>
            </div>
        </div>
    </div>
@endsection
