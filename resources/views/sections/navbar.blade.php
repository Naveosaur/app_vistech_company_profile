<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 py-4 px-6 lg:px-12">
    <div class="max-w-7xl mx-auto flex items-center justify-between">

        {{-- Logo --}}
        <a href="#" class="nav-logo flex items-center gap-2 opacity-0">
            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-brand-indigo to-brand-cyan flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <span class="font-heading font-bold text-xl text-white">
                Visio<span class="text-brand-cyan">Techno</span>
            </span>
        </a>

        {{-- Desktop Nav --}}
        <ul class="hidden lg:flex items-center gap-8" id="nav-links">
            @foreach([['#about','About'],['#services','Services'],['#portfolio','Portfolio'],['#testimonials','Clients']] as $link)
            <li class="nav-item opacity-0">
                <a href="{{ $link[0] }}"
                   class="text-sm font-medium text-gray-300 hover:text-brand-cyan transition-colors duration-200 relative group">
                    {{ $link[1] }}
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-brand-cyan transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            @endforeach
            <li class="nav-item opacity-0">
                <a href="#contact" id="nav-cta"
                   class="magnetic-btn px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors duration-200 inline-block"
                   style="background:#00AEEF; color:#0D0D1A;"
                   onmouseover="this.style.background='#ffffff';"
                   onmouseout="this.style.background='#00AEEF';">
                    Get Started
                </a>
            </li>
        </ul>

        {{-- Mobile Hamburger --}}
        <button id="menu-toggle" class="lg:hidden flex flex-col gap-1.5 p-2" aria-label="Toggle menu">
            <span class="hamburger-line w-6 h-0.5 bg-white transition-all duration-300 block"></span>
            <span class="hamburger-line w-6 h-0.5 bg-white transition-all duration-300 block"></span>
            <span class="hamburger-line w-6 h-0.5 bg-white transition-all duration-300 block"></span>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="lg:hidden overflow-hidden max-h-0 transition-all duration-500">
        <div class="pt-4 pb-6 px-6 flex flex-col gap-4 border-t border-white/10 mt-4">
            @foreach([['#about','About'],['#services','Services'],['#portfolio','Portfolio'],['#testimonials','Clients'],['#contact','Contact']] as $link)
            <a href="{{ $link[0] }}" class="mobile-nav-link text-gray-300 hover:text-brand-cyan transition-colors duration-200 font-medium">
                {{ $link[1] }}
            </a>
            @endforeach
        </div>
    </div>
</nav>

@push('scripts')
<script>
(function() {
    const navbar  = document.getElementById('navbar');
    const navCta  = document.getElementById('nav-cta');
    const menuBtn = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');
    let menuOpen = false;

    // Navbar scroll behavior
    ScrollTrigger.create({
        start: 'top -80',
        onEnter: () => {
            navbar.classList.add('bg-dark-bg/90', 'backdrop-blur-xl', 'border-b', 'border-white/10', 'shadow-xl');
            navbar.classList.remove('py-4');
            navbar.classList.add('py-2');
        },
        onLeaveBack: () => {
            navbar.classList.remove('bg-dark-bg/90', 'backdrop-blur-xl', 'border-b', 'border-white/10', 'shadow-xl');
            navbar.classList.remove('py-2');
            navbar.classList.add('py-4');
        },
    });

    // Magnetic CTA
    if (navCta) {
        navCta.addEventListener('mousemove', (e) => {
            const rect = navCta.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            gsap.to(navCta, { x: x * 0.3, y: y * 0.3, duration: 0.3, ease: 'power2.out' });
        });
        navCta.addEventListener('mouseleave', () => {
            gsap.to(navCta, { x: 0, y: 0, duration: 0.5, ease: 'elastic.out(1, 0.3)' });
        });
    }

    // Mobile menu toggle
    menuBtn.addEventListener('click', () => {
        menuOpen = !menuOpen;
        mobileMenu.style.maxHeight = menuOpen ? mobileMenu.scrollHeight + 'px' : '0';
        const lines = menuBtn.querySelectorAll('.hamburger-line');
        if (menuOpen) {
            gsap.to(lines[0], { rotation: 45, y: 6, duration: 0.3 });
            gsap.to(lines[1], { opacity: 0, duration: 0.3 });
            gsap.to(lines[2], { rotation: -45, y: -6, duration: 0.3 });
        } else {
            gsap.to(lines, { rotation: 0, y: 0, opacity: 1, duration: 0.3 });
        }
    });

    // Close mobile menu on link click
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            menuOpen = false;
            mobileMenu.style.maxHeight = '0';
            const lines = menuBtn.querySelectorAll('.hamburger-line');
            gsap.to(lines, { rotation: 0, y: 0, opacity: 1, duration: 0.3 });
        });
    });

    // Page load navbar animation
    gsap.timeline({ delay: 0.1 })
        .to('.nav-logo', { opacity: 1, y: 0, duration: 0.5, ease: 'power3.out' })
        .to('.nav-item', { opacity: 1, y: 0, stagger: 0.08, duration: 0.4, ease: 'power3.out' }, '-=0.3');
})();
</script>
@endpush
