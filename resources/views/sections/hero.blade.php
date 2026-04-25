@php
    $slide = $heroSlides->first();
    $typedWords = $slide?->typed_words ?? ['IT Solutions', 'Cloud Systems', 'AI & ML', 'Mobile Apps'];
    $headline   = $slide?->headline ?? 'We Build Digital Excellence';
    $subline    = $slide?->subheadline ?? 'Specialists in';
    $ctaText    = $slide?->cta_text ?? 'Explore Our Work';
    $ctaUrl     = $slide?->cta_url ?? '#portfolio';
@endphp

<section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-dark-bg">

    {{-- Three.js WebGL canvas (behind everything) --}}
    <canvas id="hero-canvas" class="absolute inset-0 w-full h-full z-0"></canvas>

    {{-- Gradient overlay for readability --}}
    <div class="absolute inset-0 z-[1] bg-gradient-to-b from-dark-bg/30 via-transparent to-dark-bg/80 pointer-events-none"></div>

    {{-- Hero Content --}}
    <div class="relative z-10 text-center px-6 max-w-5xl mx-auto pt-20">

        {{-- Eyebrow --}}
        <div class="hero-eyebrow inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-brand-cyan/40 bg-brand-cyan/5 text-brand-cyan text-sm font-medium mb-8 opacity-0">
            <span class="w-2 h-2 rounded-full bg-brand-cyan animate-pulse inline-block"></span>
            Visio Techno — IT Solutions Partner
        </div>

        {{-- Headline with Splitting.js --}}
        <h1 data-splitting
            class="font-heading font-black text-5xl sm:text-6xl lg:text-7xl xl:text-8xl leading-[1.05] mb-6 text-white overflow-hidden">
            {!! $headline !!}
        </h1>

        {{-- Typed.js subheadline --}}
        <p class="hero-typed text-xl sm:text-2xl text-gray-300 mb-10 opacity-0">
            {{ $subline }}
            <span id="typed-hero" class="text-brand-cyan font-semibold"></span>
        </p>

        {{-- CTA Buttons --}}
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ $ctaUrl }}"
               class="hero-cta magnetic-btn inline-block px-8 py-4 rounded-xl bg-brand-cyan text-dark-bg font-bold text-sm tracking-wide hover:bg-white transition-colors duration-200 opacity-0">
                {{ $ctaText }}
            </a>
            <a href="#about"
               class="hero-cta magnetic-btn inline-block px-8 py-4 rounded-xl border border-brand-indigo text-white font-semibold text-sm hover:border-brand-cyan hover:text-brand-cyan transition-colors duration-200 opacity-0">
                Learn More
            </a>
        </div>

        {{-- Scroll Indicator --}}
        <div class="scroll-indicator absolute bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-0">
            <span class="text-xs text-gray-500 tracking-widest uppercase">Scroll</span>
            <div class="w-px h-12 bg-gradient-to-b from-brand-cyan to-transparent animate-pulse"></div>
            <svg class="w-4 h-4 text-brand-cyan animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // ===== THREE.JS HERO SCENE =====
    const canvas   = document.getElementById('hero-canvas');
    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setClearColor(0x0D0D1A, 1);

    const W = canvas.clientWidth, H = canvas.clientHeight;
    renderer.setSize(W, H);

    const scene  = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, W / H, 0.1, 1000);
    camera.position.z = 6;

    // Particle system
    const PARTICLE_COUNT = 2500;
    const positions = new Float32Array(PARTICLE_COUNT * 3);
    const colors    = new Float32Array(PARTICLE_COUNT * 3);
    const c1 = new THREE.Color(0x2E2D8F); // brand-indigo
    const c2 = new THREE.Color(0x00AEEF); // brand-cyan

    for (let i = 0; i < PARTICLE_COUNT; i++) {
        positions[i * 3]     = (Math.random() - 0.5) * 22;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 22;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 22;
        const c = i % 2 === 0 ? c1 : c2;
        colors[i * 3]     = c.r;
        colors[i * 3 + 1] = c.g;
        colors[i * 3 + 2] = c.b;
    }
    const pGeo = new THREE.BufferGeometry();
    pGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    pGeo.setAttribute('color',    new THREE.BufferAttribute(colors, 3));
    const pMat = new THREE.PointsMaterial({
        size:         0.035,
        vertexColors: true,
        transparent:  true,
        opacity:      0.75,
        sizeAttenuation: true,
    });
    scene.add(new THREE.Points(pGeo, pMat));

    // Wireframe icosahedra
    const icoDefs = [
        { scale: 1.4, pos: [-3.5, 1.5, -4],  speed: 0.004 },
        { scale: 0.9, pos: [3.5,  -1.2, -3], speed: 0.007 },
        { scale: 0.5, pos: [1.2,  2.5,  -5], speed: 0.003 },
    ];
    const icosahedra = icoDefs.map(({ scale, pos, speed }) => {
        const mesh = new THREE.Mesh(
            new THREE.IcosahedronGeometry(scale, 1),
            new THREE.MeshBasicMaterial({ color: 0x2E2D8F, wireframe: true, transparent: true, opacity: 0.25 })
        );
        mesh.position.set(...pos);
        mesh.userData.speed = speed;
        scene.add(mesh);
        return mesh;
    });

    // Mouse parallax
    let mouseX = 0, mouseY = 0;
    document.addEventListener('mousemove', (e) => {
        mouseX = (e.clientX / window.innerWidth  - 0.5) * 0.6;
        mouseY = (e.clientY / window.innerHeight - 0.5) * 0.4;
    });

    // Animate
    let frameId;
    function animateHero() {
        frameId = requestAnimationFrame(animateHero);
        const t = Date.now() * 0.001;

        // Drift particles
        pGeo.attributes.position.array.forEach((_, idx) => {
            if (idx % 3 === 1) {
                pGeo.attributes.position.array[idx] += Math.sin(t + idx) * 0.0003;
            }
        });
        pGeo.attributes.position.needsUpdate = true;

        // Rotate icosahedra
        icosahedra.forEach((ico, i) => {
            ico.rotation.x += ico.userData.speed;
            ico.rotation.y += ico.userData.speed * 1.3;
        });

        // Camera parallax
        gsap.to(camera.rotation, { x: -mouseY * 0.3, y: mouseX * 0.3, duration: 2, ease: 'power1.out', overwrite: true });

        renderer.render(scene, camera);
    }
    animateHero();

    // Responsive resize
    const resizeHero = () => {
        const w = canvas.parentElement.clientWidth;
        const h = canvas.parentElement.clientHeight;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };
    window.addEventListener('resize', resizeHero);
    resizeHero();

    // ===== GSAP PAGE LOAD TIMELINE =====
    const tl = gsap.timeline({ delay: 0.3 });
    tl
        .to('.hero-eyebrow', { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out' })
        .from('[data-splitting] .char', {
            y: 80, opacity: 0, stagger: 0.025, duration: 0.8, ease: 'back.out(1.7)'
        }, '-=0.3')
        .to('.hero-typed',  { opacity: 1, duration: 0.5, ease: 'power2.out' }, '-=0.3')
        .to('.hero-cta',    { opacity: 1, y: 0, stagger: 0.12, duration: 0.5, ease: 'power3.out' }, '-=0.2')
        .to('.scroll-indicator', { opacity: 1, duration: 0.6 }, '-=0.1');

    // ===== TYPED.JS =====
    const typedWords = @json($typedWords);
    new Typed('#typed-hero', {
        strings:    typedWords,
        typeSpeed:  55,
        backSpeed:  35,
        loop:       true,
        backDelay:  1800,
        startDelay: 1200,
    });

    // Magnetic buttons in hero
    document.querySelectorAll('.hero-cta.magnetic-btn').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const r = btn.getBoundingClientRect();
            gsap.to(btn, { x: (e.clientX - r.left - r.width/2) * 0.3, y: (e.clientY - r.top - r.height/2) * 0.3, duration: 0.3 });
        });
        btn.addEventListener('mouseleave', () => gsap.to(btn, { x: 0, y: 0, duration: 0.5, ease: 'elastic.out(1,0.3)' }));
    });
})();
</script>
@endpush
