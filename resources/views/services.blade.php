@extends('layouts.app')

@section('title', 'Our Scaffolding Services - Scafmos Scaffolding')
@section('body_class', 'service-page-modern')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/design-engineering.css') }}">
    <style>
        /* Specific tweaks for the overview page */
        .services-overview-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        @media (max-width: 991px) {
            .services-overview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <section class="service-modern-hero-wrap">
        <div class="container">
            <div class="service-modern-hero">
                <div class="service-modern-hero-overlay"></div>

                <div class="service-modern-hero-content">
                    <h1>Our Scaffolding Services</h1>
                    <p>Comprehensive solutions tailored to your construction needs.</p>
                </div>

                <img src="{{ asset('assets/images/hero-scaffolding.png') }}" alt="Our Services">
            </div>
        </div>
    </section>

    <section class="service-modern-main reveal fade-bottom">
        <div class="container">
            <div class="service-modern-heading" style="text-align: center; margin-bottom: 50px;">
                <h2>Premium Scaffolding Solutions</h2>
                <p style="max-width: 800px; margin: 20px auto 0; color: #64748b; font-size: 18px;">
                    We provide a comprehensive range of scaffolding and formwork services tailored to meet the rigorous demands of the UAE construction industry.
                </p>
            </div>

            <div class="services-overview-grid">
                <!-- Service 1 -->
                <article class="service-card reveal fade-left">
                    <div class="service-image">
                        <img src="{{ asset('assets/images/service-design.png') }}" alt="Design And Engineering Services">
                    </div>
                    <div class="service-content">
                        <h3>Design And Engineering Services</h3>
                        <p>
                            We assist in creating adaptable designs aligned with local compliance standards, turning
                            engineering models into executable solutions.
                        </p>
                        <a href="{{ url('/design-engineering') }}" class="read-more">Learn More &rarr;</a>
                    </div>
                </article>

                <!-- Service 2 -->
                <article class="service-card reveal fade-right">
                    <div class="service-image">
                        <img src="{{ asset('assets/images/service-installation.png') }}" alt="Scaffolding Installation and Dismantling">
                    </div>
                    <div class="service-content">
                        <h3>Installation And Dismantling</h3>
                        <p>
                            Professional and safe installation and dismantling services by certified teams, ensuring timely execution and safety.
                        </p>
                        <a href="{{ url('/installation-dismantling') }}" class="read-more">Learn More &rarr;</a>
                    </div>
                </article>

                <!-- Service 3 -->
                <article class="service-card reveal fade-left">
                    <div class="service-image">
                        <img src="{{ asset('assets/images/service-rental.png') }}" alt="Scaffolding Rental Services">
                    </div>
                    <div class="service-content">
                        <h3>Scaffolding Rental Services</h3>
                        <p>
                            Dependable scaffolding rental services ensuring quality performance, operational efficiency, and value-driven pricing.
                        </p>
                        <a href="{{ url('/rental') }}" class="read-more">Learn More &rarr;</a>
                    </div>
                </article>

                <!-- Service 4 -->
                <article class="service-card reveal fade-right">
                    <div class="service-image">
                        <img src="{{ asset('assets/images/service-safety.png') }}" alt="Scaffolding Safety Inspection">
                    </div>
                    <div class="service-content">
                        <h3>Safety Inspection Services</h3>
                        <p>
                            Comprehensive safety inspections to ensure all scaffolding structures comply with strict safety standards and regulations.
                        </p>
                        <a href="{{ url('/safety-inspection') }}" class="read-more">Learn More &rarr;</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <x-process-timeline />

    @include('components.contact-cta')

@endsection

