@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

    <section class="bg-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <p class="text-[#A100FF] font-semibold uppercase tracking-widest text-sm mb-4">Contact Us</p>
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight mb-6">Let's start a conversation</h1>
            <p class="text-gray-300 text-lg max-w-3xl leading-relaxed">
                Whether you're a client, a potential partner, or a future Accenture employee, we'd love to hear from you.
            </p>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-2xl font-bold mb-6">Send us a message</h2>
                    <form action="#" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                                <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A100FF] focus:border-transparent">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="you@example.com" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A100FF] focus:border-transparent">
                            </div>
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                            <input type="text" id="subject" name="subject" placeholder="How can we help?" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A100FF] focus:border-transparent">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Tell us more about your inquiry..." class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A100FF] focus:border-transparent"></textarea>
                        </div>
                        <button type="submit" class="bg-[#A100FF] hover:bg-[#8a00d9] text-white font-semibold px-8 py-3 rounded-full transition">
                            Send Message
                        </button>
                    </form>
                </div>

                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <h3 class="text-xl font-bold mb-5">Contact Information</h3>
                        <div class="space-y-4">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-[#A100FF]/10 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-sm">Address</p>
                                    <p class="text-gray-600 text-sm mt-1">8th Floor, World Trade Exchange Building, 9th Avenue corner 31st Street, Bonifacio Global City, Taguig City, Metro Manila, Philippines</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-[#A100FF]/10 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-sm">Email</p>
                                    <p class="text-gray-600 text-sm mt-1">philippines@accenture.com</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-[#A100FF]/10 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-[#A100FF]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-sm">Phone</p>
                                    <p class="text-gray-600 text-sm mt-1">+63 2 8123 4567</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <h3 class="text-xl font-bold mb-5">Find Us</h3>
                        <div class="rounded-xl overflow-hidden border border-gray-200">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3861.962600147443!2d121.0490!3d14.5450!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c9c0a2b2b2b3%3A0x0!2zMTTCsDMyJzQyLjAiTiAxMjHCsDAyJzU2LjQiRQ!5e0!3m2!1sen!2sph!4v1600000000000"
                                width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                        <h3 class="text-xl font-bold mb-5">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="https://www.facebook.com/accenture" target="_blank" rel="noopener" aria-label="Facebook" class="w-10 h-10 rounded-xl bg-[#A100FF]/10 flex items-center justify-center text-[#A100FF] hover:bg-[#A100FF] hover:text-white transition">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.5 9.9v-7H7.9V12h2.6V9.8c0-2.6 1.5-4 3.9-4 1.1 0 2.3.2 2.3.2v2.5H15c-1.3 0-1.7.8-1.7 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0022 12z"/></svg>
                            </a>
                            <a href="https://twitter.com/Accenture" target="_blank" rel="noopener" aria-label="Twitter" class="w-10 h-10 rounded-xl bg-[#A100FF]/10 flex items-center justify-center text-[#A100FF] hover:bg-[#A100FF] hover:text-white transition">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.3 20.7c7.5 0 11.6-6.2 11.6-11.6v-.5a8.3 8.3 0 002-2.1 8.1 8.1 0 01-2.3.6 4 4 0 001.8-2.2 8.1 8.1 0 01-2.6 1 4 4 0 00-6.8 3.6 11.3 11.3 0 01-8.2-4.2 4 4 0 001.2 5.3 4 4 0 01-1.8-.5v.1a4 4 0 003.1 3.9 4 4 0 01-1.8.1 4 4 0 003.7 2.8A8 8 0 013 18.4a11.4 11.4 0 006.1 1.8z"/></svg>
                            </a>
                            <a href="https://www.linkedin.com/company/accenture" target="_blank" rel="noopener" aria-label="LinkedIn" class="w-10 h-10 rounded-xl bg-[#A100FF]/10 flex items-center justify-center text-[#A100FF] hover:bg-[#A100FF] hover:text-white transition">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.4 20.4h-3.6v-5.6c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9v5.7H9.3V9h3.4v1.6a3.8 3.8 0 013.4-1.9c3.6 0 4.3 2.4 4.3 5.5zM5.3 7.4a2.1 2.1 0 110-4.2 2.1 2.1 0 010 4.2zM7.1 20.4H3.5V9h3.6zM22.2 0H1.8A1.8 1.8 0 000 1.8v20.4A1.8 1.8 0 001.8 24h20.4a1.8 1.8 0 001.8-1.8V1.8A1.8 1.8 0 0022.2 0z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection