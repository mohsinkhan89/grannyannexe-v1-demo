@extends('frontend.layouts.master')

@section('title', '13.5m x 6.5m Luxury Two Bedroom Granny Annexe Client Handover')
@section('metas')
    @php($socialImage = \App\Support\Seo::asset('frontend/assets/testimonials/sidcup-aerial.jpg'))
    <meta name="description" content="Explore this spacious 87.75m² two-bedroom luxury granny annexe with triple-glazed bifold doors, fitted kitchen, shower room and additional WC.">
@endsection

@section('content')
    <section class="anx-story-detail-hero">
        <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/testimonials/sidcup-aerial.jpg'), false, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/testimonials/sidcup-aerial.jpg') }}" alt="Aerial view of the Sidcup two-bedroom luxury granny annexe" class="anx-story-detail-hero__image">
        <div class="anx-story-detail-hero__overlay"></div>
        <div class="container bs-container-1 anx-story-detail-hero__content">
            <span class="anx-eyebrow anx-eyebrow--light">Real client experience</span>
            <h1>13.5m x 6.5m Luxury Two Bedroom Granny Annexe Client Handover</h1>
            <p>Explore this impressive 87.75m² bespoke two-bedroom annexe, featuring contemporary cladding, 3m triple-glazed bifold doors, a spacious living area, fitted kitchen, two bedrooms, a modern shower room and additional WC.</p>
        </div>
    </section>

    <section class="anx-story-detail-main"><div class="container bs-container-2"><div class="anx-story-detail-main__grid">
        <div class="anx-story-detail-main__copy">
            <h5 class="bs-subtitle-4"><span class="text">Spacious contemporary living</span><span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span></h5>
            <h2 class="bs-sec-title-4">Space, style and modern comfort for family living</h2>
            <p>This impressive 13.5m x 6.5m luxury annexe demonstrates how bespoke garden accommodation can provide a spacious, stylish and practical environment within the grounds of an existing family home.</p>
            <p>With approximately 87.75m² of external footprint, its generous accommodation is well suited to multi-generational living or additional space for elderly parents and adult family members.</p>
            <div class="anx-story-detail__snapshot">
                <article><i class="fa-solid fa-ruler-combined"></i><div><small>Build size</small><strong>13.5m x 6.5m</strong><span>Approximately 87.75m²</span></div></article>
                <article><i class="fa-solid fa-sterling-sign"></i><div><small>Approximate value</small><strong>£152,260</strong><span>Bespoke luxury annexe</span></div></article>
                <article><i class="fa-solid fa-bed"></i><div><small>Accommodation</small><strong>Two bedrooms</strong><span>Shower room and separate WC</span></div></article>
            </div>
        </div>
        <aside class="anx-story-detail__quote"><div class="anx-story-detail__quote-mark"><i class="fa-solid fa-quote-left"></i></div><blockquote>Generous living space, premium finishes and thoughtful design create beautiful accommodation for multi-generational family living.</blockquote><div class="anx-story-detail__reviewer"><span class="anx-story-detail__stars" aria-label="5 out of 5 stars">★★★★★</span><strong>Luxury two-bedroom living</strong><small>Client handover</small></div></aside>
    </div></div></section>

    <section class="anx-story-gallery"><div class="container bs-container-2">
        <div class="anx-story-gallery__heading"><span class="anx-eyebrow">Inside the completed annexe</span><h2 class="bs-sec-title-4">Generous spaces with a bright contemporary finish</h2></div>
        <div class="anx-story-gallery__grid">
            <figure class="anx-story-gallery__item"><img src="{{ url('frontend/assets/testimonials/sidcup-kitchen.jpg') }}" loading="lazy" alt="Fully fitted kitchen in the Sidcup granny annexe"></figure>
            <figure class="anx-story-gallery__item"><img src="{{ url('frontend/assets/testimonials/sidcup-living.jpg') }}" loading="lazy" alt="Spacious living and dining area with bifold doors"></figure>
            <figure class="anx-story-gallery__item"><img src="{{ url('frontend/assets/testimonials/sidcup-shower.jpg') }}" loading="lazy" alt="Modern shower room in the Sidcup annexe"></figure>
            <figure class="anx-story-gallery__item"><img src="{{ url('frontend/assets/testimonials/sidcup-aerial.jpg') }}" loading="lazy" alt="Aerial view of the completed Sidcup annexe"></figure>
        </div>
    </div></section>

    <section class="anx-story-specs"><div class="container bs-container-2">
        <h5 class="bs-subtitle-4"><span class="text">Project specification</span><span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span></h5>
        <div class="anx-story-specs__heading"><h2 class="bs-sec-title-4">Key features of this luxury two-bedroom annexe</h2><p class="bs-p-4">A substantial, carefully planned home with premium glazing, complete facilities and flexible family accommodation.</p></div>
        <div class="anx-story-specs__grid">
            <article><span>01</span><div><h3>Dimensions</h3><p>13.5m x 6.5m, providing approximately 87.75m² of external footprint.</p></div></article>
            <article><span>02</span><div><h3>Bedrooms</h3><p>Two bedrooms with fitted mirrored wardrobes, shelving and hanging rails.</p></div></article>
            <article><span>03</span><div><h3>Foundations</h3><p>Ground screw foundation system.</p></div></article>
            <article><span>04</span><div><h3>External finishes</h3><p>Composite cladding to the front and left elevations with steel panelling to the right and rear.</p></div></article>
            <article><span>05</span><div><h3>Doors and windows</h3><p>3m triple-glazed aluminium bifolds, separate entrance door and anthracite triple-glazed windows.</p></div></article>
            <article><span>06</span><div><h3>Kitchen</h3><p>Fully fitted kitchen with a £6,500 specification allowance.</p></div></article>
            <article><span>07</span><div><h3>Bathrooms</h3><p>Complete shower room with waterproof panels, plus an additional separate WC.</p></div></article>
            <article><span>08</span><div><h3>Interior finishes</h3><p>Smooth plastered walls, white decoration, laminate flooring and pencil-profile skirting.</p></div></article>
            <article><span>09</span><div><h3>Heating</h3><p>Underfloor heating to the main living area with smart electric panel heaters elsewhere.</p></div></article>
            <article><span>10</span><div><h3>Lighting and electrical</h3><p>Eight ceiling lights, twelve double sockets, external lighting and kitchen task lighting.</p></div></article>
            <article><span>11</span><div><h3>Utilities and warranty</h3><p>Water, waste, electric water heating, mechanical ventilation and a 10-year structural warranty.</p></div></article>
        </div>
    </div></section>

    <section class="anx-story-living"><div class="container bs-container-2"><div class="anx-story-living__number">87.75<span>m²</span></div><div class="anx-story-living__copy"><span class="anx-eyebrow">Premium triple glazing</span><h2>A contemporary home connected to its garden</h2><p>Low-maintenance composite cladding and contrasting steel panels balance visual appeal with durability. The 3m anthracite bifold doors form a focal point, opening the main living area towards the garden.</p><p>Triple-glazed doors and windows enhance thermal performance while helping the interior feel bright, spacious and connected to its surroundings.</p></div></div></section>

    <section class="anx-story-detail-main anx-story-detail-main--feature-pair" style="--feature-pair-image: url('{{ url('frontend/assets/testimonials/sidcup-living.jpg') }}');"><div class="container bs-container-2"><div class="anx-story-detail-main__grid">
        <div class="anx-story-detail-main__copy"><span class="anx-eyebrow">Two-bedroom accommodation</span><h2 class="bs-sec-title-4">Designed for comfortable everyday living</h2><p>The generous layout includes two bedrooms, built-in storage, a spacious living area, fitted kitchen, dedicated shower room and additional WC. Neutral finishes provide a bright interior that occupants can personalise.</p><p>Underfloor heating in the living area and smart panel heaters elsewhere deliver convenient temperature control throughout the annexe.</p></div>
        <div class="anx-story-detail-main__copy"><span class="anx-eyebrow">Multi-generational families</span><h2 class="bs-sec-title-4">Flexibility, independence and family support</h2><p>A second bedroom can serve visiting relatives, overnight guests, hobbies or a home office, while separation between sleeping and living areas creates a familiar residential layout.</p><p>This project shows how a bespoke two-bedroom annexe can balance privacy and independence with proximity to loved ones, subject to planning circumstances and legal requirements.</p></div>
    </div></div></section>

    <section class="anx-story-detail-video"><div class="container bs-container-2"><div class="anx-story-detail-video__heading"><span class="anx-eyebrow">Client handover</span><h2>Explore this completed luxury two-bedroom annexe</h2><p>Join Matt as he hands over the annexe and explores how generous living space, premium finishes and thoughtful design come together for multi-generational family living.</p></div><div class="anx-story-detail-video__frame"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/testimonials/sidcup-aerial.jpg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/testimonials/sidcup-aerial.jpg') }}" alt="Sidcup luxury two-bedroom granny annexe client handover"></div></div></section>

    <section class="anx-story-detail-cta"><div class="container bs-container-2"><div><span class="anx-eyebrow anx-eyebrow--light">Start your own story</span><h2>Could an annexe transform life for your family?</h2><p>Talk to our friendly team about your garden, your ideas and the people you want to bring closer.</p></div><a href="{{ route('contact') }}" class="bs-btn-1 onhover-border"><span class="text">PLAN YOUR ANNEXE</span><span class="shape"></span></a></div></section>
@endsection
