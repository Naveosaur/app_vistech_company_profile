<section id="portfolio" class="py-24 lg:py-32 bg-dark-bg">

    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        {{-- Section Header --}}
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 text-brand-cyan text-sm font-semibold tracking-widest uppercase mb-4">
                <div class="w-8 h-px bg-brand-cyan"></div>
                Our Work
                <div class="w-8 h-px bg-brand-cyan"></div>
            </div>
            <h2 class="section-title font-heading font-black text-4xl lg:text-5xl text-white mb-4">
                Featured Projects
            </h2>
            <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                Hasil nyata yang telah kami wujudkan untuk klien di berbagai industri.
            </p>
        </div>

        {{-- Filter Buttons --}}
        <div class="flex flex-wrap gap-3 justify-center mb-12" id="portfolio-filters">
            <button data-filter="all"
                    class="filter-btn active px-5 py-2 rounded-full text-sm font-medium border transition-all duration-200"
                    style="background:#00AEEF; color:#0D0D1A; border-color:#00AEEF;">
                All Projects
            </button>
            @foreach($categories as $cat)
            <button data-filter="{{ $cat }}"
                    class="filter-btn px-5 py-2 rounded-full text-sm font-medium border transition-all duration-200"
                    style="color:#D1D5DB; border-color:rgba(255,255,255,0.2);">
                {{ $cat }}
            </button>
            @endforeach
        </div>

        {{-- Projects Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6" id="projects-grid">
            @foreach($projects as $project)
            <div class="project-item rounded-2xl overflow-hidden bg-surface-dark border border-white/5 group cursor-pointer"
                 data-category="{{ $project->category }}">

                {{-- Image --}}
                <div class="relative overflow-hidden h-52">
                    <img src="{{ $project->image }}"
                         alt="{{ $project->title }}"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                         loading="lazy">

                    {{-- Overlay --}}
                    <div class="project-overlay absolute inset-0 bg-gradient-to-t from-dark-bg via-dark-bg/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400 flex flex-col justify-end p-5">
                        @if($project->link && $project->link !== '#')
                        <a href="{{ $project->link }}" target="_blank" rel="noopener"
                           class="w-10 h-10 rounded-full bg-brand-cyan flex items-center justify-center ml-auto mb-3 hover:bg-white transition-colors">
                            <svg class="w-4 h-4 text-dark-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold px-3 py-1 rounded-full
                            @switch($project->category)
                                @case('AI')     bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 @break
                                @case('Cloud')  bg-sky-500/15 text-sky-400 border border-sky-500/30 @break
                                @case('Mobile') bg-amber-500/15 text-amber-400 border border-amber-500/30 @break
                                @default        bg-brand-indigo/20 text-brand-cyan border border-brand-indigo/40
                            @endswitch
                        ">{{ $project->category }}</span>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-white mb-2 group-hover:text-brand-cyan transition-colors duration-200">
                        {{ $project->title }}
                    </h3>
                    <p class="text-gray-400 text-sm leading-relaxed line-clamp-2">{{ $project->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // Batch reveal projects
    ScrollTrigger.batch('.project-item', {
        onEnter: batch => gsap.from(batch, {
            opacity: 0, y: 50, stagger: 0.1, duration: 0.6, ease: 'power3.out'
        }),
        once: true,
        start: 'top 85%',
    });

    // Project overlay: title slides up
    document.querySelectorAll('.project-item').forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.from(card.querySelector('.project-overlay'), { y: 20, duration: 0.3, ease: 'power2.out' });
        });
    });

    // Filter logic
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => {
                b.classList.remove('active');
                b.style.background = '';
                b.style.color = '#D1D5DB';
                b.style.borderColor = 'rgba(255,255,255,0.2)';
            });
            btn.classList.add('active');
            btn.style.background = '#00AEEF';
            btn.style.color = '#0D0D1A';
            btn.style.borderColor = '#00AEEF';

            const filter = btn.dataset.filter;
            const items  = document.querySelectorAll('.project-item');

            gsap.to(items, {
                opacity: 0, scale: 0.95, duration: 0.2, stagger: 0.04,
                onComplete: () => {
                    items.forEach(item => {
                        item.style.display = (filter === 'all' || item.dataset.category === filter) ? '' : 'none';
                    });
                    const visible = document.querySelectorAll('.project-item:not([style*="none"])');
                    gsap.to(visible, { opacity: 1, scale: 1, duration: 0.35, stagger: 0.06, ease: 'power2.out' });
                }
            });
        });
    });
})();
</script>
@endpush
