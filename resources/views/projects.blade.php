@extends('layouts.app')

@section('title', 'Our Projects - Scafmos Scaffolding')
@section('body_class', 'projects-page-modern')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/projects.css') }}">
    <style>
        .lightbox-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 35, 66, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            transition: 0.3s ease;
            cursor: pointer;
        }
        .lightbox-overlay.active {
            opacity: 1;
        }
        .lightbox-overlay img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 8px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            transform: scale(0.9);
            transition: 0.3s ease;
        }
        .lightbox-overlay.active img {
            transform: scale(1);
        }
    </style>
@endpush

@section('content')
<section class="projects-hero-wrap">
    <div class="container">
        <div class="projects-hero">
            <div class="projects-hero-overlay"></div>

            <div class="projects-hero-content">
                <h1>Our Projects</h1>
                <p>
                    Executing scaffolding solutions across key developments with consistent quality, safety, and operational excellence.
                </p>
            </div>

            <img src="{{ asset('assets/images/project-hero.png') }}" alt="Projects Hero" fetchpriority="high">
        </div>
    </div>
</section>

<section class="projects-intro-section reveal fade-bottom">
    <div class="container">
        <div class="projects-intro-grid">
            <div class="projects-intro-left">
                <span class="section-eyebrow">WITH AN EXPERTISE IN SCAFFOLDING PRODUCTS & SERVICES FOR OVER A DECADE,</span>
                <h2>Scafmos Scaffolding Engineering Co. LLC has successfully executed projects across a wide range of construction sectors in Dubai and throughout the UAE.</h2>
                <p>
                    Our project portfolio reflects technical capability, safe execution and strong
                    coordination across commercial, industrial and high-rise developments.
                </p>
            </div>

            <div class="projects-intro-right">
                <div class="projects-intro-card">
                    <p>
                        From intricate access challenges to large-scale internal and external scaffolding solutions, our team delivers dependable systems designed to suit specific project requirements and timelines.
                    </p>
                    <p>
                        The projects showcased below highlight a selection of our completed and ongoing work, demonstrating the depth of our experience across the industry.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="projects-gallery-section">
    <div class="container">

        <div class="projects-grid">
            @for ($i = 1; $i <= 15; $i++)
            <div class="project-card reveal zoom-in">
                <a href="{{ asset('assets/images/project-' . $i . '.png') }}" class="project-lightbox">
                    <div class="project-image-wrap">
                        <img src="{{ asset('assets/images/project-' . $i . '.png') }}" alt="Project {{ $i }}" loading="lazy" decoding="async">
                    </div>
                </a>
            </div>
            @endfor
        </div>
    </div>
</section>

<section class="contact-cta-section reveal fade-bottom">
    <div class="container">
        <div class="contact-cta-grid">

            <div class="contact-form-box">
                <h2>Get In Touch</h2>

                <form action="{{ route('send.email') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_type" value="projects">
                    <input type="text" name="website" style="display:none !important" tabindex="-1" autocomplete="off">
                    <div class="form-group">
                        <label for="project_name" class="visually-hidden">Name</label>
                        <input type="text" id="project_name" name="name" placeholder="Name*" required aria-required="true">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="project_email" class="visually-hidden">Email</label>
                            <input type="email" id="project_email" name="email" placeholder="Email">
                        </div>
                        <div class="form-group">
                            <label for="project_phone" class="visually-hidden">Phone</label>
                            <input type="text" id="project_phone" name="phone" placeholder="Phone">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="project_message" class="visually-hidden">Message</label>
                        <textarea id="project_message" name="message" placeholder="Additional Details"></textarea>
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

@push('scripts')
<script>
document.querySelectorAll('.project-lightbox').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();

        const imgSrc = this.getAttribute('href');

        const overlay = document.createElement('div');
        overlay.classList.add('lightbox-overlay');

        const img = document.createElement('img');
        img.src = imgSrc;

        overlay.appendChild(img);
        document.body.appendChild(overlay);

        setTimeout(() => overlay.classList.add('active'), 10);

        overlay.addEventListener('click', () => {
            overlay.classList.remove('active');
            setTimeout(() => overlay.remove(), 300);
        });
    });
});
</script>
@endpush

