@extends('layouts.app')

@section('title', $destination->name . ' - Travel Guide')

@push('styles')
<style>
    .gallery-image {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .gallery-image:hover {
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <div class="relative min-h-[80vh] flex items-end overflow-hidden">
        <img src="{{ is_array($destination->images) ? $destination->images[0] : $destination->images }}" 
             alt="{{ $destination->name }}" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-linear-to-t from-black via-black/60 to-transparent"></div>
        
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="lg:grid lg:grid-cols-3 lg:gap-8 items-end">
                <div class="lg:col-span-2 text-white">
                    <h1 class="text-5xl md:text-6xl font-bold mb-4 animate-fade-in">{{ $destination->name }}</h1>
                    <p class="text-2xl text-white/90 mb-6 animate-fade-in animation-delay-200">{{ $destination->location }}</p>
                    <div class="flex items-center gap-4 animate-fade-in animation-delay-400">
                        <span class="badge badge-warning inline-flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            {{ number_format($destination->rating, 1) }}
                        </span>
                        <span class="flex items-center gap-2 text-white/90">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $destination->duration }}
                        </span>
                        <span class="flex items-center gap-2 text-white/90">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $destination->best_time }}
                        </span>
                    </div>
                </div>
                
                <div class="mt-8 lg:mt-0 animate-fade-in-up animation-delay-600">
                    <div class="glass p-6 rounded-2xl text-white sticky top-24">
                        <div class="text-4xl font-bold mb-2">
                            ₱{{ number_format($destination->price) }}
                        </div>
                        <p class="text-white/80 mb-6">per person</p>
                        <button class="btn btn-primary w-full mb-4">
                            Book Now
                        </button>
                        <p class="text-sm text-white/70 text-center">
                            Free cancellation up to 24 hours before
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Gallery Section -->
    @if($destination->images && count($destination->images) > 1)
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Gallery</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($destination->images as $image)
                <div class="overflow-hidden rounded-xl">
                    <img src="{{ $image }}" 
                         alt="{{ $destination->name }}" 
                         class="gallery-image w-full">
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-3 lg:gap-12">
                <!-- Left Column -->
                <div class="lg:col-span-2">
                    <!-- Overview -->
                    <div class="p-8 bg-white rounded-2xl shadow-lg border border-gray-100 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Overview</h2>
                        <p class="text-lg text-gray-700 leading-relaxed">{{ $destination->description }}</p>
                    </div>

                    <!-- Highlights -->
                    <div class="p-8 bg-white rounded-2xl shadow-lg border border-gray-100 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Highlights</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($destination->highlights as $highlight)
                            <div class="flex items-start gap-3 p-4 rounded-xl bg-green-50 hover:bg-green-100 transition-colors">
                                <div class="mt-0.5 shrink-0">
                                    <div class="w-6 h-6 rounded-full bg-green-500 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-gray-800 font-medium">{{ $highlight }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Itinerary -->
                    @if($destination->itinerary && count($destination->itinerary) > 0)
                    <div class="p-8 bg-white rounded-2xl shadow-lg border border-gray-100 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Itinerary</h2>
                        <div class="space-y-4">
                            @foreach($destination->itinerary as $day)
                            <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-xl">
                                <div class="shrink-0">
                                    <div class="w-12 h-12 rounded-full bg-linear-to-br from-primary to-secondary flex items-center justify-center text-white font-bold">
                                        {{ $day['day'] }}
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $day['title'] }}</h3>
                                    <p class="text-gray-600">{{ $day['description'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Right Column -->
                <div class="mt-12 lg:mt-0">
                    <!-- Inclusions Card -->
                    <div class="p-8 bg-white rounded-2xl shadow-lg border border-gray-100 mb-6 sticky top-24">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">What's Included</h3>
                        <ul class="space-y-3 mb-8">
                            @foreach($destination->included as $item)
                            <li class="flex items-start gap-3">
                                <div class="mt-0.5 shrink-0">
                                    <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-gray-700 leading-relaxed">{{ $item }}</span>
                            </li>
                            @endforeach
                        </ul>

                        <div class="pt-6 border-t border-gray-200">
                            <h3 class="text-2xl font-bold text-gray-900 mb-6">Not Included</h3>
                            <ul class="space-y-3">
                                @foreach($destination->not_included as $item)
                                <li class="flex items-start gap-3">
                                    <div class="mt-0.5 shrink-0">
                                        <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center">
                                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </div>
                                    </div>
                                    <span class="text-gray-700 leading-relaxed">{{ $item }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Why Book Card -->
                    <div class="p-8 bg-linear-to-br from-primary/10 to-secondary/10 rounded-2xl shadow-lg border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Why Book With Us</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Best Price Guarantee</h4>
                                    <p class="text-sm text-gray-600">Found a better price? We'll match it!</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">24/7 Support</h4>
                                    <p class="text-sm text-gray-600">We're here anytime, anywhere</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Flexible Booking</h4>
                                    <p class="text-sm text-gray-600">Free cancellation available</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
