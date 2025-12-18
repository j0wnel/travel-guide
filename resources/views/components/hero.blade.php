@props([
    'title',
    'subtitle' => '',
    'backgroundImage' => '',
    'height' => 'h-96',
    'overlay' => 'bg-black bg-opacity-50',
    'align' => 'center'
])

<div class="relative {{ $height }} overflow-hidden">
    <!-- Background Image -->
    @if($backgroundImage)
        <div class="absolute inset-0">
            <img src="{{ $backgroundImage }}" alt="{{ $title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 {{ $overlay }}"></div>
        </div>
    @else
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600">
            <div class="absolute inset-0 {{ $overlay }}"></div>
        </div>
    @endif
    
    <!-- Pattern Overlay -->
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.05&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>
    
    <!-- Content -->
    <div class="relative h-full flex items-center justify-{{ $align }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="text-{{ $align }} {{ $align === 'center' ? 'mx-auto max-w-4xl' : '' }}">
                <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl drop-shadow-lg animate-fade-in-up">
                    {{ $title }}
                </h1>
                @if($subtitle)
                    <p class="mt-6 text-xl text-white text-opacity-90 sm:text-2xl max-w-3xl {{ $align === 'center' ? 'mx-auto' : '' }} drop-shadow-md animate-fade-in-up animation-delay-200">
                        {{ $subtitle }}
                    </p>
                @endif
                
                @if(isset($slot) && $slot->isNotEmpty())
                    <div class="mt-8 animate-fade-in-up animation-delay-400">
                        {{ $slot }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Scroll Indicator (optional) -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce hidden md:block">
        <svg class="w-6 h-6 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</div>

<style>
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-up {
        animation: fade-in-up 0.8s ease-out forwards;
    }

    .animation-delay-200 {
        animation-delay: 0.2s;
        opacity: 0;
    }

    .animation-delay-400 {
        animation-delay: 0.4s;
        opacity: 0;
    }
</style>
