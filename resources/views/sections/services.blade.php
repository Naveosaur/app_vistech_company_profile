<section id="services" class="relative py-24 lg:py-32 bg-dark-bg overflow-hidden circuit-bg">

    {{-- Glow blobs --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-1 bg-gradient-to-r from-transparent via-brand-cyan to-transparent opacity-50"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 text-brand-cyan text-sm font-semibold tracking-widest uppercase mb-4">
                <div class="w-8 h-px bg-brand-cyan"></div>
                What We Do
                <div class="w-8 h-px bg-brand-cyan"></div>
            </div>
            <h2 class="section-title font-heading font-black text-4xl lg:text-5xl text-white mb-4">
                Our Services
            </h2>
            <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                Solusi teknologi komprehensif untuk mengakselerasi pertumbuhan bisnis Anda di era digital.
            </p>
        </div>

        {{-- Services Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $i => $service)
            <div data-aos="fade-up"
                 data-aos-delay="{{ $i * 100 }}"
                 class="service-card group relative p-7 rounded-2xl bg-surface-dark border border-white/5 hover:border-brand-cyan/50 transition-all duration-300 cursor-pointer overflow-hidden">

                {{-- Hover glow background --}}
                <div class="absolute inset-0 bg-gradient-to-br from-brand-cyan/0 to-brand-indigo/0 group-hover:from-brand-cyan/5 group-hover:to-brand-indigo/10 transition-all duration-500 rounded-2xl"></div>

                {{-- Icon --}}
                <div class="service-icon relative w-14 h-14 mb-6 rounded-xl bg-brand-indigo/20 border border-brand-indigo/40 group-hover:border-brand-cyan/60 flex items-center justify-center transition-all duration-300">
                    <img src="https://api.iconify.design/heroicons/{{ $service->icon }}.svg?color=%2300AEEF&width=28&height=28"
                         alt="{{ $service->title }}"
                         class="w-7 h-7 transition-transform duration-300 group-hover:scale-110"
                         loading="lazy">
                </div>

                {{-- Content --}}
                <h3 class="font-heading font-bold text-xl text-white mb-3 group-hover:text-brand-cyan transition-colors duration-200">
                    {{ $service->title }}
                </h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    {{ $service->description }}
                </p>


                {{-- Bottom border glow --}}
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-brand-cyan to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // Service card lift on hover (GSAP complement to CSS)
    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.to(card, { y: -8, duration: 0.3, ease: 'power2.out' });
            gsap.to(card.querySelector('.service-icon'), { scale: 1.1, duration: 0.3, ease: 'back.out(1.5)' });
        });
        card.addEventListener('mouseleave', () => {
            gsap.to(card, { y: 0, duration: 0.4, ease: 'power2.inOut' });
            gsap.to(card.querySelector('.service-icon'), { scale: 1, duration: 0.3 });
        });
    });
})();
</script>
@endpush
