@extends('layouts.app')

@section('title', 'Contact Us - Scafmos Scaffolding')
@section('body_class', 'contact-page-modern')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/contact.css') }}">
@endpush

@section('content')
<section class="contact-hero-wrap">
    <div class="container">
        <div class="contact-hero">
            <div class="contact-hero-overlay"></div>

            <div class="contact-hero-content">
                <h1>Contact Us</h1>
                <p>Get in touch with us for scaffolding services and engineering solutions.</p>
            </div>

            <img src="{{ asset('assets/images/contact-hero.png') }}" alt="Contact Us" fetchpriority="high">
        </div>
    </div>
</section>

<section class="contact-intro-section reveal fade-bottom">
    <div class="container">
        <div class="contact-intro-grid">
            <div class="contact-intro-left">
                <span class="section-eyebrow">WITH AN EXPERTISE IN SCAFFOLDING PRODUCTS & SERVICES FOR OVER A DECADE,</span>
                <h2>Get In Touch</h2>
                <p>
                    We are here to support your scaffolding requirements with dependable service,
                    technical guidance and practical engineering solutions across the UAE.
                </p>
            </div>

            <div class="contact-intro-right">
                <div class="contact-info-card">
                    <p>Scafmos Scaffolding building, Saih Shuaib 3, Dubai Industrial city, DUBAI UAE</p>
                    <p>sales@scafmos.ae</p>
                    <p>info@scafmos.ae</p>
                    <p>+971 4 5892555</p>
                    <p>+971 55 494 4321</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact-map-section reveal zoom-in">
    <div class="container">
        <div class="map-card">
            <iframe
                src="https://www.google.com/maps?q=Dubai%20Industrial%20City%20Dubai&output=embed"
                width="100%"
                height="420"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

@include('components.contact-cta')
@endsection


