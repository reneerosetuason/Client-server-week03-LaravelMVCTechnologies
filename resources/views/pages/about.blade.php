@extends('layouts.app')

@section('title', 'About Us')

@section('content')

    <section class="bg-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-4">About Us</p>
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight mb-6">Driving change for over three decades</h1>
            <p class="text-gray-300 text-lg max-w-3xl leading-relaxed">
                From a technology services company to a global leader in digital transformation, our journey has always been about helping clients achieve their highest ambitions.
            </p>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div>
                    <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-3">Our History</p>
                    <h2 class="text-3xl font-bold mb-6">From Andersen Consulting to Accenture</h2>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="w-16 shrink-0 text-[#A100FF] font-bold">1989</div>
                            <p class="text-gray-600 leading-relaxed">Accenture was founded as Andersen Consulting, a management and technology consulting organization.</p>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-16 shrink-0 text-[#A100FF] font-bold">1991</div>
                            <p class="text-gray-600 leading-relaxed">Accenture began operations in the Philippines, opening its first office in Metro Manila.</p>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-16 shrink-0 text-[#A100FF] font-bold">2001</div>
                            <p class="text-gray-600 leading-relaxed">The company rebranded to Accenture, a name derived from "Accent on the Future," and became a public company.</p>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-16 shrink-0 text-[#A100FF] font-bold">Today</div>
                            <p class="text-gray-600 leading-relaxed">Accenture Philippines is one of the largest employers in the country, delivering innovation in technology, consulting, and intelligent operations.</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-8">
                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <div class="w-12 h-12 rounded-xl bg-[#A100FF]/10 flex items-center justify-center mb-4">
                            <svg class="h-6 w-6 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Our Mission</h3>
                        <p class="text-gray-600 leading-relaxed">
                            To deliver on the promise of technology and human ingenuity, helping our clients build the future with confidence.
                        </p>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <div class="w-12 h-12 rounded-xl bg-[#A100FF]/10 flex items-center justify-center mb-4">
                            <svg class="h-6 w-6 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M12 2a15.3 15.3 0 014.707 4.006M21 3l-2.293 2.293M12 2a15.3 15.3 0 00-4.707 4.006M3 3l2.293 2.293M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Our Vision</h3>
                        <p class="text-gray-600 leading-relaxed">
                            To be the world's leading professional services company, recognized for delivering value to our clients and creating a better future for our people and communities.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-3">Core Values</p>
                <h2 class="text-3xl sm:text-4xl font-bold">What we believe in</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($values as $value)
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 rounded-xl bg-[#A100FF]/10 flex items-center justify-center mb-5">
                            <svg class="h-6 w-6 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $value['icon'] }}"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">{{ $value['title'] }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $value['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-3">Leadership Team</p>
                <h2 class="text-3xl sm:text-4xl font-bold">Meet our leaders</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($team as $member)
                    <div class="bg-white rounded-2xl p-8 text-center shadow-sm hover:shadow-lg transition border border-gray-100">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#A100FF] to-[#7a00c9] flex items-center justify-center text-white text-2xl font-bold mx-auto mb-5">
                            {{ $member['initials'] }}
                        </div>
                        <h3 class="text-lg font-bold">{{ $member['name'] }}</h3>
                        <p class="text-gray-500 text-sm mt-1">{{ $member['role'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection