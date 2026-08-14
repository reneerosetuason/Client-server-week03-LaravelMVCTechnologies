@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <section class="bg-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
            <div class="max-w-3xl">
                <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-4">Welcome to Accenture Philippines</p>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    Let there be change
                </h1>
                <p class="text-lg sm:text-xl text-gray-300 leading-relaxed mb-8">
                    We unite strategy, consulting, technology, and operations to help clients in the Philippines and around the world become high-performance businesses.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('services') }}" class="bg-[#A100FF] hover:bg-[#8a00d9] text-white font-semibold px-8 py-3 rounded-full transition">Explore Our Services</a>
                    <a href="{{ route('about') }}" class="border border-gray-500 hover:border-white hover:bg-white/10 text-white font-semibold px-8 py-3 rounded-full transition">Learn About Us</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-3">Who We Are</p>
                    <h2 class="text-3xl sm:text-4xl font-bold mb-6">A global leader in digital transformation</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Accenture is a global professional services company with leading capabilities in digital, cloud, and security. Combining unmatched experience and specialized skills across more than 40 industries, we offer Strategy and Consulting, Technology and Operations services—powered by the world's largest network of advanced technology and intelligent operations centers.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        In the Philippines, we have been operating for over 30 years, helping businesses harness the power of innovation to create lasting value for their stakeholders.
                    </p>
                    <a href="{{ route('about') }}" class="inline-block mt-6 text-[#A100FF] hover:text-[#8a00d9] font-semibold">Read Our Story &rarr;</a>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <p class="text-4xl font-extrabold text-[#A100FF]">30+</p>
                        <p class="text-gray-600 mt-2 text-sm">Years in the Philippines</p>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <p class="text-4xl font-extrabold text-[#A100FF]">45k+</p>
                        <p class="text-gray-600 mt-2 text-sm">Employees Nationwide</p>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <p class="text-4xl font-extrabold text-[#A100FF]">120+</p>
                        <p class="text-gray-600 mt-2 text-sm">Countries Served</p>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <p class="text-4xl font-extrabold text-[#A100FF]">99%</p>
                        <p class="text-gray-600 mt-2 text-sm">Client Retention Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-3">Featured Services</p>
                <h2 class="text-3xl sm:text-4xl font-bold">What we do best</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($services as $service)
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 rounded-xl bg-[#A100FF]/10 flex items-center justify-center mb-5">
                            <svg class="h-6 w-6 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $service['icon'] }}"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">{{ $service['title'] }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $service['description'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-12">
                <a href="{{ route('services') }}" class="inline-block bg-black hover:bg-[#A100FF] text-white font-semibold px-8 py-3 rounded-full transition">View All Services</a>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-[#A100FF] to-[#7a00c9] rounded-3xl px-8 py-14 text-center text-white">
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">Ready to transform your business?</h2>
                <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                    Let's build a smarter, more resilient organization together. Our team is ready to help you navigate the future with confidence.
                </p>
                <a href="{{ route('contact') }}" class="inline-block bg-white text-[#A100FF] hover:bg-gray-100 font-semibold px-8 py-3 rounded-full transition">Contact Us Today</a>
            </div>
        </div>
    </section>

@endsection