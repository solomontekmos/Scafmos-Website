<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- SEO Metadata -->
    <title>@yield('title', config('app.name', 'Scafmos Scaffolding'))</title>
    <meta name="description" content="@yield('meta_description', 'Engineering Scaffolding Excellence in UAE. Leading provider of design, engineering, rental, and safety inspection services.')">
    <meta name="keywords" content="Scaffolding Dubai, Scaffolding UAE, Scaffolding Rental, Design Engineering, Scaffolding Inspection">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', 'Engineering Scaffolding Excellence in UAE.')">
    <meta property="og:image" content="{{ asset('assets/images/logo-new.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', config('app.name'))">
    <meta property="twitter:description" content="@yield('meta_description', 'Engineering Scaffolding Excellence in UAE.')">
    <meta property="twitter:image" content="{{ asset('assets/images/logo-new.png') }}">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "LocalBusiness",
      "name": "Scafmos Scaffolding & Engineering Co. LLC",
      "image": "{{ asset('assets/images/logo-new.png') }}",
      "@@id": "{{ url('/') }}",
      "url": "{{ url('/') }}",
      "telephone": "+97145892555",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Dubai",
        "addressLocality": "Dubai",
        "addressCountry": "AE"
      },
      "geo": {
        "@@type": "GeoCoordinates",
        "latitude": 25.2048,
        "longitude": 55.2708
      },
      "openingHoursSpecification": {
        "@@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday"
        ],
        "opens": "08:00",
        "closes": "18:00"
      },
      "sameAs": [
        "https://www.facebook.com/scafmos",
        "https://www.linkedin.com/company/scafmos"
      ]
    }
    </script>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Assets -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app-premium.css') }}">
    @vite(['resources/js/app.js'])

    @stack('styles')
</head>
<body class="@yield('body_class')">

    <!-- 🖱️ Premium UI Elements -->
    <div class="scroll-progress"></div>
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>

    <!-- Header -->
    <x-header />

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- Floating Quick Actions -->
    <x-floating-cta />

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/advanced-ui.js') }}"></script>
    <script src="{{ asset('assets/js/form-handler.js') }}"></script>

    <!-- 🚀 Premium Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cursor = document.querySelector('.custom-cursor');
            const cursorDot = document.querySelector('.custom-cursor-dot');
            const progress = document.querySelector('.scroll-progress');

            // 🖱️ Cursor Logic
            document.addEventListener('mousemove', (e) => {
                cursor.style.left = e.clientX + 'px';
                cursor.style.top = e.clientY + 'px';
                cursorDot.style.left = e.clientX + 'px';
                cursorDot.style.top = e.clientY + 'px';
            });

            document.addEventListener('mousedown', () => cursor.style.transform = 'translate(-50%, -50%) scale(0.8)');
            document.addEventListener('mouseup', () => cursor.style.transform = 'translate(-50%, -50%) scale(1)');

            // 🖱️ Hover Logic
            const interactables = document.querySelectorAll('a, button, .service-card, .stat-card');
            interactables.forEach(el => {
                el.addEventListener('mouseenter', () => cursor.classList.add('active'));
                el.addEventListener('mouseleave', () => cursor.classList.remove('active'));
            });

            // 📜 Scroll Progress
            window.addEventListener('scroll', () => {
                const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolled = (winScroll / height) * 100;
                progress.style.width = scrolled + "%";
            });

            // 👁️ Reveal on Scroll
            const observerOptions = { threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('[data-reveal]').forEach(el => observer.observe(el));
        });
    </script>

    @stack('scripts')
</body>
</html>

