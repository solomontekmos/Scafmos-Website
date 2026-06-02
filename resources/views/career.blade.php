@extends('layouts.app')

@section('title', 'Career - Scafmos Scaffolding')
@section('body_class', 'career-page-modern')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/career.css') }}">
@endpush

@section('content')
<section class="career-hero-wrap">
    <div class="container">
        <div class="career-hero">

            <img src="{{ asset('assets/images/career-banner.png') }}" alt="Career">

            <div class="career-hero-overlay"></div>

            <div class="career-hero-content">
                <h1>Career</h1>
                <p>Explore Scafmos careers to unleash your talents and grow.</p>
            </div>

        </div>
    </div>
</section>

<section class="career-message-section reveal fade-bottom">
    <div class="container">
        <div class="career-message-grid">
            <div class="career-message-left">
                <span class="section-eyebrow">WITH AN EXPERTISE IN SCAFFOLDING PRODUCTS & SERVICES FOR OVER A DECADE,</span>
                <h2>Explore Scafmos Careers To Unleash Your Talents And Grow.</h2>
                <p>
                    Join a team committed to quality, safety, technical excellence and professional growth
                    across scaffolding products and engineering services in the UAE.
                </p>
            </div>

            <div class="career-message-right">
                <div class="career-message-card">
                    <p>
                        We welcome passionate individuals who are ready to contribute to challenging
                        projects and grow within a professional working environment.
                    </p>
                    <a href="mailto:info@scafmos.ae" class="career-email">info@scafmos.ae</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="service-contact-section reveal fade-bottom">
    <div class="container">
        <div class="contact-cta-grid">

            <div class="contact-form-box">
                <h2>Get In Touch</h2>

                <form action="{{ route('send.email') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_type" value="career">
                    <input type="text" name="website" style="display:none !important" tabindex="-1" autocomplete="off">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Name*" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email">
                        </div>
                        <div class="form-group">
                            <input type="text" name="phone" placeholder="Phone">
                        </div>
                    </div>

                    <div class="form-group">
                        <textarea name="message" placeholder="Additional Details"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">Submit Request</button>
                </form>

                <p class="form-note">We will get back to you within 24 hours.</p>
            </div>

            <div class="contact-cta-content">
                <h2>
                    Get in touch with us to know more about our Scaffolding Services and
                    Design and Engineering Solutions.
                </h2>

                <div class="contact-mini-boxes">
                    <div class="mini-contact-box">
                        <h4>Call Us:</h4>
                        <p>+971 4 5892 555</p>
                        <p>+971 55 494 4321</p>
                    </div>

                    <div class="mini-contact-box">
                        <h4>Email Us:</h4>
                        <p>sales@scafmos.ae</p>
                        <p>info@scafmos.ae</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

