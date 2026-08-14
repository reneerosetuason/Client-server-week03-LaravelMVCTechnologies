@extends('layouts.app')

@section('title', 'Services')

@section('content')

    <section class="bg-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-4">Our Services</p>
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight mb-6">Comprehensive solutions for the digital age</h1>
            <p class="text-gray-300 text-lg max-w-3xl leading-relaxed">
                From strategy to execution, we deliver end-to-end services that help organizations innovate, grow, and stay ahead of the competition.
            </p>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($services as $service)
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg hover:-translate-y-1 transition border border-gray-100">
                        <div class="w-12 h-12 rounded-xl bg-[#A100FF]/10 flex items-center justify-center mb-5">
                            <svg class="h-6 w-6 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $service['icon'] }}"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">{{ $service['title'] }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ $service['description'] }}</p>
                        <a href="{{ route('contact') }}" class="text-[#A100FF] hover:text-[#8a00d9] text-sm font-semibold">Learn more &rarr;</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-[#A100FF] to-[#7a00c9] rounded-3xl px-8 py-14 text-center text-white">
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">Need a custom solution?</h2>
                <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                    Tell us about your business goals and we'll design the right approach for you.
                </p>
                <a href="{{ route('contact') }}" class="inline-block bg-white text-[#A100FF] hover:bg-gray-100 font-semibold px-8 py-3 rounded-full transition">Request a Consultation</a>
            </div>
        </div>
    </section>

@endsection