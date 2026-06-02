<!-- resources/views/components/footer.blade.php -->
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col footer-about">
            <div class="footer-logo">
                <img src="{{ asset('assets/images/logo-new.png') }}" alt="{{ config('app.name') }} Footer Logo">
            </div>

            <p>
                With extensive experience in scaffolding products and services, we operate as a Dubai Municipality
                approved contractor, delivering reliable solutions across the UAE market.
            </p>

            <a href="{{ url('/about') }}" class="footer-link">View More</a>
        </div>

        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/about') }}">About Us</a></li>
                <li><a href="{{ url('/services') }}">Our Services</a></li>
                <li><a href="{{ url('/projects') }}">Projects</a></li>
                <li><a href="{{ url('/career') }}">Career</a></li>
                <li><a href="{{ url('/contact') }}">Contacts</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Quick Contact</h3>
            <ul class="contact-info">
                <li>Scafmos Scaffolding Building, Saih Shuaib 3, Dubai Industrial City, Dubai, UAE.</li>
                <li>+971 4 5892555</li>
                <li>+971 55 494 4321</li>
                <li>sales@scafmos.ae</li>
                <li>info@scafmos.ae</li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }} And Engineering Co LLC. All Rights Reserved.</p>
        </div>
    </div>
</footer>

