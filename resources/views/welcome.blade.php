@extends('layouts.app')

@section('content')
    @include('sections.navbar')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.services')
    @include('sections.why-us')
    @include('sections.portfolio')
    {{-- @include('sections.team') --}}
    @include('sections.testimonials')
    @include('sections.contact')
    @include('sections.footer')
@endsection

@push('scripts')
<script>
(function() {
    // Section title ScrollTrigger reveals (global)
    gsap.utils.toArray('.section-title').forEach(el => {
        if (el.closest('#hero')) return;
        ScrollTrigger.create({
            trigger: el,
            start: 'top 95%',
            once: true,
            onEnter: () => {
                gsap.fromTo(el, { y: 40, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, ease: 'power3.out' });
            }
        });
    });
})();
</script>
@endpush
