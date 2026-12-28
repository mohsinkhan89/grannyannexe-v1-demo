@extends('frontend.layouts.master')

@section('title', '12m x 6m Steel Frame Garden Annexe')

@section('metas')
    @php($socialImage = \App\Support\Seo::asset('frontend/assets/testimonials/birmingham-12x6-annexe.jpg'))
    <meta name="description" content="Explore this 12m x 6m bespoke steel-frame garden annexe, including its contemporary finishes, full specification and client handover.">
@endsection

@section('content')
    <section class="anx-story-detail-hero">
        <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/testimonials/birmingham-12x6-annexe.jpg'), false, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/testimonials/birmingham-12x6-annexe.jpg') }}" alt="12m x 6m luxury steel frame granny annexe" class="anx-story-detail-hero__image">
        <div class="anx-story-detail-hero__overlay"></div>
        <div class="container bs-container-1 anx-story-detail-hero__content">
            <span class="anx-eyebrow anx-eyebrow--light">Real client experience</span>
            <h1>12m x 6m Luxury <br> Granny Annexe</h1>
            <p>Discover this stunning 72m² bespoke luxury garden annexe, finished with contemporary composite cladding, generous bifold doors and complete modern living facilities.</p>
            <button type="button" class="anx-story-detail__play js-anx-story" data-video="https://www.youtube.com/embed/xUhxD-xejOc?autoplay=1&rel=0">
                <span><i class="fa-solid fa-play"></i></span> Watch the client story
            </button>
        </div>
    </section>

    <section class="anx-story-detail-main">
        <div class="container bs-container-2">
            <div class="anx-story-detail-main__grid">
                <div class="anx-story-detail-main__copy">
                    <h5 class="bs-subtitle-4"><span class="text">Bespoke garden living</span><span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span></h5>
                    <h2 class="bs-sec-title-4">A spacious, modern annexe designed for comfortable living</h2>
                    <p>This impressive 12m x 6m luxury garden annexe combines generous living space, contemporary styling and high-quality finishes to create a versatile garden building designed for comfortable, everyday use.</p>
                    <p>With an overall footprint of approximately 72m², it provides valuable additional accommodation within the grounds of an existing property while retaining the privacy and independence of a separate garden space.</p>
                    <div class="anx-story-detail__snapshot">
                        <article><i class="fa-solid fa-ruler-combined"></i><div><small>Build size</small><strong>12m x 6m</strong><span>Approximately 72m²</span></div></article>
                        <article><i class="fa-solid fa-sterling-sign"></i><div><small>Approximate price</small><strong>£148,000</strong><span>Bespoke turnkey project</span></div></article>
                        <article><i class="fa-solid fa-house"></i><div><small>Project type</small><strong>Steel frame</strong><span>Luxury garden annexe</span></div></article>
                    </div>
                </div>
                <aside class="anx-story-detail__quote">
                    <div class="anx-story-detail__quote-mark"><i class="fa-solid fa-quote-left"></i></div>
                    <blockquote>&ldquo;The annexe is even better than we imagined. It feels spacious, private and completely part of our family home.&rdquo;</blockquote>
                    <div class="anx-story-detail__reviewer">
                        <span class="anx-story-detail__stars">★★★★★</span>
                        <strong>Annexe homeowner</strong>
                        <small>Client handover</small>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="anx-story-specs">
        <div class="container bs-container-2">
            <h5 class="bs-subtitle-4"><span class="text">Project specification</span><span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span></h5>
            <div class="anx-story-specs__heading">
                <h2 class="bs-sec-title-4">Key features of this luxury garden annexe</h2>
                <p class="bs-p-4">A complete, carefully specified home with durable external finishes and everything needed for comfortable everyday living.</p>
            </div>
            <div class="anx-story-specs__grid">
                <article><span>01</span><div><h3>Dimensions</h3><p>12m x 6m, providing approximately 72m² of external footprint.</p></div></article>
                <article><span>02</span><div><h3>Foundations</h3><p>Extended ground screw foundation system.</p></div></article>
                <article><span>03</span><div><h3>Exterior</h3><p>Contemporary wood-effect composite cladding on all elevations.</p></div></article>
                <article><span>04</span><div><h3>Doors and windows</h3><p>2.5m bifold doors, a separate UPVC entrance door and multiple UPVC windows.</p></div></article>
                <article><span>05</span><div><h3>Kitchen</h3><p>Fully fitted kitchen with a £4,500 specification allowance.</p></div></article>
                <article><span>06</span><div><h3>Bathrooms</h3><p>Complete shower room with shower, toilet and basin, plus a separate WC.</p></div></article>
                <article><span>07</span><div><h3>Interior finishes</h3><p>Smooth plastered walls, white decoration and laminate flooring.</p></div></article>
                <article><span>08</span><div><h3>Heating</h3><p>Electric underfloor heating to the main living area, complemented by smart electric panel heaters.</p></div></article>
                <article><span>09</span><div><h3>Lighting and electrical</h3><p>24 internal LED lights, brushed steel double sockets, external power and PIR security lighting.</p></div></article>
                <article><span>10</span><div><h3>Roof and utilities</h3><p>Insulated steel roofing, contemporary fascias, water and waste connections with a pumped waste system.</p></div></article>
                <article><span>11</span><div><h3>Warranty</h3><p>Complete 10-year structural warranty.</p></div></article>
            </div>
        </div>
    </section>

    <section class="anx-story-living">
        <div class="container bs-container-2">
            <div class="anx-story-living__number">72<span>m²</span></div>
            <div class="anx-story-living__copy">
                <span class="anx-eyebrow">Flexible family accommodation</span>
                <h2>A practical alternative to a traditional home extension</h2>
                <p>Bespoke granny annexes and residential garden buildings are an increasingly popular way to create additional living accommodation without the disruption of a conventional house extension.</p>
                <p>This project shows how a large garden outbuilding can become an attractive, well-equipped home—combining closeness to the main family property with the privacy of an independent space.</p>
                <p>Whether the annexe is for an elderly parent, an adult family member or wider multi-generational living, the design can be shaped around each family’s individual requirements.</p>
            </div>
        </div>
    </section>

    <section class="anx-story-detail-video">
        <div class="container bs-container-2">
            <div class="anx-story-detail-video__heading"><span class="anx-eyebrow">Watch our client handover</span><h2>See the finished annexe and hear about the client experience</h2><p>Watch Matt walk through this completed luxury garden annexe with our clients, showcasing the finished building and discussing their experience of the project.</p></div>
            <button type="button" class="anx-story-detail-video__frame js-anx-story" data-video="https://www.youtube.com/embed/xUhxD-xejOc?autoplay=1&rel=0" aria-label="Play the 12m x 6m steel frame garden annexe story">
                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/testimonials/birmingham-12x6-annexe.jpg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/testimonials/birmingham-12x6-annexe.jpg') }}" alt="12m x 6m luxury steel frame granny annexe video">
                <span><i class="fa-solid fa-play"></i></span>
            </button>
        </div>
    </section>

    <section class="anx-story-detail-cta">
        <div class="container bs-container-2">
            <div><span class="anx-eyebrow anx-eyebrow--light">Start your own story</span><h2>Could an annexe transform life for your family?</h2><p>Talk to our friendly team about your garden, your ideas and the people you want to bring closer.</p></div>
            <a href="{{ route('contact') }}" class="bs-btn-1 onhover-border"><span class="text">PLAN YOUR ANNEXE</span><span class="shape"></span></a>
        </div>
    </section>

    <div class="anx-story-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Client experience video">
        <button class="anx-story-modal__backdrop js-anx-story-close" type="button" aria-label="Close video"></button>
        <div class="anx-story-modal__panel"><button class="anx-story-modal__close js-anx-story-close" type="button" aria-label="Close video"><i class="fa-solid fa-xmark"></i></button><iframe src="about:blank" title="Client experience video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>
    </div>
@endsection

@push('anxExperienceScripts')
<script>
document.addEventListener('click', function (event) {
    const modal = document.querySelector('.anx-story-modal');
    const trigger = event.target.closest('.js-anx-story');
    if (trigger && modal) { modal.querySelector('iframe').src = trigger.dataset.video; modal.classList.add('is-open'); modal.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
    if (event.target.closest('.js-anx-story-close') && modal) { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); modal.querySelector('iframe').src = 'about:blank'; document.body.style.overflow = ''; }
});
document.addEventListener('keydown', function (event) { if (event.key === 'Escape') { const close = document.querySelector('.anx-story-modal.is-open .js-anx-story-close'); if (close) close.click(); } });
</script>
@endpush
