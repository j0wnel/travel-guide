@extends('layouts.app')

@section('title', $destination['name'] . ' - Travel Guide')

@push('styles')
<style>
    .gallery-image {
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .gallery-image:hover {
        transform: scale(1.03);
    }
    .featured-image {
        height: 500px;
        object-fit: cover;
    }
    @media (max-width: 768px) {
        .featured-image {
            height: 300px;
        }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section with Image Gallery -->
    <div class="relative bg-gray-900">
        <!-- Main Image -->
        <div class="h-[500px] w-full overflow-hidden">
            <img src="{{ $destination['image'] }}" alt="{{ $destination['name'] }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
            <!-- Pattern Overlay -->
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.03&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.3;"></div>
        </div>
        
        <!-- Destination Info Overlay -->
        <div class="absolute bottom-0 left-0 right-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
                <div class="md:flex md:items-end md:justify-between">
                    <div class="text-white">
                        <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                            {{ $destination['name'] }}
                        </h1>
                        <p class="mt-2 text-xl text-gray-300">
                            {{ $destination['location'] }}
                        </p>
                        <div class="mt-4 flex items-center">
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($destination['rating']))
                                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endif
                                @endfor
                                <span class="ml-2 text-gray-300">{{ number_format($destination['rating'], 1) }} ({{ number_format($destination['reviews']) }} reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <div class="text-3xl font-bold text-gray-900">
                                ${{ number_format($destination['price']) }}
                                <span class="text-base font-normal text-gray-500">/ person</span>
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                {{ $destination['duration'] }} • Best time: {{ $destination['best_time'] }}
                            </div>
                            <button class="mt-4 w-full bg-primary border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Book Now
                            </button>
                            <p class="mt-2 text-center text-xs text-gray-500">
                                Free cancellation up to 24 hours before
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    @if(isset($destination['images']) && count($destination['images']) > 0)
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($destination['images'] as $index => $image)
                <div class="{{ $index === 0 ? 'md:col-span-2 md:row-span-2' : '' }}">
                    <img src="{{ $image }}" alt="{{ $destination['name'] }} - Image {{ $index + 1 }}" 
                         class="w-full h-full object-cover rounded-lg shadow-md gallery-image {{ $index === 0 ? 'h-96' : 'h-48' }}">
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="lg:grid lg:grid-cols-3 lg:gap-8">
                <!-- Left Column -->
                <div class="lg:col-span-2">
                    <!-- Overview -->
                    <div class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Overview</h2>
                        <div class="prose max-w-none text-gray-600">
                            <p class="text-lg">{{ $destination['long_description'] ?? $destination['description'] }}</p>
                        </div>
                    </div>

                    <!-- Highlights -->
                    <div class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Highlights</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($destination['highlights'] as $highlight)
                            <div class="flex items-start">
                                <svg class="h-6 w-6 text-green-500 mr-2 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <p class="text-gray-700">{{ $highlight }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Itinerary -->
                    @if(isset($destination['itinerary']) && count($destination['itinerary']) > 0)
                    <div class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Itinerary</h2>
                        <div class="space-y-6">
                            @foreach($destination['itinerary'] as $day)
                            <div class="bg-gray-50 rounded-lg p-6">
                                <div class="flex items-start">
                                    <div class="bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                                        {{ $day['day'] }}
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $day['title'] }}</h3>
                                        <p class="mt-1 text-gray-600">{{ $day['description'] }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Map -->
                    <div class="bg-gray-100 rounded-lg overflow-hidden">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.5634893505!2d115.1114303!3d-8.4554717!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd22f7520fca7d3%3A0x2872b62cc456cd84!2sBali%2C%20Indonesia!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" 
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="mt-12 lg:mt-0">
                    <!-- What's Included -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">What's Included</h3>
                        <ul class="space-y-3">
                            @if(isset($destination['included']) && count($destination['included']) > 0)
                                @foreach($destination['included'] as $item)
                                <li class="flex items-start">
                                    <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-600">{{ $item }}</span>
                                </li>
                                @endforeach
                            @else
                                <li class="text-gray-500">No inclusions specified.</li>
                            @endif
                        </ul>

                        <h3 class="text-lg font-medium text-gray-900 mt-6 mb-4">Not Included</h3>
                        <ul class="space-y-3">
                            @if(isset($destination['not_included']) && count($destination['not_included']) > 0)
                                @foreach($destination['not_included'] as $item)
                                <li class="flex items-start">
                                    <svg class="h-5 w-5 text-red-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <span class="text-gray-600">{{ $item }}</span>
                                </li>
                                @endforeach
                            @else
                                <li class="text-gray-500">No exclusions specified.</li>
                            @endif
                        </ul>
                    </div>

                    <!-- Why Book With Us -->
                    <div class="bg-primary-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium text-primary-900 mb-4">Why Book With Us</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <div class="bg-primary-100 rounded-full p-2 mr-3">
                                    <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Best Price Guarantee</h4>
                                    <p class="text-sm text-gray-600">Found a better price? We'll match it!</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <div class="bg-primary-100 rounded-full p-2 mr-3">
                                    <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">24/7 Customer Support</h4>
                                    <p class="text-sm text-gray-600">We're here to help, anytime, anywhere.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <div class="bg-primary-100 rounded-full p-2 mr-3">
                                    <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Flexible Booking</h4>
                                    <p class="text-sm text-gray-600">Free cancellation up to 24 hours before.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Destinations -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">You Might Also Like</h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $relatedDestinations = array_filter($destinations, function($item) use ($destination) {
                        return $item['id'] !== $destination['id'];
                    });
                    $relatedDestinations = array_slice($relatedDestinations, 0, 3);
                @endphp

                @foreach($relatedDestinations as $related)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <a href="{{ route('destinations.show', $related['id']) }}" class="block">
                        <img class="w-full h-48 object-cover" src="{{ $related['image'] }}" alt="{{ $related['name'] }}">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $related['name'] }}</h3>
                            <p class="mt-2 text-sm text-gray-600">{{ $related['description'] }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-lg font-bold text-gray-900">${{ number_format($related['price']) }}</span>
                                <span class="text-sm text-gray-500">{{ $related['duration'] }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-primary">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
            <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                <span class="block">Ready to book your next adventure?</span>
                <span class="block text-primary-200">Start planning today.</span>
            </h2>
            <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
                <div class="inline-flex rounded-md shadow">
                    <a href="#" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary bg-white hover:bg-gray-50">
                        Book Now
                    </a>
                </div>
                <div class="ml-3 inline-flex rounded-md shadow">
                    <a href="{{ route('destinations.index') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                        Explore More Destinations
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Simple image gallery functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mainImage = document.getElementById('main-image');
            const thumbnails = document.querySelectorAll('.thumbnail');
            
            thumbnails.forEach(thumb => {
                thumb.addEventListener('click', function(e) {
                    e.preventDefault();
                    const newSrc = this.getAttribute('data-image');
                    mainImage.src = newSrc;
                    
                    // Update active thumbnail
                    document.querySelector('.thumbnail.active').classList.remove('active');
                    this.classList.add('active');
                });
            });
        });
    </script>
    @endpush
@endsection
