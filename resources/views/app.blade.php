<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scafmos Scaffolding</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('styles')
</head>
<body>

<!-- HEADER (ONE PLACE ONLY) -->
<header class="site-header">
    <div class="container header-container">

        <div class="logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo-new.png') }}" alt="Scafmos Scaffolding Logo">
            </a>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/about') }}">About Scafmos</a></li>

                <!-- SERVICES DROPDOWN -->
                <li class="has-dropdown">
                    <a href="javascript:void(0)">Our Service</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/design-engineering') }}">Design And Engineering</a></li>
                        <li><a href="{{ url('/installation-dismantling') }}">Installation & Dismantling</a></li>
                        <li><a href="{{ url('/rental') }}">Rental Services</a></li>
                        <li><a href="{{ url('/safety-inspection') }}">Safety Inspection</a></li>
                    </ul>
                </li>

                <li><a href="{{ url('/projects') }}">Projects</a></li>

                <!-- BLOG DROPDOWN -->
                <li class="has-dropdown">
                    <a href="javascript:void(0)">Blogs</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/blog-advantages') }}">Advantages Of Using Scaffolding</a></li>
                        <li><a href="{{ url('/blog-selecting-scaffolding-companies') }}">Selecting A Scaffolding Companies</a></li>
                        <li><a href="{{ url('/blog-best-scaffolding-suppliers') }}">Best Suppliers</a></li>
                        <li><a href="{{ url('/blog-best-scaffolding-strategies') }}">Best Strategies</a></li>
                    </ul>
                </li>

                <li><a href="{{ url('/career') }}">Career</a></li>
                <li><a href="{{ url('/contact') }}">Contact Us</a></li>
            </ul>
        </nav>

        <div class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>
</header>

<!-- PAGE CONTENT -->
@yield('content')

</body>
</html>

