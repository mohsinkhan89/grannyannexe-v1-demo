@extends('frontend.layouts.master')

@section('title', '9.2m x 3.5m Contemporary Granny Annexe')

@section('metas')
    @php($socialImage = \App\Support\Seo::asset('frontend/assets/testimonials/bournemouth-aerial.jpg'))
    <meta name="description" content="Explore this beautifully designed 32.2m² bespoke granny annexe with contemporary composite cladding, a fitted kitchen and modern shower room.">
@endsection

@section('content')
    <section class="anx-story-detail-hero">
        <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/testimonials/bournemouth-aerial.jpg'), false, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/testimonials/bournemouth-aerial.jpg') }}" alt="Aerial view of the 9.2m x 3.5m contemporary granny annexe" class="anx-story-detail-hero__image">
        <div class="anx-story-detail-hero__overlay"></div>
        <div class="container bs-container-1 anx-story-detail-hero__content">
            <span class="anx-eyebrow anx-eyebrow--light">Real client experience</span>
            <h1>9.2m x 3.5m Contemporary Granny Annexe</h1>
            <p>Explore this beautifully designed 32m² bespoke granny annexe, combining stylish composite cladding, an EPDM flat roof with skylight, anthracite windows, aluminium French doors, a fitted kitchen and modern shower room.</p>
            <button type="button" class="anx-story-detail__play js-anx-story" data-video="https://www.youtube.com/embed/16wnYRjph90?autoplay=1&amp;rel=0"><span><i class="fa-solid fa-play"></i></span> Watch the client story</button>
        </div>
    </section>

    <section class="anx-story-detail-main">
        <div class="container bs-container-2">
            <div class="anx-story-detail-main__grid">
                <div class="anx-story-detail-main__copy">
                    <h5 class="bs-subtitle-4"><span class="text">Stylish compact garden living</span><span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span></h5>
                    <h2 class="bs-sec-title-4">A beautifully designed garden annexe combining comfort, style and practicality</h2>
                    <p>This stunning 9.2m x 3.5m steel frame granny annexe demonstrates how a thoughtfully designed garden annexe can provide comfortable, practical accommodation without requiring an exceptionally large garden.</p>
                    <p>With an external footprint of approximately 32m², this bespoke garden annexe combines modern styling with carefully considered interior features, offering an attractive solution for homeowners exploring additional family accommodation.</p>
                    <div class="anx-story-detail__snapshot">
                        <article><i class="fa-solid fa-ruler-combined"></i><div><small>Build size</small><strong>9.2m x 3.5m</strong><span>Approximately 32.2m²</span></div></article>
                        <article><i class="fa-solid fa-sterling-sign"></i><div><small>Approximate value</small><strong>£80,725</strong><span>Bespoke garden annexe</span></div></article>
                        <article><i class="fa-solid fa-house"></i><div><small>Project type</small><strong>Steel frame</strong><span>Contemporary annexe</span></div></article>
                    </div>
                </div>
                <aside class="anx-story-detail__quote">
                    <div class="anx-story-detail__quote-mark"><i class="fa-solid fa-quote-left"></i></div>
                    <blockquote>Thoughtful design can maximise comfort and practicality within a compact garden space.</blockquote>
                    <div class="anx-story-detail__reviewer"><span class="anx-story-detail__stars" aria-label="5 out of 5 stars">★★★★★</span><strong>Contemporary garden living</strong><small>Client handover</small></div>
                </aside>
            </div>
        </div>
    </section>

    <section class="anx-story-specs">
        <div class="container bs-container-2">
            <h5 class="bs-subtitle-4"><span class="text">Project specification</span><span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span></h5>
            <div class="anx-story-specs__heading"><h2 class="bs-sec-title-4">Key features of this contemporary garden annexe</h2><p class="bs-p-4">A carefully considered specification that makes everyday living comfortable within a compact footprint.</p></div>
            <div class="anx-story-specs__grid">
                <article><span>01</span><div><h3>Dimensions</h3><p>9.2m x 3.5m, providing approximately 32.2m² of external footprint.</p></div></article>
                <article><span>02</span><div><h3>Foundations</h3><p>Ground screw foundations, offering an efficient alternative to traditional concrete foundations.</p></div></article>
                <article><span>03</span><div><h3>Roofing</h3><p>Contemporary EPDM flat roofing system with a 1m x 1m skylight.</p></div></article>
                <article><span>04</span><div><h3>External finishes</h3><p>Low-maintenance composite cladding to the front and side elevations, complemented by steel panelling to the rear.</p></div></article>
                <article><span>05</span><div><h3>Doors and windows</h3><p>1.5m aluminium French doors, a separate glazed entrance door and anthracite A+ rated UPVC windows.</p></div></article>
                <article><span>06</span><div><h3>Kitchen</h3><p>Eight-unit fitted kitchen incorporating a sink, hob, oven and extractor.</p></div></article>
                <article><span>07</span><div><h3>Bathroom</h3><p>Fully equipped shower room featuring a toilet, shower, basin and practical shower wall panels.</p></div></article>
                <article><span>08</span><div><h3>Insulation and heating</h3><p>100mm Rockwool acoustic and thermal insulation within the walls and floor, with electric smart panel heating.</p></div></article>
                <article><span>09</span><div><h3>Interior finishes</h3><p>Plastered walls finished in white, creating a bright and neutral interior.</p></div></article>
                <article><span>10</span><div><h3>Lighting and electrical</h3><p>10 internal LED lights, five brushed steel double sockets and smoke alarms.</p></div></article>
                <article><span>11</span><div><h3>External details and warranty</h3><p>Black square-profile guttering, entrance steps and a 10-year structural warranty.</p></div></article>
            </div>
        </div>
    </section>

    <section class="anx-story-living">
        <div class="container bs-container-2">
            <div class="anx-story-living__number">32.2<span>m²</span></div>
            <div class="anx-story-living__copy">
                <span class="anx-eyebrow">Contemporary low-maintenance design</span>
                <h2>Modern exterior finishes with a bright, welcoming interior</h2>
                <p>The combination of wood-effect composite cladding, anthracite windows and a flat roof creates a streamlined appearance while minimising the maintenance traditionally associated with timber-clad garden buildings.</p>
                <p>Aluminium French doors encourage a natural connection with the surrounding outdoor space, while the roof skylight introduces additional daylight and helps the compact accommodation feel bright and open.</p>
            </div>
        </div>
    </section>

    <section class="anx-story-detail-main anx-story-detail-main--feature-pair" style="--feature-pair-image: url('{{ url('frontend/assets/testimonials/bournemouth-aerial.jpg') }}');">
        <div class="container bs-container-2">
            <div class="anx-story-detail-main__grid">
                <div class="anx-story-detail-main__copy">
                    <span class="anx-eyebrow">Comfortable everyday accommodation</span>
                    <h2 class="bs-sec-title-4">Compact in size and highly functional</h2>
                    <p>A fitted kitchen provides practical cooking facilities, while the dedicated shower room offers privacy and convenience. Electric panel heating, insulated walls and flooring, and modern double-glazed windows contribute towards a comfortable internal environment throughout the seasons.</p>
                    <p>The result is a compact yet highly functional granny annexe that demonstrates the possibilities of bespoke garden accommodation.</p>
                </div>
                <div class="anx-story-detail-main__copy">
                    <span class="anx-eyebrow">Multi-generational living</span>
                    <h2 class="bs-sec-title-4">A practical solution for bringing family closer</h2>
                    <p>For homeowners considering a small granny annexe or one-bedroom garden annexe, this project shows how additional living space can be created within an existing residential garden.</p>
                    <p>With careful design, even a relatively compact garden can accommodate a high-quality annexe featuring kitchen facilities, a bathroom and comfortable living space, subject to the property's layout and applicable planning requirements.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="anx-story-detail-video">
        <div class="container bs-container-2">
            <div class="anx-story-detail-video__heading"><span class="anx-eyebrow">Client handover</span><h2>See how thoughtful design brings the project together</h2><p>Join Matt as he walks through this completed contemporary garden annexe with our clients, exploring the finished accommodation and highlighting the craftsmanship, finishes and practical features of this bespoke garden building.</p></div>
            <button type="button" class="anx-story-detail-video__frame js-anx-story" data-video="https://www.youtube.com/embed/16wnYRjph90?autoplay=1&amp;rel=0" aria-label="Play the 9.2m x 3.5m contemporary annexe story"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/testimonials/bournemouth-aerial.jpg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/testimonials/bournemouth-aerial.jpg') }}" alt="Aerial view of the contemporary granny annexe client handover"><span><i class="fa-solid fa-play"></i></span></button>
        </div>
    </section>

    <section class="anx-story-detail-cta">
        <div class="container bs-container-2">
            <div><span class="anx-eyebrow anx-eyebrow--light">Start your own story</span><h2>Could an annexe transform life for your family?</h2><p>Talk to our friendly team about your garden, your ideas and the people you want to bring closer.</p></div>
            <a href="{{ route('contact') }}" class="bs-btn-1 onhover-border"><span class="text">PLAN YOUR ANNEXE</span><span class="shape"></span></a>
        </div>
    </section>

    <div class="anx-story-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Client experience video"><button class="anx-story-modal__backdrop js-anx-story-close" type="button" aria-label="Close video"></button><div class="anx-story-modal__panel"><button class="anx-story-modal__close js-anx-story-close" type="button" aria-label="Close video"><i class="fa-solid fa-xmark"></i></button><iframe src="about:blank" title="Contemporary granny annexe video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></div></div>
@endsection

@push('anxExperienceScripts')
<script>
document.addEventListener('click', function (event) {
    const modal = document.querySelector('.anx-story-modal'); const trigger = event.target.closest('.js-anx-story');
    if (trigger && modal) { modal.querySelector('iframe').src = trigger.dataset.video; modal.classList.add('is-open'); modal.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
    if (event.target.closest('.js-anx-story-close') && modal) { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); modal.querySelector('iframe').src = 'about:blank'; document.body.style.overflow = ''; }
});
document.addEventListener('keydown', function (event) { if (event.key === 'Escape') { const close = document.querySelector('.anx-story-modal.is-open .js-anx-story-close'); if (close) close.click(); } });
</script>
@endpush
