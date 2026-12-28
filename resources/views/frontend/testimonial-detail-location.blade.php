@extends('frontend.layouts.master')

@section('title', $story['title'])

@section('metas')
    @php($socialImage = \App\Support\Seo::asset($story['image']))
    <meta name="description" content="{{ $story['meta_description'] }}">
@endsection

@section('content')
    <section class="anx-story-detail-hero">
        <img {!! \App\Support\Seo::imageAttributes(url($story['image']), false, '100vw') !!} src="{{ \App\Support\Seo::asset($story['image']) }}" alt="{{ $story['card_title'] }}" class="anx-story-detail-hero__image">
        <div class="anx-story-detail-hero__overlay"></div>
        <div class="container bs-container-1 anx-story-detail-hero__content">
            <span class="anx-eyebrow anx-eyebrow--light">Real client experience · {{ $story['location'] }}</span>
            <h1>{{ $story['title'] }}</h1>
            <p>{{ $story['intro'] }}</p>
            <button type="button" class="anx-story-detail__play js-anx-story" data-video="{{ $story['video'] }}">
                <span><i class="fa-solid fa-play"></i></span> Watch the client story
            </button>
        </div>
    </section>

    <section class="anx-story-detail-main anx-story-detail-main--location">
        <div class="container bs-container-2">
            <div class="anx-story-detail-main__grid">
                <div class="anx-story-detail-main__copy">
                    <h5 class="bs-subtitle-4">
                        <span class="text">Completed garden annexe</span>
                        <span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span>
                    </h5>
                    <h2 class="bs-sec-title-4">{{ $story['card_title'] }}</h2>
                    @foreach ($story['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                <aside class="anx-story-detail__quote">
                    <div class="anx-story-detail__quote-mark"><i class="fa-solid fa-quote-left"></i></div>
                    <blockquote>&ldquo;{{ $story['review'] }}&rdquo;</blockquote>
                    <div class="anx-story-detail__reviewer">
                        <span class="anx-story-detail__stars" aria-label="5 out of 5 stars">★★★★★</span>
                        <strong>{{ $story['reviewer'] }}</strong>
                        <small>{{ $story['review_label'] }}</small>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if (!empty($story['features']))
        <section class="anx-story-specs">
            <div class="container bs-container-2">
                <h5 class="bs-subtitle-4"><span class="text">Project details</span><span class="icon"><img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/illus/subtitle-4-icon-2.svg'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/illus/subtitle-4-icon-2.svg') }}" alt=""></span></h5>
                <div class="anx-story-specs__heading">
                    <h2 class="bs-sec-title-4">A closer look at the finished annexe</h2>
                    <p class="bs-p-4">The dimensions, layout choices and finishes featured in this completed garden annexe project.</p>
                </div>
                <div class="anx-story-specs__grid">
                    @foreach ($story['features'] as $feature)
                        <article><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $feature['title'] }}</h3><p>{{ $feature['text'] }}</p></div></article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="anx-story-detail-video">
        <div class="container bs-container-2">
            <div class="anx-story-detail-video__heading">
                <span class="anx-eyebrow">Watch the completed project</span>
                <h2>{{ $story['video_heading'] }}</h2>
                <p>{{ $story['video_text'] }}</p>
            </div>
            <button type="button" class="anx-story-detail-video__frame js-anx-story" data-video="{{ $story['video'] }}" aria-label="Play {{ $story['card_title'] }} video">
                <img {!! \App\Support\Seo::imageAttributes(url($story['image']), true, '100vw') !!} src="{{ \App\Support\Seo::asset($story['image']) }}" alt="{{ $story['card_title'] }} video">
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
        const trigger = event.target.closest('.js-anx-story');
        const modal = document.querySelector('.anx-story-modal');
        if (trigger && modal) {
            modal.querySelector('iframe').src = trigger.dataset.video;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        if (event.target.closest('.js-anx-story-close') && modal) {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            modal.querySelector('iframe').src = 'about:blank';
            document.body.style.overflow = '';
        }
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            const close = document.querySelector('.anx-story-modal.is-open .js-anx-story-close');
            if (close) close.click();
        }
    });
</script>
@endpush
