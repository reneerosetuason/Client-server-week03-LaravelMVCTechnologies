<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function home()
    {
        $services = [
            [
                'icon' => 'M3 8l9-5 9 5M5 10v8h14v-8',
                'title' => 'Web Development',
                'description' => 'Modern, scalable web applications built with cutting-edge technology.',
            ],
            [
                'icon' => 'M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z',
                'title' => 'Mobile Development',
                'description' => 'Native and cross-platform mobile solutions for iOS and Android.',
            ],
            [
                'icon' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z',
                'title' => 'UI/UX Design',
                'description' => 'User-centered design that transforms complex ideas into intuitive experiences.',
            ],
            [
                'icon' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.99A7 7 0 103 15z',
                'title' => 'Cloud Solutions',
                'description' => 'Secure and scalable cloud infrastructure tailored to your business needs.',
            ],
            [
                'icon' => 'M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0115.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4',
                'title' => 'Cybersecurity',
                'description' => 'Enterprise-grade security that protects your data and systems.',
            ],
            [
                'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'title' => 'IT Consulting',
                'description' => 'Strategic technology guidance to help your organization innovate and grow.',
            ],
        ];

        return view('pages.home', compact('services'));
    }

    public function about()
    {
        $values = [
            ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Stewardship', 'description' => 'Earning and extending trust by taking responsibility for our clients, people, and communities.'],
            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Best People', 'description' => 'Attracting and developing the best talent to deliver outstanding results for our clients.'],
            ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Client Value Creation', 'description' => 'Enabling clients to become high-performance businesses through innovation.'],
            ['icon' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM8 14V8m0 6l4 2 4-2V8', 'title' => 'One Global Network', 'description' => 'Harnessing the power of a connected, collaborative global organization.'],
            ['icon' => 'M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9', 'title' => 'Respect for the Individual', 'description' => 'Valuing diversity and treating every person with dignity and fairness.'],
            ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Integrity', 'description' => 'Doing what is right, even when it is not the easiest path.'],
        ];

        $team = [
            ['name' => 'Julie Sweet', 'role' => 'Chief Executive Officer', 'initials' => 'JS'],
            ['name' => 'Karthik Suri', 'role' => 'Chief Technology Officer', 'initials' => 'KS'],
            ['name' => 'Jo Deblaere', 'role' => 'Chief Operating Officer', 'initials' => 'JD'],
        ];

        return view('pages.about', compact('values', 'team'));
    }

    public function services()
    {
        $services = [
            ['icon' => 'M3 8l9-5 9 5M5 10v8h14v-8', 'title' => 'Web Development', 'description' => 'Modern, scalable web applications built with cutting-edge technology.'],
            ['icon' => 'M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'title' => 'Mobile Development', 'description' => 'Native and cross-platform mobile solutions for iOS and Android.'],
            ['icon' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z', 'title' => 'UI/UX Design', 'description' => 'User-centered design that transforms complex ideas into intuitive experiences.'],
            ['icon' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.99A7 7 0 103 15z', 'title' => 'Cloud Solutions', 'description' => 'Secure and scalable cloud infrastructure tailored to your business needs.'],
            ['icon' => 'M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0115.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4', 'title' => 'Cybersecurity', 'description' => 'Enterprise-grade security that protects your data and systems.'],
            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'IT Consulting', 'description' => 'Strategic technology guidance to help your organization innovate and grow.'],
        ];

        return view('pages.services', compact('services'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}