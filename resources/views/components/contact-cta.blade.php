<!-- resources/views/components/contact-cta.blade.php -->
<section class="contact-cta-section reveal fade-bottom">
    <div class="container">
        <div class="contact-cta-grid">
            <div class="contact-form-box">
                <h2>Request a Quote</h2>
                <form action="{{ route('send.email') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_type" value="service_inquiry">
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
                        <textarea name="message" placeholder="Project Details"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Submit Request</button>
                </form>
            </div>
            <div class="contact-cta-content">
                <h2>Need expert advice for your project?</h2>
                <p>Our engineering team is ready to assist you with the best scaffolding strategies.</p>
                <div class="contact-mini-boxes">
                    <div class="mini-contact-box">
                        <h4>Call Us:</h4>
                        <p>+971 4 5892 555</p>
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

