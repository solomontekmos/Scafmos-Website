<!-- resources/views/components/header.blade.php -->
<header class="site-header">
    <div class="container header-container">
        <div class="logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo-new.png') }}" alt="{{ config('app.name') }} Logo">
            </a>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ url('/about') }}" class="{{ Request::is('about') ? 'active' : '' }}">About Scafmos</a></li>

                <li class="has-dropdown">
                    <a href="{{ url('/services') }}" class="{{ Request::is('services') || Request::is('design-engineering') || Request::is('installation-dismantling') || Request::is('rental') || Request::is('safety-inspection') ? 'active' : '' }}">Our Service</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/design-engineering') }}">Design And Engineering</a></li>
                        <li><a href="{{ url('/installation-dismantling') }}">Installation & Dismantling</a></li>
                        <li><a href="{{ url('/rental') }}">Rental Services</a></li>
                        <li><a href="{{ url('/safety-inspection') }}">Safety Inspection</a></li>
                    </ul>
                </li>

                <li><a href="{{ url('/projects') }}" class="{{ Request::is('projects') ? 'active' : '' }}">Projects</a></li>

                <li class="has-dropdown">
                    <a href="javascript:void(0)" class="{{ Request::is('blog-*') ? 'active' : '' }}">Blogs</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/blog-advantages') }}">Advantages Of Using Scaffolding</a></li>
                        <li><a href="{{ url('/blog-selecting-scaffolding-companies') }}">Selecting A Scaffolding Companies</a></li>
                        <li><a href="{{ url('/blog-best-scaffolding-suppliers') }}">Best Suppliers</a></li>
                        <li><a href="{{ url('/blog-best-scaffolding-strategies') }}">Best Strategies</a></li>
                    </ul>
                </li>

                <li><a href="{{ url('/career') }}" class="{{ Request::is('career') ? 'active' : '' }}">Career</a></li>
                <li><a href="{{ url('/contact') }}" class="{{ Request::is('contact') ? 'active' : '' }}">Contact Us</a></li>
            </ul>
        </nav>

        <div class="header-actions" style="display: flex; align-items: center;">

            <div class="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</header>

