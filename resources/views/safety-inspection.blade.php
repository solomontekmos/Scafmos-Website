@extends('layouts.app')

@section('title', 'Scaffolding Safety Inspection Services - Scafmos Scaffolding')
@section('body_class', 'service-page-modern')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/safety-inspection.css') }}">
@endpush

@section('content')
<section class="service-modern-hero-wrap">
    <div class="container">
        <div class="service-modern-hero">
            <div class="service-modern-hero-overlay"></div>

            <div class="service-modern-hero-content">
                <h1>Scaffolding Safety Inspection Services In Dubai</h1>
            </div>

            <img src="{{ asset('assets/images/safety-banner.png') }}" alt="Scaffolding Safety Inspection Services In Dubai">
        </div>
    </div>
</section>

<section class="service-modern-main reveal fade-bottom">
    <div class="container">
        <div class="service-modern-grid">

            <aside class="service-modern-sidebar">
                <a href="{{ url('/design-engineering') }}" class="service-side-link {{ Request::is('design-engineering') ? 'active' : '' }}">Design And Engineering Services</a>
                <a href="{{ url('/installation-dismantling') }}" class="service-side-link {{ Request::is('installation-dismantling') ? 'active' : '' }}">Scaffolding Installation And Dismantling</a>
                <a href="{{ url('/rental') }}" class="service-side-link {{ Request::is('rental') ? 'active' : '' }}">Scaffolding Rental Service</a>
                <a href="{{ url('/safety-inspection') }}" class="service-side-link {{ Request::is('safety-inspection') ? 'active' : '' }}">Scaffolding Safety Inspection Services</a>
            </aside>

            <div class="service-modern-content">

                <div class="service-modern-heading safety-heading-only reveal fade-left">
                    <h2>Scaffolding Safety Inspection Services</h2>
                </div>

                <div class="service-modern-text-card reveal fade-bottom">
                    <p>
                        Working with scaffolding demands a high level of responsibility and adherence to safety protocols. We are committed to maintaining the highest safety standards, ensuring that every structure is installed and used in full compliance with regulations.
                    </p>

                    <p>
                        We provide comprehensive scaffolding safety inspection services supported by a highly skilled and experienced team. Our specialists conduct on-site assessments to ensure that all erected scaffolding structures comply with industry standards and safety regulations.
                    </p>
                    <p>
                        Our services include load testing, verification of design drawings, and detailed structural calculations to confirm that the foundation and installation are properly executed. We also review certification and compliance documentation to ensure that every aspect of the scaffolding system meets required safety benchmarks.
                    </p>
                    <p>
                        Safety remains our top priority in every project we undertake. Poor-quality materials or improper installation can lead to serious risks, including structural failure and workplace accidents. That is why we are committed to delivering reliable, high-quality scaffolding inspection services that protect both workers and project integrity.
                    </p>
                    <p>
                        Our scaffolding safety and inspection solutions cover:
                    </p>
                    <ul class="service-features-list">
                        <li>Comprehensive assessment of erected scaffolding systems</li>
                        <li>Structural load testing to ensure performance reliability</li>
                        <li>Technical verification of design specifications and engineering calculations</li>
                        <li>Issuance of safety certification for operational readiness</li>
                        <li>Quality assurance checks to confirm materials meet industry safety standards before installation</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>

    @include('components.contact-cta')
@endsection

