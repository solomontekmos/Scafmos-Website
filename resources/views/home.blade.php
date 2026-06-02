@extends('layouts.app')

@section('title', 'Scafmos Scaffolding & Engineering Co. LLC')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/style-home.css') }}">
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-slider">
            <div class="hero-slide active">
                <img src="{{ asset('assets/images/hero-scaffolding.png') }}" alt="Scaffolding Industry"
                    fetchpriority="high">
                <div class="hero-overlay"></div>
                <div class="hero-content container">
                    <h1>Engineering Scaffolding Excellence</h1>
                    <p>Driven by precision and flexibility to support the ever-changing construction landscape.</p>
                    <a href="{{ url('/services') }}" class="btn btn-primary">Our Services</a>
                </div>
            </div>
        </div>

        <div class="slider-dots">
            <span class="dot active"></span>
            <span class="dot"></span>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" data-reveal>
        <div class="container">
            <div class="about-grid">
                <div class="about-left">
                    <p class="section-top-text">
                        With an expertise in Scaffolding Products & Services for over a decade,
                    </p>

                    <h2>
                        Scafmos Scaffolding And Engineering Co LLC Is One Of The Best Scaffolding Companies In Dubai
                    </h2>

                    <p class="small-note">
                        
                    </p>
                </div>

                <div class="about-right">
                    <p>
                        Since 2005, Scafmos Scaffolding Engineering Co LLC has been a trusted leader in the UAE
                        construction sector. We provide safe, efficient, and cost-effective scaffolding solutions
                        tailored to high-rise and complex environments.
                    </p>

                    <p>
                        Driven by innovation and a steadfast commitment to safety, we deliver engineering
                        excellence that meets the highest industry standards for every project we support.
                    </p>

                    <a href="{{ url('/projects') }}" class="btn btn-outline">View Projects</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" data-reveal>
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="stat-number">2005</div>
                    <div class="stat-label">Established</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-icon"><i class="fas fa-building"></i></div>
                    <div class="stat-label">Projects Done</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Safety Record</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-icon"><i class="fas fa-headset"></i></div>
                    <div class="stat-label">Expert Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Professional Process Timeline -->
    <x-process-timeline />

    <!-- Services Intro -->
    <section class="services-section" data-reveal>
        <div class="container">
            <div class="services-intro">
                <div class="services-heading">
                    <h2>
                        Delivering Reliable Scaffolding Solutions In Dubai For Diverse Access Requirements
                    </h2>
                </div>

                <div class="services-text">
                    <p>
                        Our proven track record and long-standing reputation have positioned us as a leading scaffolding
                        provider in the UAE. Built on years of experience and consistent performance, we are recognised for
                        delivering dependable and high-standard solutions.
                    </p>

                    <p>
                        Effective scaffolding systems are essential for safe and efficient access across all types of
                        projects. We offer a comprehensive range of services, including advanced scaffolding solutions,
                        strict safety compliance, and reliable rental options tailored to client requirements.
                    </p>

                    <a href="{{ url('/services') }}" class="btn btn-primary">Our Services</a>
                </div>
            </div>

            <!-- Service Cards -->
            <div class="service-cards">
                <article class="service-card reveal fade-left">
                    <div class="service-image">
                        <img src="{{ asset('assets/images/service-design.png') }}" alt="Design and Engineering Services"
                            loading="lazy" decoding="async">
                    </div>
                    <div class="service-content">
                        <h3>Design And Engineering Services</h3>
                        <p>
                            We assist in creating adaptable designs aligned with local compliance standards, turning
                            engineering models into executable solutions. Our accurate scaffolding material estimations
                            ensure efficient planning and seamless execution.
                        </p>
                        <a href="{{ url('/design-engineering') }}" class="read-more">Read More</a>
                    </div>
                </article>

                <article class="service-card reveal zoom-in">
                    <div class="service-image">
                        <img src="{{ asset('assets/images/service-installation.png') }}"
                            alt="Scaffolding Installation and Dismantling" loading="lazy" decoding="async">
                    </div>
                    <div class="service-content">
                        <h3>Scaffolding Installation & Dismantling</h3>
                        <p>
                            We deliver scaffolding installation and dismantling services for projects of all sizes, ensuring
                            timely execution without compromising on safety or quality. Our solutions are designed to be
                            efficient, reliable, and cost-effective.
                        </p>
                        <a href="{{ url('/installation-dismantling') }}" class="read-more">Read More</a>
                    </div>
                </article>

                <article class="service-card reveal fade-right">
                    <div class="service-image">
                        <img src="{{ asset('assets/images/service-rental.png') }}" alt="Scaffolding Rental Services"
                            loading="lazy" decoding="async">
                    </div>
                    <div class="service-content">
                        <h3>Scaffolding Rental Services</h3>
                        <p>
                            Scafmos Scaffolding offer dependable scaffolding rental services, ensuring quality performance,
                            operational efficiency, and value-driven pricing.
                        </p>
                        <a href="{{ url('/rental') }}" class="read-more">Read More</a>
                    </div>
                </article>
            </div>

            <div class="slider-dots service-dots">
                <span class="dot active"></span>
                <span class="dot"></span>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    @include('components.contact-cta')
@endsection