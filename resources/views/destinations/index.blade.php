@extends('layouts.app')

@section('title', 'Destinations - Travel Guide')

@section('content')
    <!-- Hero Section -->
    <div class="relative min-h-[70vh] flex items-center justify-center overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&auto=format&fit=crop&w=2850&q=80" 
                 alt="Destinations" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-linear-to-br from-primary/90 via-secondary/85 to-accent/80"></div>
        </div>

        <!-- Animated Background Shapes -->
        <div class="absolute inset-0 z-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-accent/20 rounded-full blur-3xl animate-float-delay"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 animate-fade-in">
                Explore Destinations
            </h1>
            <p class="text-xl md:text-2xl text-white/90 mb-12 max-w-3xl mx-auto animate-fade-in animation-delay-200">
                Discover amazing places around the world with our handpicked destinations
            </p>

            <!-- Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto animate-fade-in-up animation-delay-400">
                <div class="glass p-6 rounded-2xl">
                    <div class="text-4xl font-bold text-white mb-2">{{ count($destinations) }}+</div>
                    <div class="text-white/80">Destinations</div>
                </div>
                <div class="glass p-6 rounded-2xl">
                    <div class="text-4xl font-bold text-white mb-2">50K+</div>
                    <div class="text-white/80">Happy Travelers</div>
                </div>
                <div class="glass p-6 rounded-2xl">
                    <div class="text-4xl font-bold text-white mb-2">4.9★</div>
                    <div class="text-white/80">Average Rating</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="relative -mt-16 z-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card p-8">
                <form class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Destination</label>
                        <input type="text" 
                               id="location" 
                               name="location" 
                               placeholder="Where to?" 
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                    </div>
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">When</label>
                        <input type="text" 
                               id="date" 
                               name="date" 
                               placeholder="Select dates" 
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                    </div>
                    <div>
                        <label for="travelers" class="block text-sm font-medium text-gray-700 mb-2">Travelers</label>
                        <select id="travelers" 
                                name="travelers" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                            <option>1 Traveler</option>
                            <option>2 Travelers</option>
                            <option>3-5 Travelers</option>
                            <option>6+ Travelers</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn btn-primary w-full">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Destinations Grid -->
    <div class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-12 gap-4">
                <h2 class="text-3xl font-bold text-gray-900">All Destinations</h2>
                <div class="flex flex-wrap gap-3">
                    <select class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-gray-700 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                        <option>Sort by: Popularity</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Rating: High to Low</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($destinations as $destination)
                <div class="card group overflow-hidden animate-fade-in-up">
                    <div class="relative overflow-hidden h-64">
                        <img src="{{ is_array($destination->images) ? $destination->images[0] : $destination->images }}" 
                             alt="{{ $destination->name }}" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="badge badge-warning inline-flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                {{ number_format($destination->rating, 1) }}
                            </span>
                        </div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="text-2xl font-bold text-white mb-1">{{ $destination->name }}</h3>
                            <p class="text-white/90">{{ $destination->location }}</p>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ $destination->description }}</p>
                        
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach($destination->highlights as $highlight)
                            <span class="badge badge-primary">{{ $highlight }}</span>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">From</p>
                                <p class="text-2xl font-bold text-gray-900">₱{{ number_format($destination->price) }}</p>
                                <p class="text-xs text-gray-500">per person</p>
                            </div>
                            <a href="{{ route('destinations.show', $destination) }}" class="btn btn-primary">
                                View Details
                            </a>
                        </div>

                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $destination->duration }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $destination->best_time }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Newsletter -->
    <div class="relative py-20 overflow-hidden">
        <div class="absolute inset-0 bg-linear-to-br from-primary via-secondary to-accent"></div>
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        </div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-4">Stay Updated</h2>
            <p class="text-xl text-white/90 mb-8">
                Get the latest travel news, tips, and exclusive offers
            </p>
            
            <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
                <input type="email" 
                       placeholder="Enter your email" 
                       required
                       class="flex-1 px-6 py-4 rounded-xl border-2 border-white/20 bg-white/10 backdrop-blur-sm text-white placeholder-white/60 focus:border-white focus:ring-2 focus:ring-white/20 transition-all">
                <button type="submit" class="px-8 py-4 bg-white text-primary font-semibold rounded-xl hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
@endsection
