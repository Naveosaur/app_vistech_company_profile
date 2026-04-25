<section id="about" class="relative py-24 lg:py-32 bg-surface-dark overflow-hidden" style="clip-path: polygon(0 4%, 100% 0, 100% 96%, 0 100%);">

    {{-- Background decorative blobs --}}
    <div class="absolute top-1/4 -left-32 w-64 h-64 rounded-full bg-brand-indigo/10 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 -right-32 w-64 h-64 rounded-full bg-brand-cyan/10 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- Left: Stats --}}
            <div id="stats" class="about-left">
                <div class="inline-flex items-center gap-2 text-brand-cyan text-sm font-semibold tracking-widest uppercase mb-4">
                    <div class="w-8 h-px bg-brand-cyan"></div>
                    Who We Are
                </div>
                <h2 class="section-title font-heading font-black text-4xl lg:text-5xl text-white mb-8 leading-tight">
                    8+ Years of<br>
                    <span class="text-brand-cyan">Digital Excellence</span>
                </h2>

                {{-- Stat counters grid --}}
                <div class="grid grid-cols-2 gap-6">
                    @php
                        $stats = [
                            ['key' => 'stat_years',    'label' => 'Years Experience', 'suffix' => '+', 'default' => 8],
                            ['key' => 'stat_projects', 'label' => 'Projects Done',    'suffix' => '+', 'default' => 350],
                            ['key' => 'stat_clients',  'label' => 'Happy Clients',    'suffix' => '+', 'default' => 180],
                            ['key' => 'stat_team',     'label' => 'Team Members',     'suffix' => '+', 'default' => 45],
                        ];
                    @endphp
                    @foreach($stats as $stat)
                    <div class="stat-card bg-dark-bg/50 rounded-2xl p-6 border border-white/5 hover:border-brand-cyan/30 transition-colors duration-300">
                        <div class="flex items-end gap-1 mb-1">
                            <span id="stat-{{ str_replace('stat_', '', $stat['key']) }}"
                                  data-count="{{ $settings[$stat['key']] ?? $stat['default'] }}"
                                  class="font-heading font-black text-4xl text-brand-cyan">0</span>
                            <span class="font-heading font-black text-2xl text-brand-cyan mb-0.5">{{ $stat['suffix'] }}</span>
                        </div>
                        <p class="text-gray-400 text-sm font-medium">{{ $stat['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Description --}}
            <div class="about-right">
                <div class="text-gray-300 text-lg leading-relaxed mb-10">
                    {!! $settings['about_text'] ?? '<p>Visio Techno adalah perusahaan teknologi informasi terdepan yang berdedikasi untuk mentransformasi bisnis Anda melalui solusi digital inovatif.</p>' !!}
                </div>

                <div class="space-y-4 mb-8">
                    @foreach(['Solusi teknologi yang terukur dan skalabel','Support 24/7 dan SLA yang terjamin'] as $feat)
                    <div class="flex items-center gap-3">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0"
                             style="background:rgba(0,174,239,0.2); border:1px solid #00AEEF;">
                            <svg class="w-3 h-3" style="color:#00AEEF;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-gray-300">{{ $feat }}</span>
                    </div>
                    @endforeach
                </div>

                <a href="#contact"
                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl text-white font-semibold transition-all duration-300"
                   style="background:#2E2D8F; border:1px solid #2E2D8F;"
                   onmouseover="this.style.background='#00AEEF';this.style.borderColor='#00AEEF';this.style.color='#0D0D1A';"
                   onmouseout="this.style.background='#2E2D8F';this.style.borderColor='#2E2D8F';this.style.color='white';">
                    Start a Project
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    // Slide in from sides
    gsap.from('.about-left', {
        scrollTrigger: { trigger: '#about', start: 'top 90%', toggleActions: 'play none none none' },
        x: -60, opacity: 0, duration: 0.9, ease: 'power3.out'
    });
    gsap.from('.about-right', {
        scrollTrigger: { trigger: '#about', start: 'top 90%', toggleActions: 'play none none none' },
        x: 60, opacity: 0, duration: 0.9, ease: 'power3.out', delay: 0.15
    });

    // CountUp.js triggered on scroll
    const statMap = {
        'years':    {{ $settings['stat_years']    ?? 8   }},
        'projects': {{ $settings['stat_projects'] ?? 350 }},
        'clients':  {{ $settings['stat_clients']  ?? 180 }},
        'team':     {{ $settings['stat_team']     ?? 45  }},
    };

    ScrollTrigger.create({
        trigger: '#stats',
        start: 'top 70%',
        once: true,
        onEnter: () => {
            Object.entries(statMap).forEach(([id, val]) => {
                const el = document.getElementById('stat-' + id);
                if (!el) return;
                const cu = new countUp.CountUp(el, val, {
                    duration: 2.5,
                    separator: ',',
                    useGrouping: true,
                });
                if (!cu.error) cu.start();
            });
        }
    });

})();
</script>
@endpush
