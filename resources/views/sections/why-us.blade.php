<section id="why-us" class="py-24 lg:py-32 bg-[#0D0D1A]">

    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 text-[#2E2D8F] text-sm font-semibold tracking-widest uppercase mb-4">
                <div class="w-8 h-px bg-[#2E2D8F]"></div>
                Why Choose Us
                <div class="w-8 h-px bg-[#2E2D8F]"></div>
            </div>
            <h2 class="section-title font-heading font-black text-4xl lg:text-5xl text-white mb-4">
                The Visio Techno<br>
                <span class="text-[#2E2D8F]">Advantage</span>
            </h2>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg">
                Kami tidak hanya membangun teknologi — kami membangun kepercayaan dan hasil nyata.
            </p>
        </div>

        {{-- Feature Cards --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
            $features = [
                [
                    'icon'       => 'M13 10V3L4 14h7v7l9-11h-7z',
                    'icon_bg'    => 'bg-[#00AEEF]/10',
                    'icon_color' => 'text-[#00AEEF]',
                    'hover'      => 'group-hover:text-[#00AEEF]',
                    'title'      => 'Lightning Speed',
                    'desc'       => 'Delivery cepat tanpa kompromi kualitas. Sprint dua mingguan dengan demo progress nyata.',
                    'delay'      => 0,
                ],
                [
                    'icon'       => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                    'icon_bg'    => 'bg-[#2E2D8F]/10',
                    'icon_color' => 'text-[#2E2D8F]',
                    'hover'      => 'group-hover:text-[#2E2D8F]',
                    'title'      => 'Enterprise Security',
                    'desc'       => 'Keamanan berlapis dengan enkripsi end-to-end, audit reguler, dan compliance standar internasional.',
                    'delay'      => 100,
                ],
                [
                    'icon'       => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
                    'icon_bg'    => 'bg-[#00AEEF]/10',
                    'icon_color' => 'text-[#00AEEF]',
                    'hover'      => 'group-hover:text-[#00AEEF]',
                    'title'      => 'Infinite Scalability',
                    'desc'       => 'Arsitektur cloud-native yang tumbuh bersama bisnis Anda, dari startup hingga enterprise.',
                    'delay'      => 200,
                ],
                [
                    'icon'       => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z',
                    'icon_bg'    => 'bg-[#2E2D8F]/10',
                    'icon_color' => 'text-[#2E2D8F]',
                    'hover'      => 'group-hover:text-[#2E2D8F]',
                    'title'      => '24/7 Support',
                    'desc'       => 'Tim dedicated support siap membantu kapan saja. SLA 99.9% uptime guarantee.',
                    'delay'      => 300,
                ],
            ];
            @endphp

            @foreach($features as $feat)
            <div data-aos="fade-up"
                 data-aos-delay="{{ $feat['delay'] }}"
                 class="why-card group bg-[#1A1A2E] rounded-2xl p-7 shadow-lg hover:shadow-2xl transition-all duration-300 border border-white/5 hover:border-[#00AEEF]/30">

                {{-- Floating icon --}}
                <div class="w-14 h-14 mb-6 rounded-xl {{ $feat['icon_bg'] }} flex items-center justify-center why-icon">
                    <svg class="w-7 h-7 {{ $feat['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feat['icon'] }}"/>
                    </svg>
                </div>

                <h3 class="font-heading font-bold text-xl text-white mb-3 {{ $feat['hover'] }} transition-colors duration-200">
                    {{ $feat['title'] }}
                </h3>
                <p class="text-gray-400 text-sm leading-relaxed">{{ $feat['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Bottom CTA banner --}}
        <div data-aos="fade-up" data-aos-delay="200"
             class="mt-16 rounded-2xl bg-gradient-to-r from-[#2E2D8F] to-[#00AEEF] p-8 lg:p-12 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="font-heading font-black text-2xl lg:text-3xl text-white mb-2">
                    Siap Memulai Proyek Anda?
                </h3>
                <p class="text-white/80">Konsultasi gratis dengan tim ahli kami. Tidak ada komitmen, hanya solusi.</p>
            </div>
            <a href="#contact"
               class="flex-shrink-0 px-8 py-4 rounded-xl bg-white text-[#2E2D8F] font-bold hover:bg-[#0D0D1A] hover:text-white transition-all duration-200 whitespace-nowrap">
                Konsultasi Gratis
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // Floating icon animation + parallax
    document.querySelectorAll('.why-icon').forEach((icon, i) => {
        gsap.to(icon, {
            y: -8,
            duration: 2 + i * 0.3,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
            delay: i * 0.4,
        });
    });

    // Card tilt on hover
    document.querySelectorAll('.why-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left - r.width / 2) / (r.width / 2);
            const y = (e.clientY - r.top - r.height / 2) / (r.height / 2);
            gsap.to(card, { rotateX: -y * 5, rotateY: x * 5, transformPerspective: 700, duration: 0.4, ease: 'power2.out' });
        });
        card.addEventListener('mouseleave', () => {
            gsap.to(card, { rotateX: 0, rotateY: 0, duration: 0.5, ease: 'elastic.out(1, 0.4)' });
        });
    });

})();
</script>
@endpush
