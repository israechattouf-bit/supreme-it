@extends('layout')

@section('content')

<header>
    <div class="tp-it-header">
        <div id="header-sticky" class="tp-it-header__main p-relative">
            <div class="container-fluid">
                <div class="row align-items-center">

                    <div class="col-lg-3 col-3">
                        <div class="logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('assets/img/logo/logo.png') }}"
                                     alt="Supreme IT"
                                     style="height: 60px;">
                            </a>
                        </div>
                    </div>

                    <div class="col-xl-6 d-none d-xl-block">
                        @include('partials.navbar')
                    </div>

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

<main style="padding:100px 0;">
    <div class="container">
        <div style="max-width:900px; margin:auto;">

            <span style="color:#ff3b4a; font-weight:600;">
                APPLICATIONS
            </span>

            <h1 style="font-size:50px; margin:20px 0;">
                Développement d'applications
            </h1>

            <p style="font-size:20px; line-height:1.8;">
                Supreme IT développe des applications performantes,
                modernes et adaptées aux besoins spécifiques de chaque entreprise.
            </p>

            <p style="font-size:20px; line-height:1.8;">
                Nos solutions incluent :
            </p>

            <ul style="font-size:18px; line-height:2;">
                <li>Applications web</li>
                <li>Applications mobiles</li>
                <li>Applications métiers</li>
                <li>Solutions personnalisées</li>
            </ul>

            <br>

            <a href="{{ route('portfolio') }}" class="tp-common-btn">
                Retour au Portfolio
                <span>
                    <i class="fal fa-arrow-right"></i>
                </span>
            </a>

        </div>
    </div>
</main>

@endsection