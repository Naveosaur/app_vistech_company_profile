<section id="contact" class="relative py-24 lg:py-32 bg-surface-dark overflow-hidden">

    {{-- Three.js torus canvas --}}
    <canvas id="contact-canvas" class="absolute top-0 right-0 w-72 h-72 lg:w-96 lg:h-96 z-0 opacity-30 pointer-events-none"></canvas>

    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">

        {{-- Section Header --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 text-brand-cyan text-sm font-semibold tracking-widest uppercase mb-4">
                <div class="w-8 h-px bg-brand-cyan"></div>
                Get In Touch
                <div class="w-8 h-px bg-brand-cyan"></div>
            </div>
            <h2 class="section-title font-heading font-black text-4xl lg:text-5xl text-white mb-4">
                Let's Build Something<br>
                <span class="text-brand-cyan">Amazing Together</span>
            </h2>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-start">

            {{-- Left: Contact Info --}}
            <div class="contact-info">
                <p class="text-gray-300 text-lg leading-relaxed mb-8">
                    Siap memulai proyek Anda? Hubungi kami dan tim ahli kami akan merespons dalam 24 jam.
                </p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl bg-brand-indigo/20 border border-brand-indigo/40 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-brand-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-semibold mb-1">Address</p>
                            <p class="text-gray-400 text-sm whitespace-pre-line">{{ $settings['contact_address'] ?? 'Jakarta, Indonesia' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 rounded-xl bg-brand-indigo/20 border border-brand-indigo/40 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-brand-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-semibold mb-1">Email</p>
                            <a href="mailto:{{ $settings['contact_email'] ?? 'hello@visiotechno.id' }}"
                               class="text-brand-cyan hover:underline text-sm">
                                {{ $settings['contact_email'] ?? 'hello@visiotechno.id' }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 rounded-xl bg-brand-indigo/20 border border-brand-indigo/40 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-brand-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-semibold mb-1">Phone</p>
                            <a href="tel:{{ $settings['contact_phone'] ?? '' }}"
                               class="text-brand-cyan hover:underline text-sm">
                                {{ $settings['contact_phone'] ?? '+62 21 5555 8888' }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Social Icons --}}
                <div class="flex gap-3 mt-8">
                    @foreach([
                        ['linkedin_url', 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
                        ['github_url',   'M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12'],
                        ['twitter_url',  'M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z'],
                    ] as $social)
                    @if(!empty($settings[$social[0]]))
                    <a href="{{ $settings[$social[0]] }}" target="_blank" rel="noopener"
                       class="w-10 h-10 rounded-lg bg-brand-indigo/20 border border-brand-indigo/40 hover:bg-brand-cyan hover:border-brand-cyan flex items-center justify-center transition-all duration-200 group">
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-dark-bg transition-colors" fill="currentColor" viewBox="0 0 24 24">
                            <path d="{{ $social[1] }}"/>
                        </svg>
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>

            {{-- Right: Contact Form --}}
            <div class="contact-form-wrap">
                @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" id="contact-form" class="space-y-5">
                    @csrf

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="floating-label-group">
                            <input type="text" name="name" id="inp-name" placeholder=" "
                                   value="{{ old('name') }}"
                                   class="floating-input w-full bg-dark-bg/70 border border-white/10 rounded-xl px-4 pt-5 pb-2 text-white text-sm focus:outline-none focus:border-brand-cyan transition-colors duration-200 @error('name') border-red-500 @enderror"
                                   required>
                            <label for="inp-name" class="floating-label">Full Name *</label>
                            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="floating-label-group">
                            <input type="email" name="email" id="inp-email" placeholder=" "
                                   value="{{ old('email') }}"
                                   class="floating-input w-full bg-dark-bg/70 border border-white/10 rounded-xl px-4 pt-5 pb-2 text-white text-sm focus:outline-none focus:border-brand-cyan transition-colors duration-200 @error('email') border-red-500 @enderror"
                                   required>
                            <label for="inp-email" class="floating-label">Email Address *</label>
                            @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="floating-label-group">
                            <input type="tel" name="phone" id="inp-phone" placeholder=" "
                                   value="{{ old('phone') }}"
                                   class="floating-input w-full bg-dark-bg/70 border border-white/10 rounded-xl px-4 pt-5 pb-2 text-white text-sm focus:outline-none focus:border-brand-cyan transition-colors duration-200">
                            <label for="inp-phone" class="floating-label">Phone Number</label>
                        </div>

                        <div class="floating-label-group">
                            <select name="service" id="inp-service"
                                    class="floating-input w-full bg-dark-bg/70 border border-white/10 rounded-xl px-4 pt-5 pb-2 text-white text-sm focus:outline-none focus:border-brand-cyan transition-colors duration-200 appearance-none">
                                <option value="" disabled selected></option>
                                @foreach($services as $svc)
                                <option value="{{ $svc->title }}" {{ old('service') === $svc->title ? 'selected' : '' }}>
                                    {{ $svc->title }}
                                </option>
                                @endforeach
                            </select>
                            <label for="inp-service" class="floating-label">Service Needed</label>
                        </div>
                    </div>

                    <div class="floating-label-group">
                        <textarea name="message" id="inp-message" placeholder=" " rows="4"
                                  class="floating-input w-full bg-dark-bg/70 border border-white/10 rounded-xl px-4 pt-5 pb-2 text-white text-sm focus:outline-none focus:border-brand-cyan transition-colors duration-200 resize-none @error('message') border-red-500 @enderror"
                                  required>{{ old('message') }}</textarea>
                        <label for="inp-message" class="floating-label">Your Message *</label>
                        @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" id="submit-btn"
                            class="magnetic-btn w-full py-4 rounded-xl bg-gradient-to-r from-brand-indigo to-brand-cyan text-white font-bold text-sm tracking-wide hover:opacity-90 transition-opacity duration-200 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // ===== THREE.JS CONTACT TORUS =====
    const cCanvas   = document.getElementById('contact-canvas');
    const cRenderer = new THREE.WebGLRenderer({ canvas: cCanvas, alpha: true, antialias: true });
    cRenderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    cRenderer.setClearColor(0x000000, 0);

    const cW = cCanvas.clientWidth, cH = cCanvas.clientHeight;
    cRenderer.setSize(cW, cH);

    const cScene  = new THREE.Scene();
    const cCamera = new THREE.PerspectiveCamera(50, cW / cH, 0.1, 100);
    cCamera.position.z = 4;

    const torusKnot = new THREE.Mesh(
        new THREE.TorusKnotGeometry(1, 0.3, 128, 16),
        new THREE.MeshBasicMaterial({ color: 0x00AEEF, wireframe: true, transparent: true, opacity: 0.5 })
    );
    cScene.add(torusKnot);

    function animateTorus() {
        requestAnimationFrame(animateTorus);
        torusKnot.rotation.x += 0.004;
        torusKnot.rotation.y += 0.007;
        cRenderer.render(cScene, cCamera);
    }
    animateTorus();

    // ===== GSAP: Form fields slide in =====
    gsap.from('.contact-info', {
        scrollTrigger: { trigger: '#contact', start: 'top 75%' },
        x: -50, opacity: 0, duration: 0.9, ease: 'power3.out'
    });
    gsap.from('.contact-form-wrap', {
        scrollTrigger: { trigger: '#contact', start: 'top 75%' },
        x: 50, opacity: 0, duration: 0.9, ease: 'power3.out', delay: 0.15
    });

    // Section title
    gsap.from('#contact .section-title', {
        scrollTrigger: { trigger: '#contact .section-title', start: 'top 85%' },
        y: 40, opacity: 0, duration: 0.7
    });

    // Magnetic submit
    const submitBtn = document.getElementById('submit-btn');
    if (submitBtn) {
        submitBtn.addEventListener('mousemove', (e) => {
            const r = submitBtn.getBoundingClientRect();
            gsap.to(submitBtn, {
                x: (e.clientX - r.left - r.width / 2) * 0.2,
                y: (e.clientY - r.top - r.height / 2) * 0.2,
                duration: 0.3
            });
        });
        submitBtn.addEventListener('mouseleave', () => {
            gsap.to(submitBtn, { x: 0, y: 0, duration: 0.5, ease: 'elastic.out(1, 0.3)' });
        });
    }
})();
</script>
@endpush
