@extends('layout')

@section('content')

<!-- Header -->
<header>
    <div class="tp-it-header">

        <div id="header-sticky" class="tp-it-header__main p-relative">
            <div class="container-fluid">
                <div class="row align-items-center">

                    <!-- Logo -->
                    <div class="col-lg-3 col-3">
                        <div class="logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('assets/img/logo/logo.png') }}"
                                     alt="Supreme IT"
                                     style="height: 60px;">
                            </a>
                        </div>
                    </div>

                    <!-- Navbar -->
                    <div class="col-xl-6 d-none d-xl-block">
                        @include('partials.navbar')
                    </div>

                    <!-- Email -->
                    <div class="col-xl-3 d-none d-xl-block">
                        <div class="d-flex justify-content-end">

                            <div class="tp-it-header__main-cta">

                                <span>
                                    <i class="fas fa-envelope-open"></i>
                                    Support Email
                                </span>

                                <b>
                                    <a href="mailto:contact@supremeit.ma">
                                        contact@supremeit.ma
                                    </a>
                                </b>

                            </div>

                        </div>
                    </div>

                    <!-- Mobile -->
                    <div class="col-9 d-xl-none">
                        <div class="tp-header-search-nav d-flex justify-content-end">

                            <div class="tp-header-search p-relative">
                                <form action="#">
                                    <input type="text" placeholder="Keyword...">

                                    <button type="submit">
                                        <i class="fal fa-search"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="tp-header-nav">
                                <span></span>
                                <span></span>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</header>


<!-- Contenu -->
<main style="padding:100px 0;">

    <div class="container">

        <div style="max-width:900px; margin:auto;">

            <span style="color:#ff3b4a; font-weight:600;">
                DÉVELOPPEMENT WEB
            </span>

            <h1 style="font-size:50px; margin:20px 0;">
                Développement Web
            </h1>

            <p style="font-size:20px; line-height:1.8;">
                Supreme IT conçoit des sites web modernes,
                performants et adaptés aux besoins des entreprises.
            </p>

            <p style="font-size:20px; line-height:1.8;">
                Nos solutions incluent :
            </p>

            <ul style="font-size:18px; line-height:2;">
                <li>Sites vitrines</li>
                <li>Sites corporate</li>
                <li>Applications web</li>
                <li>Optimisation SEO</li>
            </ul>

            <br>

            <a href="{{ route('portfolio') }}"
               class="tp-common-btn">

                Retour au Portfolio

                <span>
                    <i class="fal fa-arrow-right"></i>
                </span>

            </a>

        </div>

    </div>

</main>

@endsection