@extends('frontend/layouts/master')

@section('metas')
    @php($socialImage = \App\Support\Seo::asset('frontend/assets/img/breadcrumb/breadcrumb-pricing-new.webp'))
    <meta name="title" content="Garden Granny Annexe UK Prices | ANX Builds Cost Guide">
    <meta name="description" content="Garden granny annexe UK prices and cost breakdown from ANX Builds. Transparent pricing, no hidden fees get your tailored quote today and start planning with confidence.">
    <meta property="og:title" content="Garden Granny Annexe UK Prices | ANX Builds Cost Guide">
    <meta property="og:description" content="Garden granny annexe UK prices and cost breakdown from ANX Builds. Transparent pricing, no hidden fees get your tailored quote today and start planning with confidence.">
    <meta name="twitter:title" content="Garden Granny Annexe UK Prices | ANX Builds Cost Guide">
    <meta name="twitter:description" content="Garden granny annexe UK prices and cost breakdown from ANX Builds. Transparent pricing, no hidden fees get your tailored quote today and start planning with confidence.">
@endsection

@section('title')
Garden Granny Annexe UK Prices | ANX Builds Cost Guide
@endsection

@section('css')
@endsection

@section('content')

    <!-- breadcrumb-start -->
    <section class="breadcrumb-area wa-p-relative" >
        <div class="breadcrumb-bg-img wa-fix wa-img-cover">
            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/breadcrumb/breadcrumb-pricing-new.webp'), false, '100vw') !!} class="wa-parallax-img" src="{{ \App\Support\Seo::asset('frontend/assets/img/breadcrumb/breadcrumb-pricing-new.webp') }}" title="breadcrumb-pricing" alt="breadcrumb-pricing">
        </div>

        <div class="container bs-container-1">
            <div class="breadcrumb-wrap">
                <h1 class="breadcrumb-title wa-split-right wa-capitalize" data-split-delay="1.1s" >Granny Annexe Prices <br>& Costs UK 2026 | Turnkey<br> Garden Annexes</h1>
                <div class="breadcrumb-list " >
                    <svg class="breadcrumb-list-shape" width="88" height="91" viewBox="0 0 88 91" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M75.3557 83.4825C51.6516 78.2316 30.2731 65.4227 30.8424 38.6307C29.0856 37.5878 27.3642 36.4078 25.6807 35.1082C15.8629 27.5282 7.34269 15.8295 0.970618 3.77828L0 1.94173L3.67259 0L4.64321 1.83605C10.7341 13.3558 18.8345 24.574 28.2197 31.82C29.1853 32.5658 30.1649 33.2687 31.1564 33.9242C31.7447 28.7351 34.2557 18.3221 41.4244 12.7755C53.1965 3.6676 66.5598 9.52271 70.2762 19.1546C74.5799 30.309 65.1659 39.6328 59.589 41.7844C51.0354 45.0846 42.7385 44.3218 35.01 40.8138C35.681 63.7945 54.9747 74.6677 76.0057 79.3717L77.1209 72.3207L87.9707 83.4999L74.2006 90.7853L75.3557 83.4825ZM35.1147 36.2473C42.2964 39.9314 50.0548 41.0102 58.0934 37.9089C62.3617 36.2618 69.6945 29.1868 66.4003 20.6502C63.5203 13.1858 53.0893 9.00325 43.9669 16.0613C37.698 20.9114 35.7338 30.1584 35.2637 34.5703C35.2034 35.1366 35.1536 35.696 35.1147 36.2473Z" fill="white"/>
                    </svg>

                    <a href="{{ route('index') }}">Home</a>
                    <span>Pricing</span>
                </div>

            </div>
        </div>
    </section>
    <!-- breadcrumb-end -->

    <!-- price-start -->
    <section class="bs-price-5-area wa-fix pt-135 wa-bg-default py-lg-5 py-4 pb-lg-0 pb-md-0 pb-0">
        <div class="container bs-container-1">

            <!-- section-title -->
            <div class="bs-price-6-sec-title mb-0">
                {{-- <h6 class="bs-subtitle-5 wa-capitalize">
                    <span class="wa-split-right ">Pricing Plan</span>
                </h6> --}}
                <div class="d-flex flex-column mb-lg-4 mb-md-3 mb-2">
                    <h2 class="bs-sec-title-4 title wa-split-right wa-capitalize mb-md-3 mb-3" data-cursor="-opaque">
                        Granny Annexe Price Guide
                    </h2>
                    <p class="bs-p-4 disc wa-fadeInUp mb-lg-3 mb-md-2 mb-2">
                        We believe that transparency is key when it comes to budgeting for your garden annexe project. That's why we have put together a comprehensive price guide to give you an idea of what you can expect to pay for some of our most popular garden annexe sizes.
                    </p>
                    <p class="bs-p-4 disc wa-fadeInUp mb-lg-3 mb-md-2 mb-2">
                        Our prices are based on the external dimensions of the structure and include everything you need to get your new living space up and running, including ground screw foundations, electrical connection, plastering, painting, installation, and BS3632 Certification. This allows you to compare prices easily and make informed decisions about your project budget.
                        With The Granny Annexe Company you can have peace of mind knowing that the price you see is the price you pay. There are no hidden fees or unexpected costs. Let us help you bring your dream home to life.
                    </p>
                    <p class="bs-p-4 disc wa-fadeInUp mb-lg-3 mb-md-2 mb-2">
                        As every annexe we build is completely bespoke, we have included a selection of real project examples below to help you understand what can be achieved at different price points. These examples will also provide inspiration and help you make informed decisions regarding the size, layout and specification of your own annexe.
                    </p>
                    <p class="bs-p-4 disc wa-fadeInUp mb-lg-3 mb-md-2 mb-2">
                        With The Granny Annexe Company you can have peace of mind knowing that the price you see is the price you pay. There are no hidden fees or unexpected costs. Let us help you bring your dream home to life.
                    </p>
                </div>
                <div class="pricing-table-title-table">
                    <h2 class="custom-font-title bs-sec-title-4 title wa-split-right wa-capitalize mb-md-3 mb-3" data-cursor="-opaque">
                        Granny Annexe Prices
                    </h2>
                    <div class="pricing-custom-main first-table">
                        <div class="pricing-width pricing-custom-matric">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="thead-dark custom-table">
                                    <tr>
                                        <th>Size</th>
                                        <th>Price</th>
                                        <th>Footprint</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>5.5m x 4m</td>
                                        <td>£67,000</td>
                                        <td>22 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>9m x 4m</td>
                                        <td>£88,350</td>
                                        <td>36 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>8m x 4m</td>
                                        <td>£83,125</td>
                                        <td>32 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>6.5m x 6.5m</td>
                                        <td>£93,700</td>
                                        <td>42 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>5m x 12m</td>
                                        <td>£111,644</td>
                                        <td>60 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>5m x 15m</td>
                                        <td>£135,590</td>
                                        <td>75 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>5m x 19m</td>
                                        <td>£151,554</td>
                                        <td>95 sqm</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="pricing-width pricing-include-points">
                            <div class="bs-h-4 item-title text-white text-start pb-lg-2 pb-md-2 pb-2">
                                Includes:
                            </div>
                            <div class="pricing-points d-flex justify-content-between">
                                <ul style="border-right: 1px solid #a47966;">
                                    <li>
                                        <p>Steel Frame Construction</p>
                                    </li>
                                    <li><p>Composite Cladding (Front & Sides)</p></li>
                                    <li>
                                        <p>
                                        French Doors
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Laminate Flooring
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Electrical Installation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Plastered Finish
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Decorated
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Skirting boards
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        10 Year Structural Warranty
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Design Consultation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Bathroom Fitout
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Kitchenette Fitout
                                        </p>
                                    </li>
                                </ul>
                                <ul>
                                    <li>
                                        <p>
                                        ​​Centre Lights
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Five Double Plug Sockets
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Ground Screw Foundations
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        100mm Rockwool Insulation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        PIR Insulation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Guttering
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Aluminium Fascias
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Delivery
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Installation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        3D Digital Renders​​
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Supply & Waste Connections
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                        Lawful Development Certification
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="pricing-table-title-table mb-lg-5 mb-md-3 mb-2">
                    <h2 class="custom-font-title bs-sec-title-4 title wa-split-right wa-capitalize mb-md-3 mb-3" data-cursor="-opaque">
                        House Extension Prices
                    </h2>
                    <div class="pricing-custom-main second-table">
                        <div class="pricing-width pricing-custom-matric">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="thead-dark custom-table">
                                    <tr>
                                        <th>Size</th>
                                        <th>Footprint</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>4m x 4m</td>
                                        <td>16 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>4m x 6m</td>
                                        <td>24 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>4m x 8m</td>
                                        <td>32 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>5m x 9m</td>
                                        <td>45 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>6m x 12m</td>
                                        <td>72 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>3m x 3m</td>
                                        <td>9 sqm</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="pricing-width pricing-include-points">
                            <div class="bs-h-4 item-title text-white text-start pb-lg-2 pb-md-2 pb-2">
                                Includes:
                            </div>
                            <div class="pricing-points d-flex justify-content-between">
                                <ul style="border-right: 1px solid #a47966;">
                                    <li>
                                        <p>
                                            Steel Frame Construction
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Rendered Finish
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Ground Screw Foundations
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            1.5m French Door
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            2m x 1m Aluminium Windows
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Electrical Installation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Plastered Finish
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            ​​Two Centre Lights
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Four Double Plug Sockets​
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            EPDM Roof
                                        </p>
                                    </li>
                                </ul>
                                <ul>
                                    <li>
                                        <p>
                                            PIR Insulation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Guttering
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            UPVC Fascias
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Delivery
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Installation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            10-Year Structural Warranty
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            3D Digital Renders
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Design Consultation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            All Aspects of Building Control
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pricing-table-title-table mb-lg-5 mb-md-3 mb-2">
                    <h2 class="custom-font-title bs-sec-title-4 title wa-split-right wa-capitalize mb-md-3 mb-3" data-cursor="-opaque">
                        Garden Room Prices
                    </h2>
                    <div class="pricing-custom-main third-table">
                        <div class="pricing-width pricing-custom-matric">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="thead-dark custom-table">
                                    <tr>
                                        <th>Size</th>
                                        <th>Footprint</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>3m x 3m</td>
                                        <td>9 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>3m x 4m</td>
                                        <td>12 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>3m x 5m</td>
                                        <td>15 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>3m x 6m</td>
                                        <td>18 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>4m x 6m</td>
                                        <td>24 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>4m x 7m</td>
                                        <td>28 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>4m x 8m</td>
                                        <td>32 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>5m x 9m</td>
                                        <td>45 sqm</td>
                                    </tr>
                                    <tr>
                                        <td>6m x 10m</td>
                                        <td>60 sqm</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="pricing-width pricing-include-points">
                            <div class="bs-h-4 item-title text-white text-start pb-lg-2 pb-md-2 pb-2">
                                Includes:
                            </div>
                            <div class="pricing-points d-flex justify-content-between">
                                <ul style="border-right: 1px solid #a47966;">
                                    <li>
                                        <p>
                                            Steel Frame Construction
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Composite Cladding (Front)
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            French Doors
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Laminate Flooring
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Electrical Installation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Plastered Finish
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Decorated
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Skirting boards
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            10 Year Structural Warranty
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Design Consultation
                                        </p>
                                    </li>
                                </ul>
                                <ul>
                                    <li>
                                        <p>
                                            ​​Centre Light
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Two Double Plug Sockets​
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Ground Screw Foundations
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            100mm Rockwool Insulation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            PIR Insulation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Guttering
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Aluminium Fascias
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Delivery
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            Installation
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            3D Digital Renders
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

        </div>
    </section>
    <!-- price-end -->

    <!-- work-start -->
    <section class="bs-work-5-area pricing-builds-section wa-bg-default py-lg-5 py-3" data-background="{{ url('frontend/assets/img/work/w5-bg-img.webp') }}">
        <div class="container bs-container-1">

            <!-- section-title -->
            <div class="bs-work-5-sec-title mb-lg-5 mb-4">
                <h2 class="bs-sec-title-4 wa-split-right wa-capitalize" data-cursor="-opaque">Our Bespoke Garden Annexe Builds.</h2>
                <p class="bs-p-4 disc wa-fadeInUp mt-3 mb-0">
                    Take a look at some of our previous designs for inspiration and discover what's possible. Every annexe is bespoke, so if there's something you like, we'll tailor it to suit your exact requirements.
                </p>
            </div>

            <!-- cards -->
            <div class="bs-work-5-wrap brochure-cards">

                <!-- single-card -->
                <div class="bs-work-5-card has-ani-up">
                    <a href="{{ route('theGardenStudio') }}">
                        <div class="bg-img wa-img-cover wa-fix">
                            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/garden-living/studio-external.png'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/garden-living/studio-external.png') }}" title="First Brochures" alt="First Brochures">
                        </div>
                        <h4 class="bs-h-1 title">5.5m x 4m The Garden Studio</h4>
                        <span class="build-price-badge">FROM £67,000 TURNKEY</span>
                        <p class="bs-p-4 disc">
                            Compact, beautifully designed and incredibly versatile, The Garden Studio is the smallest annexe within our range that we would comfortably recommend for full-time living.
                        </p>
                        <h5 class="bs-h-1 number">01</h5>
                    </a>
                </div>

                <!-- single-card -->
                <div class="bs-work-5-card has-ani-down">
                    <a href="{{ route('theGardenStudioBadroom9x') }}">
                        <div class="bg-img wa-img-cover wa-fix">
                            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/garden-living/badroom-9x/studio-external.png'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/garden-living/badroom-9x/studio-external.png') }}" title="Second Brochures" alt="Second Brochures">
                        </div>
                        <h4 class="bs-h-1 title">9m x 4m Oak Lodge</h4>
                        <span class="build-price-badge">FROM £88,350 TURNKEY</span>
                        <p class="bs-p-4 disc">
                            With a generous 9m x 4m footprint, Oak Lodge combines a separate bedroom with spacious living, kitchen and dining areas. Its one-bedroom layout offers privacy and room to relax, creating a comfortable home for full-time independent living.
                        </p>
                        <h5 class="bs-h-1 number">02</h5>
                    </a>
                </div>

                <!-- single-card -->
                <div class="bs-work-5-card has-ani-up">
                    <a href="{{ route('theGardenStudioBadroom8x') }}">
                        <div class="bg-img wa-img-cover wa-fix">
                            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/garden-living/badroom-8x/studio-external.png'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/garden-living/badroom-8x/studio-external.png') }}" title="Third Brochures" alt="Third Brochures">
                        </div>
                        <h4 class="bs-h-1 title">8m x 4m The Willow Lodge</h4>
                        <span class="build-price-badge">FROM £83,125 TURNKEY</span>
                        <p class="bs-p-4 disc">
                            The Willow Lodge makes the most of its 8m x 4m footprint with a private bedroom, a practical living and kitchen area, and a fitted shower room. This thoughtfully arranged one-bedroom annexe balances everyday comfort with efficient use of garden space.
                        </p>
                        <h5 class="bs-h-1 number">03</h5>
                    </a>
                </div>

                <div class="bs-work-5-card has-ani-down">
                    <a href="{{ route('theGardenStudioBadroomGardenRetreat') }}">
                        <div class="bg-img wa-img-cover wa-fix">
                            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/garden-living/badroom-6x/studio-external.png'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/garden-living/badroom-6x/studio-external.png') }}" title="Third Brochures" alt="Third Brochures">
                        </div>
                        <h4 class="bs-h-1 title">6.5m x 6.5m The Garden Retreat</h4>
                        <span class="build-price-badge">FROM £93,700 TURNKEY</span>
                        <p class="bs-p-4 disc">
                            The Garden Retreat is a spacious granny annexe designed for comfortable, independent living with modern style and privacy. It offers more space than a traditional studio, making it ideal for long-term family living.
                        </p>
                        <h5 class="bs-h-1 number">04</h5>
                    </a>
                </div>

                <div class="bs-work-5-card has-ani-up">
                    <a href="{{ route('theForeverLodge') }}">
                        <div class="bg-img wa-img-cover wa-fix">
                            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/garden-living/badroom-forever/studio-external.png'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/garden-living/badroom-forever/studio-external.png') }}" title="Third Brochures" alt="Third Brochures">
                        </div>
                        <h4 class="bs-h-1 title">12m x 6.3m  The Forever Lodge</h4>
                        <span class="build-price-badge">FROM £148,000 Turnkey</span>
                        <p class="bs-p-4 disc">
                            The Forever Lodge has been designed to deliver exceptional space, comfort and practicality for full-time independent living. This design combines expansive internal living areas with premium finishes throughout, creating a beautiful self-contained home within your existing garden.
                        </p>
                        <h5 class="bs-h-1 number">05</h5>
                    </a>
                </div>

                <div class="bs-work-5-card has-ani-down">
                    <a href="{{ route('theGrandLodge') }}">
                        <div class="bg-img wa-img-cover wa-fix">
                            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/garden-living/grand-lodge/studio-external.png'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/garden-living/grand-lodge/studio-external.png') }}" title="Third Brochures" alt="Third Brochures">
                        </div>
                        <h4 class="bs-h-1 title">13.5m x 6.5m  The Grand Lodge</h4>
                        <span class="build-price-badge">FROM £150,260 Turnkey</span>
                        <p class="bs-p-4 disc">
                            The Grand Lodge is one of our larger an more luxurious granny annexes within our collection, offering an exceptional level of space, comfort and practicality for long-term independent living.
                        </p>
                        <h5 class="bs-h-1 number">06</h5>
                    </a>
                </div>

                <div class="bs-work-5-card has-ani-up">
                    <a href="{{ route('theGrandHaven') }}">
                        <div class="bg-img wa-img-cover wa-fix">
                            <img {!! \App\Support\Seo::imageAttributes(url('frontend/assets/img/garden-living/garden-haven/studio-external.png'), true, '100vw') !!} src="{{ \App\Support\Seo::asset('frontend/assets/img/garden-living/garden-haven/studio-external.png') }}" title="Third Brochures" alt="Third Brochures">
                        </div>
                        <h4 class="bs-h-1 title">10m x 4.7m The Garden Haven</h4>
                        <span class="build-price-badge">FROM £98,125 Turnkey</span>
                        <p class="bs-p-4 disc">
                            Generously proportioned and thoughtfully designed, The Garden Haven is a spacious one-bedroom granny annexe created for comfortable, independent living within the garden.
                        </p>
                        <h5 class="bs-h-1 number">07</h5>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- work-end -->

    <!-- contact-start -->
    @include('frontend.inc.conabout-banner')
    <!-- contact-end -->

    <!-- office-start -->
    @include('frontend.inc.locations')
    <!-- office-end -->

@endsection

@section('js')
@endsection
