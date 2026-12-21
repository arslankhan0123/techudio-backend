<footer class="site-footer">
    <img class="site-footer__glow site-footer__glow--logo" src="{{ asset('frontend/assets/images/footer-glow-a.png') }}" alt="" />
    <img class="site-footer__glow" src="{{ asset('frontend/assets/images/footer-glow-b.png') }}" alt="" />

    <div class="container-fluid container-narrow site-footer__inner">
        <div class="site-footer__brand">
            <p class="site-footer__managed">Managed by</p>
            <div class="site-footer__logo">
                <img src="{{ asset('frontend/assets/icons/footer-logo-mark.svg') }}" alt="" />
                <p>Techudio</p>
                <div class="pressed"></div>
            </div>
            {{-- Social icons hidden (uncomment to show again)
            <ul class="site-footer__socials">
                <li>
                    <a href="#" aria-label="YouTube"><img src="{{ asset('frontend/assets/icons/youtube.svg') }}" alt="" /></a>
                </li>
                <li>
                    <a href="#" aria-label="X"><img src="{{ asset('frontend/assets/icons/x-twitter.svg') }}" alt="" /></a>
                </li>
                <li>
                    <a href="#" aria-label="Discord"><img src="{{ asset('frontend/assets/icons/discord.svg') }}" alt="" /></a>
                </li>
                <li>
                    <a href="#" aria-label="Reddit"><img src="{{ asset('frontend/assets/icons/reddit.svg') }}" alt="" /></a>
                </li>
                <li>
                    <a href="#" aria-label="GitHub"><img src="{{ asset('frontend/assets/icons/github.svg') }}" alt="" /></a>
                </li>
                <li>
                    <a href="#" aria-label="Telegram"><img src="{{ asset('frontend/assets/icons/telegram.svg') }}" alt="" /></a>
                </li>
            </ul>
            --}}
            <p class="site-footer__copy">© 2026 Techudio. All rights reserved.</p>
        </div>

        <div class="site-footer__nav">
            <div class="site-footer__col site-footer__col--main">
                <p class="site-footer__heading site-footer__heading--bold">Techudio</p>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('home') }}#services">Our Services</a></li>
                    <li><a href="{{ route('home') }}#how-it-works">How it Works</a></li>
                    <!-- <li><a href="{{ route('home') }}#our-work">Our Work</a></li> -->
                </ul>
            </div>
            <div class="site-footer__col site-footer__col--connect">
                <p class="site-footer__heading">Quick Links</p>
                <ul>
                    <li><a href="{{ route('quote') }}">Get a Free Quote</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="site-footer__lang">
                <img src="{{ asset('frontend/assets/icons/globe.svg') }}" alt="" />
                <span>en</span>
                <img src="{{ asset('frontend/assets/icons/chevron-lang.svg') }}" alt="" />
            </div>
        </div>
    </div>
</footer>