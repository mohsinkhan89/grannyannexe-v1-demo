<section class="bs-office-1-area location-section wa-fix py-lg-5 py-md-5 py-4">
    {{-- <div class="container bs-container-1"> --}}
    <div class="container">
        <div class="bs-office-1-wrap">

            <div class="bs-office-1-left pb-0">

                <!-- section-title -->
                <div class="bs-faq-1-sec-title mb-35">
                    <h2 class="bs-sec-title-1 wa-split-right wa-capitalize" data-cursor="-opaque">
                        Serving Clients Across the UK
                    </h2>
                    {{-- <p class="bs-p-4 item-disc mt-lg-3">
                        ANX delivers modular solutions across the UK, including:
                    </p> --}}
                </div>

                {{-- <div class="bs-about-1-content mb-lg-5">
                    <p class="bs-p-1 disc wa-split-y wa-capitalize">
                        ANX delivers modular solutions across the UK, including:
                    </p>
                </div> --}}

                <!-- card -->
                <div class="bs-office-1-item">

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('londonDetails') }}" aria-label="View granny annexes in London">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/london.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/london.webp') }}" alt="london img">
                            </div>
                            <h5 class="bs-h-1 title">London</h5>
                            <p class="bs-p-1 disc">Granny Annexe Modular London</p>
                        </a>
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('manchesterDetails') }}" aria-label="View granny annexes in Manchester">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/manchister.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/manchister.webp') }}" alt="manchister img">
                            </div>
                            <h5 class="bs-h-1 title">Manchester</h5>
                            <p class="bs-p-1 disc">Granny Annexes Modular Manchester</p>
                        </a>
                        {{-- <a href="#" class="link bs-p-1">+28 (0)3 978 41 97</a>
                        <a href="#" class="link bs-p-1">see on maps</a> --}}
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('birminghamDetails') }}" aria-label="View granny annexes in Birmingham">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/birmingham.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/birmingham.webp') }}" alt="birmingham img">
                            </div>
                            <h5 class="bs-h-1 title">Birmingham</h5>
                            <p class="bs-p-1 disc">Granny Annexes Modular Birmingham</p>
                        </a>
                        {{-- <p class="bs-p-1 disc">Steel-frame & commercial builds</p> --}}
                        {{-- <a href="#" class="link bs-p-1">+22 (0)5 100 80 77</a>
                        <a href="#" class="link bs-p-1">see on maps</a> --}}
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('nottinghamDetails') }}" aria-label="View granny annexes in Nottingham">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/nottingham.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/nottingham.webp') }}" alt="nottingham granny annexe img">
                            </div>
                            <h5 class="bs-h-1 title">Nottingham</h5>
                            <p class="bs-p-1 disc">Bespoke Garden Annexes Nottingham</p>
                        </a>
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('coventryDetails') }}" aria-label="View granny annexes in Coventry">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/coventry.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/coventry.webp') }}" alt="coventry granny annexe img">
                            </div>
                            <h5 class="bs-h-1 title">Coventry</h5>
                            <p class="bs-p-1 disc">Bespoke Garden Annexes Coventry</p>
                        </a>
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('derbyDetails') }}" aria-label="View granny annexes in Derby">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/derby.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/derby.webp') }}" alt="derby granny annexe img">
                            </div>
                            <h5 class="bs-h-1 title">Derby</h5>
                            <p class="bs-p-1 disc">Bespoke Garden Living Derby</p>
                        </a>
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('leicesterDetails') }}" aria-label="View granny annexes in Leicester">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/leicester.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/leicester.webp') }}" alt="leicester granny annexe img">
                            </div>
                            <h5 class="bs-h-1 title">Leicester</h5>
                            <p class="bs-p-1 disc">Bespoke Garden Annexes Leicester</p>
                        </a>
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('tamworthDetails') }}" aria-label="View granny annexes in Tamworth">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/tamworth.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/tamworth.webp') }}" alt="tamworth granny annexe img">
                            </div>
                            <h5 class="bs-h-1 title">Tamworth</h5>
                            <p class="bs-p-1 disc">Bespoke Garden Living Tamworth</p>
                        </a>
                    </div>

                    <!-- single-card -->
                    <div class="bs-office-1-card wa-clip-left-right">
                        <a class="location-card-link" href="{{ route('worcesterDetails') }}" aria-label="View granny annexes in Worcester">
                            <div class="card-img wa-fix wa-img-cover">
                                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/location/worcester.webp'), true, '(max-width: 767px) 100vw, 33vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/location/worcester.webp') }}" alt="worcester granny annexe img">
                            </div>
                            <h5 class="bs-h-1 title">Worcester</h5>
                            <p class="bs-p-1 disc">Bespoke Garden Annexes Worcester</p>
                        </a>
                    </div>

                </div>
                <div class="bs-about-1-content my-lg-3 mt-lg-4 mt-5">
                    <p class="bs-p-1 disc wa-split-y wa-capitalize">
                        <a href="https://share.google/QTJFrEh0lyQMqTVw5" target="_blank" rel="noopener noreferrer">The Granny Annexe Company offers trusted, nationwide service and support.</a>
                    </p>
                </div>
            </div>

            {{-- <div class="bs-office-1-bg-img wa-fix">
                <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/office/o1-bg-img-1.png'), true, '(max-width: 767px) 100vw, 33vw') !!} class="wa-slideInUp" src="{{ \App\Support\Seo::asset('frontend/assets/img/office/o1-bg-img-1.png') }}" alt="">
            </div> --}}

        </div>
    </div>
</section>