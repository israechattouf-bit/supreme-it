@extends('layout')

@section('content')

<header>
    <div class="tp-it-header">
        <div id="header-sticky" class="tp-it-header__main p-relative">
            <div class="container-fluid">
                <div class="row align-items-center">

                    {{-- Logo --}}
                    <div class="col-lg-3 col-3">
                        <div class="logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('assets/img/logo/logo.png') }}"
                                     alt="Supreme IT"
                                     style="height: 60px;">
                            </a>
                        </div>
                    </div>

                    {{-- Navbar --}}
                    <div class="col-xl-6 d-none d-xl-block">
                        @include('partials.navbar')
                    </div>

                    {{-- Email --}}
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

                </div>
            </div>
        </div>
    </div>
</header>


{{-- Contenu --}}
<main>

    {{-- Breadcrumb --}}
    <div class="breadcrumb__area theme-bg pt-120 pb-120"
         data-background="{{ asset('assets/img/breadcrumb/breadcrumb-bg.png') }}">

        <div class="container">
            <div class="row">
                <div class="col-xxl-12">

                    <div class="breadcrumb__content p-relative z-index-1">

                        <div class="breadcrumb__list mb-10">
                            <span>
                                <a href="{{ route('home') }}">Accueil</a>
                            </span>

                            <span class="dvdr dvdr-line"></span>

                            <span>
                                <a href="{{ route('services') }}">Services</a>
                            </span>

                            <span class="dvdr dvdr-line"></span>

                            <span class="tp-bc-acive-menu">
                                Développement Web
                            </span>
                        </div>

                        <h3 class="breadcrumb__title">
                            Développement Web
                        </h3>

                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- Service content --}}
    <div class="tp-bs-service pb-100 pt-100">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-xl-9 col-lg-10">

                    <div class="text-center">

                        <span class="text-primary fw-bold">
                            DÉVELOPPEMENT WEB
                        </span>

                        <h1 class="mt-3 mb-4">
                            Développement Web
                        </h1>

                        <p class="mb-4"
                           style="font-size:18px; line-height:1.8;">

                            Supreme IT conçoit des sites web modernes,
                            performants et adaptés aux besoins des entreprises.
                        </p>

                        <p class="mb-4"
                           style="font-size:18px; line-height:1.8;">

                            Nos solutions incluent :
                        </p>

                    </div>


                    {{-- Services proposés --}}
                    <div class="row mt-4">

                        <div class="col-md-6 mb-4">
                            <div class="tp-bs-service-box text-center pt-40 pb-40 px-3 h-100">

                                <div class="tp-bs-sv-icon mb-3">
                                    <i class="fas fa-globe fa-3x text-primary"></i>
                                </div>

                                <h4>
                                    Sites vitrines
                                </h4>

                                <p>
                                    Des sites modernes pour présenter votre
                                    entreprise, vos services et votre activité.
                                </p>

                            </div>
                        </div>


                        <div class="col-md-6 mb-4">
                            <div class="tp-bs-service-box text-center pt-40 pb-40 px-3 h-100">

                                <div class="tp-bs-sv-icon mb-3">
                                    <i class="fas fa-building fa-3x text-primary"></i>
                                </div>

                                <h4>
                                    Sites corporate
                                </h4>

                                <p>
                                    Des plateformes professionnelles adaptées
                                    aux besoins des entreprises.
                                </p>

                            </div>
                        </div>


                        <div class="col-md-6 mb-4">
                            <div class="tp-bs-service-box text-center pt-40 pb-40 px-3 h-100">

                                <div class="tp-bs-sv-icon mb-3">
                                    <i class="fas fa-laptop-code fa-3x text-primary"></i>
                                </div>

                                <h4>
                                    Applications Web
                                </h4>

                                <p>
                                    Des applications web performantes et
                                    adaptées aux objectifs métiers.
                                </p>

                            </div>
                        </div>


                        <div class="col-md-6 mb-4">
                            <div class="tp-bs-service-box text-center pt-40 pb-40 px-3 h-100">

                                <div class="tp-bs-sv-icon mb-3">
                                    <i class="fas fa-search fa-3x text-primary"></i>
                                </div>

                                <h4>
                                    Optimisation SEO
                                </h4>

                                <p>
                                    Optimisation des sites afin d'améliorer
                                    leur visibilité sur les moteurs de recherche.
                                </p>

                            </div>
                        </div>

                    </div>


                    {{-- Bouton retour --}}
                    <div class="text-center mt-4">

                        <a href="{{ route('services') }}"
                           class="tp-common-btn">

                            Retour aux Services

                            <span>
                                <i class="fal fa-arrow-right"></i>
                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>

@endsection