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
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}