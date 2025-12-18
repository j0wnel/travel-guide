@extends('layouts.app')

@section('title', 'Contact Us - Travel Guide')

@section('content')
    <!-- Hero Section -->
    <x-hero 
        title="Contact Us"
        subtitle="We'd love to hear from you. Get in touch with our team."
        background-image="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2833&q=80"
        height="h-96"
        overlay="bg-gradient-to-br from-indigo-900/80 to-purple-900/80"
    />


    <!-- Contact Form -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-8">
                <!-- Contact Information -->
                <div class="max-w-lg mx-auto lg:max-w-none">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h2 class="text-2xl font-extrabold text-gray-900 sm:text-3xl">
                            Contact Information
                        </h2>
                        <p class="mt-3 text-lg text-gray-500">
                            Have questions about our travel guides or need assistance with your trip planning? 
                            Our team is here to help you with any inquiries you may have.
                        </p>
                        <div class="mt-8">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="h-6 w-6 text-primary" data-feather="mail"></i>
                                </div>
                                <div class="ml-3 text-base text-gray-500">
                                    <p>hello@travelguide.com</p>
                                    <p class="mt-1">We'll respond within 24 hours</p>
                                </div>
                            </div>
                            <div class="mt-6 flex">
                                <div class="flex-shrink-0">
                                    <i class="h-6 w-6 text-primary" data-feather="phone"></i>
                                </div>
                                <div class="ml-3 text-base text-gray-500">
                                    <p>+1 (555) 123-4567</p>
                                    <p class="mt-1">Mon-Fri from 9am to 5pm</p>
                                </div>
                            </div>
                            <div class="mt-6 flex">
                                <div class="flex-shrink-0">
                                    <i class="h-6 w-6 text-primary" data-feather="map-pin"></i>
                                </div>
                                <div class="ml-3 text-base text-gray-500">
                                    <p>123 Travel Street</p>
                                    <p class="mt-1">San Francisco, CA 94103</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 flex space-x-6">
                            <a href="#" class="text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Facebook</span>
                                <i class="fab fa-facebook h-6 w-6"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Instagram</span>
                                <i class="fab fa-instagram h-6 w-6"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Twitter</span>
                                <i class="fab fa-twitter h-6 w-6"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="mt-12 sm:mt-16 lg:mt-0">
                    <div class="bg-white sm:max-w-md sm:w-full sm:mx-auto sm:rounded-lg sm:overflow-hidden">
                        <div class="px-4 py-8 sm:px-10">
                            <div class="mb-8">
                                <h2 class="text-2xl font-extrabold text-gray-900">
                                    Send us a message
                                </h2>
                                <p class="mt-2 text-sm text-gray-600">
                                    Fill out the form below and we'll get back to you as soon as possible.
                                </p>
                            </div>
                            
                            @if(session('success'))
                                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                                    <span class="block sm:inline">{{ session('success') }}</span>
                                </div>
                            @endif
                            
                            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                                @csrf
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Full name</label>
                                    <div class="mt-1">
                                        <input type="text" name="name" id="name" autocomplete="name" required 
                                            class="py-3 px-4 block w-full shadow-sm focus:ring-primary-500 focus:border-primary-500 border-gray-300 rounded-md">
                                    </div>
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <div class="mt-1">
                                        <input id="email" name="email" type="email" autocomplete="email" required 
                                            class="py-3 px-4 block w-full shadow-sm focus:ring-primary-500 focus:border-primary-500 border-gray-300 rounded-md">
                                    </div>
                                </div>

                                <div>
                                    <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                                    <div class="mt-1">
                                        <input type="text" name="subject" id="subject" 
                                            class="py-3 px-4 block w-full shadow-sm focus:ring-primary-500 focus:border-primary-500 border-gray-300 rounded-md">
                                    </div>
                                </div>

                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                                    <div class="mt-1">
                                        <textarea id="message" name="message" rows="4" required 
                                            class="py-3 px-4 block w-full shadow-sm focus:ring-primary-500 focus:border-primary-500 border border-gray-300 rounded-md"></textarea>
                                    </div>
                                </div>

                                <div>
                                    <button type="submit" 
                                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8">
            <div class="rounded-lg overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.158170094035!2d-122.39997268468238!3d37.78688217975799!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085807f2d8c3f7b%3A0x1d7b0e9f4a9e1b1f!2s123%20Travel%20St%2C%20San%20Francisco%2C%20CA%2094103!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                <span class="block">Ready to start your next adventure?</span>
                <span class="block text-primary">Start planning today.</span>
            </h2>
            <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
                <div class="inline-flex rounded-md shadow">
                    <a href="{{ route('destinations.index') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-secondary">
                        Explore Destinations
                    </a>
                </div>
                <div class="ml-3 inline-flex rounded-md shadow">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary bg-white hover:bg-gray-50">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });
    </script>
    @endpush
@endsection
