<footer class="site-footer" id="footer">
    <div class="am-container">
        <div class="site-footer__grid">
            <div class="site-footer__about">
                <h2>About Aman</h2>
                <p>Aman connects you with qualified, bilingual experts from Syria and the Middle East through secure video therapy sessions.</p>
            </div>
            <div>
                <h2>Useful links</h2>
                <ul>
                    <li><a href="{{ url('Therapists') }}">Therapists</a></li>
                    <li><a href="{{ url('faqs') }}">Frequently asked questions</a></li>
                    <li><a href="{{ url('aboutus') }}">About us</a></li>
                    <li><a href="{{ url('aboutus') }}#contact">Contact us</a></li>
                </ul>
            </div>
        </div>
        <div class="site-footer__bottom">
            <p>Aman is not an emergency service. If you are in immediate danger, contact your local emergency services.</p>
            <p>&copy; {{ date('Y') }} Aman. All rights reserved.</p>
        </div>
    </div>
</footer>
