<section id="testimonials" class="py-24 lg:py-32 bg-dark-bg overflow-hidden">

    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 text-brand-cyan text-sm font-semibold tracking-widest uppercase mb-4">
                <div class="w-8 h-px bg-brand-cyan"></div>
                Client Stories
                <div class="w-8 h-px bg-brand-cyan"></div>
            </div>
            <h2 class="section-title font-heading font-black text-4xl lg:text-5xl text-white mb-4" data-splitting>
                What Clients Say
            </h2>
            <p class="text-gray-400 max-w-xl mx-auto text-lg">
                Kepercayaan klien adalah aset terbesar kami.
            </p>
        </div>

        {{-- Swiper Carousel --}}
        <div class="testimonials-swiper swiper pb-14">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                <div class="swiper-slide" style="max-width: 500px;">
                    <div class="bg-surface-dark rounded-2xl p-8 border border-white/5 mx-3 h-full flex flex-col">

                        {{-- Stars --}}
                        <div class="flex gap-1 mb-4">
                            @for($s = 1; $s <= 5; $s++)
                            <svg class="w-5 h-5 {{ $s <= $t->rating ? 'text-amber-400' : 'text-gray-600' }}"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            @endfor
                        </div>

                        {{-- Quote --}}
                        <blockquote class="text-gray-300 text-base leading-relaxed mb-6 flex-grow italic">
                            "{{ $t->quote }}"
                        </blockquote>

                        {{-- Client --}}
                        <div class="flex items-center gap-4 pt-4 border-t border-white/10">
                            @if($t->photo_url)
                            <img src="{{ str_starts_with($t->photo_url, 'http') ? $t->photo_url : asset('storage/' . $t->photo_url) }}"
                                 alt="{{ $t->client_name }}"
                                 class="w-12 h-12 rounded-full object-cover ring-2 ring-brand-indigo/50"
                                 loading="lazy">
                            @else
                            <div class="w-12 h-12 rounded-full bg-brand-indigo/30 flex items-center justify-center text-brand-cyan font-bold">
                                {{ substr($t->client_name, 0, 1) }}
                            </div>
                            @endif
                            <div>
                                <p class="font-semibold text-white text-sm">{{ $t->client_name }}</p>
                                <p class="text-brand-cyan text-xs">{{ $t->company }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="swiper-pagination testimonials-pagination mt-8"></div>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // Section title with Splitting chars
    gsap.from('#testimonials .section-title .char', {
        scrollTrigger: { trigger: '#testimonials .section-title', start: 'top 85%' },
        y: 40, opacity: 0, stagger: 0.04, duration: 0.7, ease: 'back.out(1.5)'
    });

    // Swiper
    const swiper = new Swiper('.testimonials-swiper', {
        effect:          'coverflow',
        grabCursor:      true,
        centeredSlides:  true,
        slidesPerView:   'auto',
        loop:            true,
        coverflowEffect: {
            rotate:       30,
            stretch:      0,
            depth:        120,
            modifier:     1,
            slideShadows: false,
        },
        autoplay: {
            delay:                3500,
            disableOnInteraction: false,
            pauseOnMouseEnter:    true,
        },
        pagination: {
            el:        '.testimonials-pagination',
            clickable: true,
        },
    });
})();
</script>
@endpush
