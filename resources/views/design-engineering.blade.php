@extends('layouts.app')

@section('title', 'Design And Engineering Services - Scafmos Scaffolding')
@section('body_class', 'service-page-modern')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/design-engineering.css') }}">
@endpush

@section('content')
    <section class="service-modern-hero-wrap">
        <div class="container">
            <div class="service-modern-hero">
                <div class="service-modern-hero-overlay"></div>

                <div class="service-modern-hero-content">
                    <h1>Design And Engineering Services</h1>
                    <p>Aluminium And Steel Scaffolding</p>
                </div>

                <img src="{{ asset('assets/images/design-banner.png') }}" alt="Design And Engineering Services">
            </div>
        </div>
    </section>

    <section class="service-modern-main reveal fade-bottom">
        <div class="container">
            <div class="service-modern-grid">

                <aside class="service-modern-sidebar">
                    <a href="{{ url('/design-engineering') }}"
                        class="service-side-link {{ Request::is('design-engineering') ? 'active' : '' }}">Design And
                        Engineering Services</a>
                    <a href="{{ url('/installation-dismantling') }}"
                        class="service-side-link {{ Request::is('installation-dismantling') ? 'active' : '' }}">Scaffolding
                        Installation And Dismantling</a>
                    <a href="{{ url('/rental') }}"
                        class="service-side-link {{ Request::is('rental') ? 'active' : '' }}">Scaffolding Rental Service</a>
                    <a href="{{ url('/safety-inspection') }}"
                        class="service-side-link {{ Request::is('safety-inspection') ? 'active' : '' }}">Scaffolding Safety
                        Inspection Services</a>
                </aside>

                <div class="service-modern-content">

                    <div class="service-modern-top reveal fade-left">
                        <div class="service-modern-image-card">
                            <img src="{{ asset('assets/images/design-content.png') }}"
                                alt="Design And Engineering Services">
                        </div>

                        <div class="service-modern-heading">
                            <h2>Design And Engineering Services</h2>
                            <h4>Aluminium And Steel Scaffolding</h4>
                        </div>
                    </div>

                    <div class="service-modern-text-card reveal fade-bottom">
                        <h3>Aluminium Scaffolding Supplier In Dubai</h3>
                        <p>
                            Aluminium scaffolding plays a key role in modern construction, offering versatility, durability, and ease of use. Advances in materials and engineering have made it suitable for both complex and routine applications across indoor and outdoor environments. Its lightweight structure allows quick installation, improves accessibility, and enhances overall productivity on site.
                        </p>
                        <p>
                            These systems support faster project completion by reducing labour effort and shortening timelines. We supply advanced scaffolding solutions to leading construction companies in Dubai, ensuring reliability, safety, and high performance. As a trusted provider in the region, we deliver tailored solutions to meet diverse project needs.
                        </p>
                    </div>

                    <div class="service-modern-text-card reveal fade-bottom">
                        <h3>Advantages Of Aluminium Scaffolding</h3>
                        <p>
                            Aluminium scaffolding is widely preferred in construction for its strong yet lightweight performance, offering stability, safety, and ease of handling. It improves efficiency across a range of project requirements, from simple tasks to complex structures.
                        </p>
                        <p>
                            Advancements in system design and mobile towers have made aluminium scaffolding more cost-effective, enabling better use of materials and greater flexibility. Its resistance to corrosion and harsh environmental conditions makes it ideal for the UAE climate, requiring minimal maintenance. The lightweight structure reduces worker strain, limits wear and tear, and enhances productivity, ultimately supporting faster and more efficient project completion.
                        </p>
                    </div>

                    <div class="service-modern-text-card reveal fade-bottom">
                        <h3>Steel Scaffolding</h3>
                        <p>
                            Steel scaffolding systems are designed for strength, stability, and long-term reuse, making them reliable for various construction applications. With integrated safety features such as guardrails, platforms, and decking, they ensure a secure working environment.
                        </p>
                        <p>
                            For projects involving electrical work, insulation measures help reduce potential risks. Strict safety practices are essential, including routine inspections, checking for loose components, and ensuring proper use of protective equipment. In mobile units, elevation mechanisms must be regularly tested to maintain safe and efficient operation on site.
                        </p>
                    </div>

                    <div class="service-modern-text-card reveal fade-bottom">
                        <h3>Advantages Of Steel Scaffolding</h3>
                        <p>
                            Steel scaffolding is valued for its strength, stability, and performance in demanding conditions. It provides a secure platform capable of withstanding heavy winds, rainfall, and challenging site environments, making it ideal for large-scale and high-risk projects. Its durability and long-term usability ensure reliable performance over time.
                        </p>
                        <p>
                            Designed for efficient installation and dismantling, steel systems enhance productivity while maintaining strict safety standards. Its recyclable nature also supports sustainable construction practices. As a trusted scaffolding provider in the UAE, we deliver tailored solutions, combining technical expertise, innovation, and a strong commitment to quality and safety across all projects.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>
    @include('components.contact-cta')
@endsection


