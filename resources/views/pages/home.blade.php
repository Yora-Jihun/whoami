@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="relative min-h-screen w-full flex items-end justify-center overflow-hidden bg-gradient-to-b from-zinc-900 via-zinc-800 to-black">
    
    <!-- Three.js container -->
    <div id="three-container" class="absolute inset-0 z-0"></div>

    <!-- Hero content -->
    <div class="relative text-center px-6 z-10 mb-20">
        <h1
            class="text-9xl font-extrabold tracking-widest uppercase text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-zinc-500 drop-shadow-lg">
            YORA JI-HUN
        </h1>
        <p class="mt-6 text-lg text-zinc-400 max-w-2xl mx-auto">
            Graphic Designer &amp; Creative Technologist — blending design, code, and imagination to craft immersive digital experiences.
        </p>
        <div class="mt-10 flex justify-center gap-6">
            <a href="#projects"
               class="px-8 py-4 bg-gradient-to-r from-zinc-700 to-zinc-600 text-white font-semibold rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">
                Explore Work
            </a>
            <a href="#contact"
               class="px-8 py-4 border border-zinc-500 text-zinc-100 font-semibold rounded-lg hover:bg-zinc-800 transition-all duration-300">
                Get In Touch
            </a>
        </div>
    </div>
</div>

{{-- Three.js home scene — loaded as a proper Vite asset --}}
@vite('resources/js/home.js')

@endsection