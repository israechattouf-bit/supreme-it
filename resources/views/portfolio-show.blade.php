@extends('layout')

@section('content')

<!-- Portfolio Details -->
<div class="container pt-120 pb-120">

    <div class="row align-items-center">

        <!-- Image du projet -->
        <div class="col-lg-6 mb-40">
            <div class="portfolio-details-image">
                <img src="{{ asset('assets/img/portfolio/' . $portfolio->image) }}"
     alt="{{ $portfolio->titre }}"
     class="img-fluid w-100">
            </div>
        </div>

        <!-- Informations du projet -->
        <div class="col-lg-6">
            <div class="portfolio-details-content">

                <!-- Catégorie -->
                <span class="text-uppercase">
                    {{ $portfolio->categorie }}
                </span>

                <!-- Titre -->
                <h1 class="mt-20 mb-20">
                    {{ $portfolio->titre }}
                </h1>

                <!-- Description -->
                <p>
                    {{ $portfolio->description }}
                </p>

                <!-- Retour -->
                <div class="mt-40">
                    <a href="{{ route('portfolio') }}"
                       class="tp-border-btn">
                        Retour au Portfolio

                        <span>
                            <i class="fal fa-long-arrow-right"></i>
                            <i class="fal fa-long-arrow-right"></i>
                        </span>

                        <b></b>
                    </a>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection