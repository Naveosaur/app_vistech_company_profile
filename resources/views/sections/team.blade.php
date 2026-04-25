<section id="team" class="py-24 lg:py-32 bg-surface-dark">

    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 text-brand-cyan text-sm font-semibold tracking-widest uppercase mb-4">
                <div class="w-8 h-px bg-brand-cyan"></div>
                Our Team
                <div class="w-8 h-px bg-brand-cyan"></div>
            </div>
            <h2 class="section-title font-heading font-black text-4xl lg:text-5xl text-white mb-4">
                The Minds Behind<br>
                <span class="text-brand-cyan">Visio Techno</span>
            </h2>
            <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                Tim multidisipliner yang bersemangat menghadirkan teknologi terbaik untuk bisnis Anda.
            </p>
        </div>

        {{-- Team Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($team as $i => $member)
            <div data-aos="zoom-in"
                 data-aos-delay="{{ $i * 100 }}"
                 class="team-card group text-center bg-dark-bg/50 rounded-2xl p-7 border border-white/5 hover:border-brand-cyan/30 transition-all duration-300 cursor-pointer">

                {{-- Photo --}}
                <div class="relative inline-block mb-5">
                    <div class="w-24 h-24 rounded-full overflow-hidden mx-auto ring-2 ring-brand-indigo/50 group-hover:ring-brand-cyan transition-all duration-300">
                        <img src="{{ $member->photo }}"
                             alt="{{ $member->name }}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                             loading="lazy">
                    </div>
                    {{-- Online indicator --}}
                    <div class="absolute bottom-0 right-0 w-4 h-4 rounded-full bg-emerald-500 border-2 border-dark-bg"></div>
                </div>

                {{-- Info --}}
                <h3 class="font-heading font-bold text-lg text-white mb-1 group-hover:text-brand-cyan transition-colors duration-200">
                    {{ $member->name }}
                </h3>
                <p class="text-brand-cyan text-sm font-medium mb-4">{{ $member->role }}</p>

                {{-- LinkedIn --}}
                @if($member->linkedin_url)
                <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-brand-indigo/20 hover:bg-brand-indigo text-brand-indigo hover:text-white border border-brand-indigo/40 transition-all duration-200">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // Section title
    gsap.from('#team .section-title', {
        scrollTrigger: { trigger: '#team .section-title', start: 'top 85%' },
        y: 40, opacity: 0, duration: 0.7
    });

    // Card tilt + lift on hover
    document.querySelectorAll('.team-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left - r.width / 2) / (r.width / 2);
            const y = (e.clientY - r.top - r.height / 2) / (r.height / 2);
            gsap.to(card, {
                rotateY: x * 12,
                rotateX: -y * 12,
                y: -12,
                transformPerspective: 600,
                duration: 0.4,
                ease: 'power2.out',
            });
        });
        card.addEventListener('mouseleave', () => {
            gsap.to(card, { rotateX: 0, rotateY: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.5)' });
        });
    });
})();
</script>
@endpush
