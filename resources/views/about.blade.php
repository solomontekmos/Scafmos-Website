@extends('layouts.app')

@section('title', 'About Scafmos Scaffolding')
@section('body_class', 'about-page-home-style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/about.css') }}">
    <style>
        /* only necessary fix for the quality section */
        .about-home-quality-list {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .about-home-quality-row {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 32px;
            align-items: center;
        }

        .about-home-quality-card {
            border-radius: 28px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }

        .about-home-quality-image img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .about-home-quality-caption {
            background: #004b8d;
            padding: 22px 18px;
            text-align: center;
        }

        .about-home-quality-caption h3 {
            margin: 0;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
        }

        .about-home-accordion-box {
            background: #ffffff;
            border-radius: 24px;
            padding: 30px 34px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        .about-home-accordion-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .about-home-accordion-title h3 {
            margin: 0;
        }

        .about-home-accordion-title span {
            color: #004b8d;
            font-size: 34px;
            font-weight: 700;
            line-height: 1;
        }

        @media (max-width: 991px) {
            .about-home-quality-row {
                grid-template-columns: 1fr;
                gap: 18px;
            }
        }

        /* team section fixes */
        .about-home-hero-wrap {
            padding-top: 0;
        }

        .about-home-team {
            padding: 80px 0;
            background: #f8fafc;
        }

        .about-home-team .section-heading h2 {
            font-size: 48px;
            font-weight: 700;
            color: #1a1a1a !important;
            margin-bottom: 40px;
            text-align: center;
        }

        .team-tabs {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 60px;
            flex-wrap: wrap;
        }

        .team-tab {
            padding: 14px 32px;
            border: 1px solid rgba(10, 35, 66, 0.1);
            background: #ffffff;
            color: #0a2342;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            letter-spacing: 0.2px;
        }

        .team-tab:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            border-color: #0a2342;
            color: #0a2342;
        }

        .team-tab.active {
            background: linear-gradient(135deg, #004b8d 0%, #00325e 100%);
            color: #ffffff;
            border: none;
            padding: 15px 33px;
            box-shadow: 0 10px 25px rgba(0, 75, 141, 0.25);
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .team-card {
            background: #0a2342;
            overflow: hidden;
            border-radius: 16px; /* Modern rounded corners */
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(10, 35, 66, 0.15);
        }

        .team-card.hidden {
            display: none;
            opacity: 0;
        }

        .team-image {
            width: 100%;
            height: 340px;
        }

        .team-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .team-info {
            padding: 24px 15px;
            text-align: center;
            color: #ffffff;
        }

        .team-info h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #ffffff !important;
        }

        .team-info p {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9) !important;
            margin-bottom: 12px;
            min-height: 40px;
            /* help alignment */
        }

        .team-info span {
            display: block;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7) !important;
        }

        @media (max-width: 1200px) {
            .team-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .team-grid {
                grid-template-columns: 1fr;
            }

            .team-tabs {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
@endpush

@section('content')
    <section class="about-home-hero-wrap">
        <div class="container">
            <div class="about-home-hero">
                <div class="about-home-hero-overlay"></div>

                <div class="about-home-hero-content">
                    <h1>Scaffolding Suppliers In Uae</h1>
                    <p>
                        Adapting to dynamic industry requirements while upholding distinctive quality standards.
                    </p>
                    <a href="{{ url('/services') }}" class="btn btn-primary">Our Services</a>
                </div>

                <img src="{{ asset('assets/images/about-banner.png') }}" alt="Scaffolding Suppliers In UAE">
            </div>
        </div>
    </section>

    <section class="about-home-intro reveal fade-bottom">
        <div class="container">
            <div class="about-home-intro-grid">

                <div class="about-home-intro-left">
                    <h2>Premier Scaffolding Supply And Contracting Services In Dubai, UAE</h2>

                    <p>
                        Scafmos Scaffolding Engineering Co. LLC, established in 2005 and strengthened in 2012, has grown into a trusted name in scaffolding manufacturing and supply across the UAE. As a leading contractor, we serve both commercial and industrial sectors with reliable, high-quality solutions. Our skilled team is committed to delivering safe, efficient, and consistently high standards of service.
                    </p>

                    <p>
                        We are a customer-focused organisation dedicated to transforming project requirements into practical solutions. By providing the right services and products at every stage, we help clients achieve their goals with confidence. Continuous improvement and innovation remain central to our growth.
                    </p>

                    <p>
                        Operating across the UAE, we offer comprehensive services including planning, design, erection, site support, and dismantling. This integrated approach ensures fast delivery and responsive support, even for urgent needs. We aim to build long-term relationships through quality service, proactive support, and cost-effective scaffolding solutions.
                    </p>

                    

                    <div class="about-home-info-card reveal fade-left">
                        <h3>Our Vision</h3>
                        <p>
                            To be recognised as a leading scaffolding solutions provider in the UAE, delivering safe,
                            precision-engineered systems that combine innovation, practicality, and cost efficiency. We are
                            committed to excellence and timely delivery in every project we undertake.
                        </p>
                    </div>

                    <div class="about-home-info-card reveal fade-left">
                        <h3>Our Mission</h3>
                        <p>
                            To provide dependable scaffolding and formwork solutions driven by precision engineering and
                            operational excellence. We are committed to delivering innovative and cost-effective services
                            that support client success and ensure sustainable business growth.
                        </p>
                    </div>
                </div>

                <div class="about-home-intro-right reveal fade-right">
                    <div class="about-home-service-card">
                        <h3>Our Core Service Areas Are:</h3>
                        <ul>
                            <li>Airports and sea ports.</li>
                            <li>Constructions and maintenance.</li>
                            <li>Ship maintenance and rebuilt.</li>
                            <li>Oil field services industries.</li>
                            <li>Industrial shut down, maintenance, constructions.</li>
                            <li>Advertisement industries support.</li>
                            <li>Civil constructions access and formwork support.</li>
                            <li>Domestic access and supports.</li>
                            <li>Outdoor events infrastructure.</li>
                            <li>Event services.</li>
                            <li>Interior and fit out companies.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="about-home-quality reveal fade-bottom">
        <div class="container">
            <div class="about-home-quality-list">

                <div class="about-home-quality-row reveal zoom-in">
                    <div class="about-home-quality-card">
                        <div class="about-home-quality-image">
                            <img src="{{ asset('assets/images/quality.png') }}" alt="Quality and HSE">
                        </div>
                        <div class="about-home-quality-caption">
                            <h3>Quality and HSE</h3>
                        </div>
                    </div>

                    <div class="about-home-accordion-box">
                        <div class="about-home-accordion-title">
                            <h3>Quality and HSE</h3>
                            <p>
                                We prioritize the highest standards of quality and safety in every aspect of our operations.
                                Our HSE protocols ensure a safe working environment, compliance with regulations, and
                                continuous improvement.
                            </p>
                            <!-- <span>+</span> -->
                        </div>
                    </div>
                </div>

                <div class="about-home-quality-row reveal zoom-in">
                    <div class="about-home-quality-card">
                        <div class="about-home-quality-image">
                            <img src="{{ asset('assets/images/inventory.png') }}" alt="Inventory">
                        </div>
                        <div class="about-home-quality-caption">
                            <h3>Inventory</h3>
                        </div>
                    </div>

                    <div class="about-home-accordion-box">
                        <div class="about-home-accordion-title">
                            <h3>Inventory</h3>
                            <p>
                                We maintain a large inventory of scaffolding and formwork materials, ensuring availability,
                                fast delivery, and the ability to meet projects of any scale.
                            </p>
                            <!-- <span>+</span> -->
                        </div>
                    </div>
                </div>

                <div class="about-home-quality-row reveal zoom-in">
                    <div class="about-home-quality-card">
                        <div class="about-home-quality-image">
                            <img src="{{ asset('assets/images/accreditations.png') }}" alt="Accreditations">
                        </div>
                        <div class="about-home-quality-caption">
                            <h3>Accreditations</h3>
                        </div>
                    </div>

                    <div class="about-home-accordion-box">
                        <div class="about-home-accordion-title">
                            <h3>Accreditations</h3>
                            <p>
                                We are accredited by recognized industry bodies, ensuring our services meet international
                                standards of quality, safety, and reliability.
                            </p>
                            <!-- <span>+</span> -->
                        </div>
                    </div>
                </div>

                <div class="about-home-quality-row reveal zoom-in">
                    <div class="about-home-quality-card">
                        <div class="about-home-quality-image">
                            <img src="{{ asset('assets/images/awards.png') }}" alt="Awards and Achievements">
                        </div>
                        <div class="about-home-quality-caption">
                            <h3>Awards and Achievements</h3>
                        </div>
                    </div>

                    <div class="about-home-accordion-box">
                        <div class="about-home-accordion-title">
                            <h3>Awards and Achievements</h3>
                            <p>
                                Our commitment to excellence has been recognized through numerous awards and achievements
                                in the scaffolding and engineering industry.
                            </p>
                            <!-- <span>+</span> -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="about-home-team reveal fade-bottom">
        <div class="container">
            <div class="section-heading text-center">
                <h2>Our Team</h2>
            </div>

            <div class="team-tabs">
                <button type="button" class="team-tab active" data-filter="design-engineering">Design & Engineering</button>
                <button type="button" class="team-tab" data-filter="admin-finance">Administration & Finance</button>
                <button type="button" class="team-tab" data-filter="procurement-logistics">Procurement & Logistics</button>
            </div>

            <div class="team-grid">
                <!-- Design & Engineering -->
                <div class="team-card" data-category="design-engineering">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-biju.png') }}" alt="Biju B Soumini">
                    </div>
                    <div class="team-info">
                        <h3>Biju B Soumini</h3>
                        <p>Managing Director (Technical Manager)</p>
                        <span>Mobile: +971 55461513</span>
                    </div>
                </div>

                <div class="team-card" data-category="design-engineering">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-aldrin.png') }}" alt="Aldrin Bautista">
                    </div>
                    <div class="team-info">
                        <h3>Aldrin Bautista</h3>
                        <p>Design Engineer</p>
                        <span>Mobile: +971 554103729</span>
                    </div>
                </div>
                <div class="team-card" data-category="design-engineering">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-biju.png') }}" alt="Biju B Soumini">
                    </div>
                    <div class="team-info">
                        <h3>Biju B Soumini</h3>
                        <p>Managing Director (Technical Manager)</p>
                        <span>Mobile: +971 55461513</span>
                    </div>
                </div>

                <div class="team-card" data-category="design-engineering">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-aldrin.png') }}" alt="Aldrin Bautista">
                    </div>
                    <div class="team-info">
                        <h3>Aldrin Bautista</h3>
                        <p>Design Engineer</p>
                        <span>Mobile: +971 554103729</span>
                    </div>
                </div>

                <!-- Administration & Finance -->
                <div class="team-card hidden" data-category="admin-finance">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-daisy.png') }}" alt="Daisy Santos">
                    </div>
                    <div class="team-info">
                        <h3>Daisy Santos</h3>
                        <p>Contract Engineer</p>
                        <span>Mobile: +971 550944321</span>
                    </div>
                </div>

                <div class="team-card hidden" data-category="admin-finance">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-sarah.png') }}" alt="Sarah Jenkins">
                    </div>
                    <div class="team-info">
                        <h3>Sarah Jenkins</h3>
                        <p>Finance Controller</p>
                        <span>Mobile: +971 55 123 4567</span>
                    </div>
                </div>

                <!-- Procurement & Logistics -->
                <div class="team-card hidden" data-category="procurement-logistics">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-harikrishnan.png') }}" alt="Harikrishnan S">
                    </div>
                    <div class="team-info">
                        <h3>Harikrishnan S</h3>
                        <p>Sr. Contract Engineer</p>
                        <span>Mobile: +971 52874374</span>
                    </div>
                </div>

                <div class="team-card hidden" data-category="procurement-logistics">
                    <div class="team-image">
                        <img src="{{ asset('assets/images/team-ahmed.png') }}" alt="Ahmed Khan">
                    </div>
                    <div class="team-info">
                        <h3>Ahmed Khan</h3>
                        <p>Procurement Manager</p>
                        <span>Mobile: +971 55 987 6543</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('.team-tab');
            const cards = document.querySelectorAll('.team-card');

            tabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    const filter = this.getAttribute('data-filter');

                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');

                    cards.forEach(card => {
                        if (card.getAttribute('data-category') === filter) {
                            card.classList.remove('hidden');
                            setTimeout(() => {
                                card.style.opacity = '1';
                            }, 10);
                        } else {
                            card.style.opacity = '0';
                            setTimeout(() => {
                                card.classList.add('hidden');
                            }, 300);
                        }
                    });
                });
            });
        });
    </script>
@endpush

