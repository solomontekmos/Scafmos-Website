<section class="process-section" data-reveal>
    <div class="container">
        <div class="section-heading text-center">
            <h2>Our Professional Process</h2>
            <p>From initial contact to final handover, we ensure every step is handled with precision and safety.</p>
        </div>

        <div class="timeline-wrap">
            <div class="timeline-line"></div>
            
            <div class="timeline-items">
                <!-- Step 1 -->
                <div class="timeline-item">
                    <div class="timeline-dot">1</div>
                    <div class="timeline-content">
                        <h3>Consultation</h3>
                        <p>Detailed site survey and understanding of specific project requirements.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="timeline-item">
                    <div class="timeline-dot">2</div>
                    <div class="timeline-content">
                        <h3>Design & Engineering</h3>
                        <p>Creation of technical blueprints and rigorous load-bearing calculations.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="timeline-item">
                    <div class="timeline-dot">3</div>
                    <div class="timeline-content">
                        <h3>Safe Installation</h3>
                        <p>Certified experts execute the assembly following strict UAE safety standards.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="timeline-item">
                    <div class="timeline-dot">4</div>
                    <div class="timeline-content">
                        <h3>Final Inspection</h3>
                        <p>Comprehensive safety checks and formal handover of the scaffolding structure.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .process-section {
        padding: 80px 0;
        background: #f1f5f9;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .timeline-wrap {
        position: relative;
        margin-top: 35px;
        padding-bottom: 20px;
    }

    .timeline-line {
        position: absolute;
        top: 25px;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(to right, #004b8d, #22b14c, #004b8d);
        background-size: 200% 100%;
        animation: gradientMove 5s linear infinite;
        z-index: 1;
        border-radius: 10px;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        100% { background-position: 200% 50%; }
    }

    .timeline-items {
        display: flex;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .timeline-item {
        flex: 1;
        text-align: center;
        padding: 0 15px;
    }

    .timeline-dot {
        width: 50px;
        height: 50px;
        background: #004b8d;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-weight: 700;
        font-size: 20px;
        border: 4px solid #fff;
        box-shadow: 0 10px 25px rgba(0, 75, 141, 0.2);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .timeline-item:hover .timeline-dot {
        transform: scale(1.2) rotate(10deg);
        background: #22b14c;
        box-shadow: 0 15px 30px rgba(34, 177, 76, 0.3);
    }

    .timeline-content h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 12px;
        color: #1e293b;
    }

    .timeline-content p {
        font-size: 15px;
        color: #64748b;
        line-height: 1.6;
    }

    @media (max-width: 991px) {
        .timeline-items {
            flex-direction: column;
            gap: 40px;
        }

        .timeline-line {
            display: none;
        }

        .timeline-item {
            text-align: left;
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .timeline-dot {
            margin: 0;
            flex-shrink: 0;
        }
    }
</style>

