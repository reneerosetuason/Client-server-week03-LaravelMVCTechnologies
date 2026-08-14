# Accenture Company Profile Website (Week 03 - Mini Project 02)

A responsive multi-page **Company Profile Website** for Accenture Philippines built with **Laravel MVC** as part of ITST 302 - Client-Server Technologies, Week 3 Laboratory Activity.

## Table of Contents

1. [Project Title](#project-title)
2. [Introduction](#introduction)
3. [Objectives](#objectives)
4. [MVC Architecture](#mvc-architecture)
5. [Laravel Routing](#laravel-routing)
6. [Controllers](#controllers)
7. [Blade Templating Engine](#blade-templating-engine)
8. [Laravel Folder Structure](#laravel-folder-structure)
9. [Screenshots](#screenshots)
10. [Problems Encountered](#problems-encountered)
11. [Solutions](#solutions)
12. [Reflection](#reflection)
13. [References](#references)

---

## Project Title

**Accenture Company Profile Website** - A multi-page corporate website built using Laravel's Model-View-Controller (MVC) architecture. The site features Home, About, Services, and Contact pages with reusable Blade layouts and components.

## Introduction

### What is a Company Profile Website?

A Company Profile Website is an official web presence that introduces a business to the public. It typically includes information about the company's history, mission, vision, core values, services, and contact details. It serves as the digital "front door" of an organization.

### Why businesses need one

In today's digital-first world, customers, partners, and prospective employees research companies online before engaging with them. A professional company website builds credibility, establishes an online presence, showcases services, and provides a channel for communication. Without one, a business risks appearing outdated or untrustworthy.

### Purpose of the project

The purpose of this project is to apply Laravel's MVC architecture in building a real-world, multi-page company website. By developing this site, I gained hands-on experience with routing, controllers, Blade templating, reusable layouts, and professional project organization - skills that form the foundation for larger enterprise web applications.

## Objectives

- Explain the Model-View-Controller (MVC) architecture used in Laravel.
- Create and manage application routes using Laravel Routing.
- Develop controllers to handle client requests and server responses.
- Build dynamic web pages using the Blade Templating Engine.
- Organize Laravel applications following professional project structures.
- Apply Git version control practices during software development.
- Produce technical documentation using Markdown.

## MVC Architecture

### What is MVC?

MVC is a software design pattern that separates an application into three interconnected parts:

- **Model** - Manages the data and business logic.
- **View** - Handles the presentation and user interface.
- **Controller** - Accepts inputs and coordinates between the Model and the View.

### Why Laravel uses MVC

Laravel implements MVC out of the box, which keeps application code organized and maintainable. Each concern has a clear home, making it easier for developers (especially teams) to work on different parts of the application without conflicts.

### Advantages of MVC in software development

- **Separation of Concerns** - Logic, data, and presentation are isolated.
- **Reusability** - Views and components can be reused across pages.
- **Maintainability** - Code is easier to update and debug.
- **Scalability** - Applications can grow without becoming chaotic.

### Architecture Diagram

The request lifecycle of the application follows this flow:

```
Client (Browser)
      │
      ▼
Route (web.php)
      │
      ▼
CompanyController
      │
      ▼
Blade View
      │
      ▼
HTML Response
      │
      ▼
Browser
```

## Laravel Routing

### What is Routing?

Routing is the mechanism that maps incoming HTTP requests to specific controllers or closures. When a user visits a URL, Laravel's router determines which controller method should handle that request.

### Route Definitions

All web routes are defined in `routes/web.php`:

```php
Route::get('/', [CompanyController::class, 'home'])->name('home');
Route::get('/about', [CompanyController::class, 'about'])->name('about');
Route::get('/services', [CompanyController::class, 'services'])->name('services');
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact');
```

### GET Requests

All four pages use the HTTP GET method since they only read and display data without modifying server state.

### Named Routes

Each route is given a name (e.g., `home`, `about`) using `->name()`. Named routes allow views to reference routes by name using the `route()` helper:

```blade
<a href="{{ route('services') }}">Our Services</a>
```

This is safer than hard-coding URLs because the route names stay consistent even if the URLs change.

## Controllers

### Purpose of Controllers

Controllers act as the middleman in MVC. They receive the request from the router, execute any necessary logic, and return a response - typically a rendered Blade view.

### Benefits of Controllers

- Keep route definitions clean and focused.
- Centralize related logic in one class.
- Make the application easier to test and maintain.
- Encourage the separation of business logic from presentation.

### Controller Methods

The `CompanyController` contains one method per page:

```php
class CompanyController extends Controller
{
    public function home() { ... }      // returns pages.home
    public function about() { ... }     // returns pages.about
    public function services() { ... }  // returns pages.services
    public function contact() { ... }   // returns pages.contact
}
```

Each method returns the corresponding Blade view using `view('pages.xxx', compact('data'))`.

## Blade Templating Engine

Blade is Laravel's built-in templating engine. It provides a clean syntax for layout inheritance and reusable components.

### Blade Layouts

The master layout is defined in `resources/views/layouts/app.blade.php`. It holds the HTML skeleton shared by every page, including the navbar, footer, and asset links.

### Blade Components

- `components/navbar.blade.php` - Reusable navigation bar.
- `components/footer.blade.php` - Reusable footer with copyright, social media, and contact info.

### @extends

Each page inherits the layout:

```blade
@extends('layouts.app')
```

### @section and @yield

The layout uses `@yield('content')` to define a placeholder, and each page fills it with `@section('content') ... @endsection`:

```blade
{{-- layouts/app.blade.php --}}
<main>
    @yield('content')
</main>
```

```blade
{{-- pages/about.blade.php --}}
@section('content')
    <!-- page-specific markup -->
@endsection
```

### @include

The layout includes the navbar and footer using `@include`:

```blade
@include('components.navbar')
@include('components.footer')
```

This ensures the navigation and footer code is written once and reused on every page, satisfying the "no duplication" requirement.

## Laravel Folder Structure

- **app/** - Core application code including controllers, models, and services.
- **routes/** - Contains route definitions; `web.php` holds browser routes.
- **resources/** - Stores Blade views (`resources/views`), CSS, and JavaScript source files.
- **public/** - Publicly accessible files; the web server root. Contains compiled assets.
- **bootstrap/** - Application bootstrap files that load the framework.
- **config/** - Configuration files for all parts of the framework (e.g., `app.php`, `database.php`).

## Screenshots

> Screenshots to be added: Home Page, About Page, Services Page, Contact Page, Navigation Bar, Footer, Route Definitions, Controller, Blade Layout.

## Problems Encountered

1. **Route not found (404)** - When the project was first set up, visiting pages returned a 404 because routes were still pointing to the default Laravel welcome page and had not been defined for the company pages.

2. **View not found** - After defining routes and the controller, Laravel reported that the view files were missing because the Blade templates had not yet been created in the `pages/` directory.

3. **Blade syntax errors** - While building the pages, mistakes in Blade directives (such as forgetting `@endsection` or misusing `@yield`) caused rendering errors during development.

4. **Asset compilation** - Styling did not appear until Vite had successfully compiled the Tailwind CSS assets, requiring `npm install` and `npm run build`.

## Solutions

1. **Routes** - I rewrote `routes/web.php` to define the four company routes and pointed each one to `CompanyController` methods with `Route::get()`.

2. **Views** - I created the full Blade template structure under `resources/views` (`layouts/`, `pages/`, and `components/`) so each controller method had a matching view to return.

3. **Blade errors** - I carefully reviewed each template, ensuring every `@section` was closed with `@endsection`, placeholders used `@yield` correctly, and reusable parts used `@include`. I verified rendering by compiling the views with `php artisan view:cache`.

4. **Assets** - I ran `npm install` to install the frontend dependencies and `npm run build` to compile the Tailwind CSS, after which the styles rendered correctly.

## Reflection

This project was my first real implementation of Laravel's MVC architecture, and it taught me far more than just how to create routes and pages. Before this activity, I understood MVC only as a theoretical concept. After building the Accenture company profile website, I now appreciate how the separation of concerns makes an application clean, predictable, and maintainable.

The most valuable lesson was seeing how routes, controllers, and views work together as a single request lifecycle. A request begins at the browser and flows through the router, which decides which controller method should run. The controller then gathers the necessary data and hands it to a Blade view, which renders the HTML sent back to the browser. Each piece has a single, clear responsibility: the route knows the URL, the controller knows the logic, and the view knows the presentation. This separation meant that when I needed to change the design of the services page, I only touched the Blade template without disturbing the routing or controller logic.

Separation of concerns proved its worth repeatedly. When the footer needed updating, I edited a single `footer.blade.php` component and every page was updated automatically through `@include`. This eliminated code duplication and drastically reduced the risk of inconsistency across pages. It also made the codebase much easier to navigate - a new developer could look at the folder structure and immediately understand where each part of the application lives.

This architecture scales naturally to larger enterprise systems. In a big organization like Accenture, teams work on thousands of routes and dozens of modules. MVC allows different developers to work on models, views, and controllers independently. Business logic stays in models, request handling stays in controllers, and presentation stays in views. Adding a new feature becomes a matter of following the established pattern rather than rewriting existing code. Laravel's framework conventions, combined with MVC, give teams a consistent structure that supports growth, testing, and long-term maintenance.

Beyond the technical skills, I also practiced professional software development habits: writing meaningful git commits, organizing files following Laravel conventions, and documenting the project thoroughly in Markdown. This mini project is not just a school assignment; it is the first application I can genuinely add to my professional portfolio as evidence of my ability to build maintainable, real-world web applications.

## References

Laravel Documentation. (n.d.). *Routing*. Laravel. Retrieved from https://laravel.com/docs/routing

Laravel Documentation. (n.d.). *Controllers*. Laravel. Retrieved from https://laravel.com/docs/controllers

Laravel Documentation. (n.d.). *Blade Templates*. Laravel. Retrieved from https://laravel.com/docs/blade

PHP Documentation. (n.d.). *PHP Manual*. Retrieved from https://www.php.net/docs.php

MDN Web Docs. (n.d.). *HTML, CSS, and JavaScript*. Mozilla. Retrieved from https://developer.mozilla.org/

Tailwind CSS Documentation. (n.d.). *Tailwind CSS*. Retrieved from https://tailwindcss.com/docs

Accenture. (n.d.). *About Accenture*. Retrieved from https://www.accenture.com/

---

Built with Laravel, Tailwind CSS, and Git.