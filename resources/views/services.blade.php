@extends('layout')

@section('content')

<header>
   <header>
      <div class="tp-it-header">
         <div class="tp-it-header__top d-none d-lg-block">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-6">
                     <div class="tp-it-header__top-left">
                        <span>Connect Now:</span>
                        <span><a href="#"><i class="fab fa-facebook-f"></i></a></span>
                        <span><a href="#"><i class="fab fa-twitter"></i></a></span>
                        <span><a href="#"><i class="fab fa-behance"></i></a></span>
                        <span><a href="#"><i class="fab fa-youtube"></i></a></span>
                        <span><a href="#"><i class="fab fa-linkedin"></i></a></span>
                     </div>
                  </div>

```
              <div class="col-6">
                 <div class="tp-it-header__top-right text-end">
                    <div class="tp-it-header__top-right-menu"></div>

                    <div class="tp-it-header__top-right-lang">
                       <span>Français<i class="fal fa-angle-down"></i></span>
                       <ul>
                          <li><a href="#">Français</a></li>
                          <li><a href="#">Anglais</a></li>
                          <li><a href="#">Arabic</a></li>
                       </ul>
                    </div>
                 </div>
              </div>
           </div>
        </div>
     </div>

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
                          <i class="fas fa-envelope-open"></i> Support Email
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
```

   </header>

   <div class="tp-offcanvas-wrapper">
      <div class="tp-offcanvas white-bg">

```
     <div class="offc-top-pattern">
        <img src="{{ asset('assets/img/hero/nav-parrten-top.png') }}" alt="">
     </div>

     <div class="tp-offcanvas__top tp-border-bottom pb-30 mb-30">

        <div class="tp-offcanvas-close">
           <span><i class="fal fa-times"></i></span>
        </div>

        <div class="tp-offcanvas__logo mb-50">
           <a href="{{ route('home') }}">
              <img src="{{ asset('assets/img/logo/black-logo.png') }}" alt="sticky-logo">
           </a>
        </div>

        <p>We bring your ideas to better product.</p>

        <div class="tp-offcanvas__social">
           <span><a href="#"><i class="fab fa-facebook-f"></i></a></span>
           <span><a href="#"><i class="fab fa-twitter"></i></a></span>
           <span><a href="#"><i class="fab fa-behance"></i></a></span>
           <span><a href="#"><i class="fab fa-youtube"></i></a></span>
        </div>

     </div>

     <div class="tp-offcanvas__widget mb-40 d-none d-xl-block">

        <h3 class="tp-footer__widget-title mb-35">
           Get In Touch
        </h3>

        <div class="tp-offcanvas-cta d-flex align-items-center tp-border-bottom pb-20 mb-30">
           <span class="icon mr-20">
              <img src="{{ asset('assets/img/icons/ofp-phone.png') }}" alt="">
           </span>

           <span>
              <span class="d-block mb-0">Phone number</span>
              <b><a href="callto:0002229090">Call Us: 000-222-9090</a></b>
           </span>
        </div>

        <div class="tp-offcanvas-cta d-flex align-items-center tp-border-bottom pb-20 mb-30">
           <span class="icon mr-20">
              <img src="{{ asset('assets/img/icons/ofc-mail-icon.png') }}" alt="">
           </span>

           <span>
              <span class="d-block mb-0">Email address</span>
              <b>
                 <a href="mailto:contact@supremeit.ma">
                    contact@supremeit.ma
                 </a>
              </b>
           </span>
        </div>

        <div class="tp-offcanvas-cta d-flex align-items-center pb-20 mb-30">
           <span class="icon mr-20">
              <img src="{{ asset('assets/img/icons/ofc-locaiton.png') }}" alt="">
           </span>

           <span>
              <span class="d-block mb-0">Supreme IT</span>
              <b>Morocco</b>
           </span>
        </div>

     </div>

     <div class="tp-mobile-menu"></div>

     <div class="tp-offcanvas__bottom mt-80 d-none d-lg-block">
        <p>Our team applies its wide ranging experience to determining.</p>

        <div class="tp-offcanvas-btn-wrapper">
           <a href="{{ route('contact') }}" class="tp-common-btn">
              Get in touch
              <span>
                 <i class="fal fa-long-arrow-right"></i>
                 <i class="fal fa-long-arrow-right"></i>
              </span>
           </a>
        </div>
     </div>

     <div class="offc-bottom-pattern">
        <img src="{{ asset('assets/img/hero/nav-parrten-botoom.png') }}" alt="">
     </div>

  </div>
```

   </div>

   <div class="body-overlay"></div>

   <main>

```
  <!-- Breadcrumb -->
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

                    <span class="tp-bc-acive-menu">
                       Services
                    </span>
                 </div>

                 <h3 class="breadcrumb__title">
                    Nos Services
                 </h3>

              </div>
           </div>
        </div>
     </div>

  </div>
  <!-- Breadcrumb end -->


<!-- SERVICES -->
<div class="tp-bs-service pb-55 tp-border-bottom pt-35">

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5">

        @foreach($services as $service)

            <div class="col">

             @php
    $serviceRoute = match($service->titre) {
        'Développement Web' => route('service.web'),
        'Design UI / UX' => route('service.uiux'),
        'Développement d\'applications' => route('service.applications'),
        'Conseil Informatique' => route('service.conseil'),
        'Support Technique' => route('service.support'),
        default => route('service.show', $service->id),
    };
@endphp

<a href="{{ $serviceRoute }}"
   class="text-decoration-none text-dark d-block h-100">

                    <div class="tp-bs-service-box text-center pt-40 pb-40 px-3 mb-25 wow tpfadeRight h-100"
                         data-wow-delay=".2s">

                        <div class="tp-bs-sv-icon mb-25">
@php
    $serviceIcon = match($service->titre) {
        'Développement Web' => 'service-icon-1.png',
        'Design UI / UX' => 'service-icon-2.png',
        'Développement d\'applications' => 'service-icon-3.png',
        'Conseil Informatique' => 'service-icon-4.png',
        'Support Technique' => 'service-icon-5.png',
        default => 'service-icon-1.png',
    };
@endphp

<img src="{{ asset('assets/img/services/icon/' . $serviceIcon) }}"
     alt="{{ $service->titre }}">
                        </div>

                        <h3 class="tp-bs-sv-title mb-3">
                            {{ $service->titre }}
                        </h3>

                        <p>
                            {{ $service->description }}
                        </p>

                    </div>

                </a>

            </div>

        @endforeach

    </div>

</div>
<!-- SERVICES END -->


  <!-- Pourquoi choisir Supreme IT -->
  <div class="tp-bs-choose pt-100 pb-80">

     <div class="container">

        <div class="row justify-content-center mb-5">

           <div class="col-lg-8 text-center">

              <span class="text-primary fw-bold">
                 Pourquoi nous choisir ?
              </span>

              <h2 class="mt-3 mb-3">
                 Pourquoi choisir Supreme IT ?
              </h2>

              <p>
                 Nous accompagnons les entreprises dans leur transformation numérique
                 grâce à des solutions fiables, innovantes et adaptées à leurs besoins.
              </p>

           </div>

        </div>


        <div class="row">

           <!-- Équipe -->
           <div class="col-lg-3 col-md-6 mb-4">

              <div class="tp-bs-service-box text-center pt-40 pb-40 h-100">

                 <div class="tp-bs-sv-icon mb-3">
                    <i class="fas fa-users fa-3x text-primary"></i>
                 </div>

                 <h4>
                    Équipe qualifiée
                 </h4>

                 <p>
                    Une équipe expérimentée dédiée à la réussite de vos projets.
                 </p>

              </div>

           </div>


           <!-- Solutions -->
           <div class="col-lg-3 col-md-6 mb-4">

              <div class="tp-bs-service-box text-center pt-40 pb-40 h-100">

                 <div class="tp-bs-sv-icon mb-3">
                    <i class="fas fa-lightbulb fa-3x text-primary"></i>
                 </div>

                 <h4>
                    Solutions sur mesure
                 </h4>

                 <p>
                    Des solutions personnalisées adaptées à vos besoins et à votre activité.
                 </p>

              </div>

           </div>


           <!-- Technologies -->
           <div class="col-lg-3 col-md-6 mb-4">

              <div class="tp-bs-service-box text-center pt-40 pb-40 h-100">

                 <div class="tp-bs-sv-icon mb-3">
                    <i class="fas fa-laptop-code fa-3x text-primary"></i>
                 </div>

                 <h4>
                    Technologies modernes
                 </h4>

                 <p>
                    Nous utilisons des technologies récentes pour garantir performance et sécurité.
                 </p>

              </div>

           </div>


           <!-- Support -->
           <div class="col-lg-3 col-md-6 mb-4">

              <div class="tp-bs-service-box text-center pt-40 pb-40 h-100">

                 <div class="tp-bs-service-box text-center pt-40 pb-40 h-100">

                    <div class="tp-bs-sv-icon mb-3">
                       <i class="fas fa-headset fa-3x text-primary"></i>
                    </div>

                    <h4>
                       Support réactif
                    </h4>

                    <p>
                       Une assistance rapide et un accompagnement continu
                       tout au long de votre projet.
                    </p>

                 </div>

              </div>

           </div>

        </div>

     </div>

  </div>
  <!-- Pourquoi choisir end -->


  <!-- VIDEO -->
  <div class="tp-serivce-videos-blog">

     <div class="container-fluid g-0">

        <div class="row gx-0">

           <div class="col-12">

              <div class="sv-page-video-section p-relative wow tpfadeUp"
                   data-wow-delay=".3s">

                 <div class="sv-page-vd-img w-img">

                    <img src="{{ asset('assets/img/services/oft (13).png') }}"
                         alt="Supreme IT">

                 </div>

              </div>

           </div>

        </div>

     </div>

  </div>
  <!-- VIDEO END -->


  <!-- FOOTER -->
  <footer>

     <div class="bs-footer it-footer white-bg"
          data-background="{{ asset('assets/img/footer/footer-patter.png') }}">

        <div class="container">

           <div class="bs-footer__main pb-10 pt-80 tp-border-bottom">

              <div class="row justify-content-center">


                 <!-- About -->
                 <div class="col-xl-3 col-md-6">

                    <div class="tp-footer__widget mb-40">

                       <p class="pr-40">
                          Supreme IT accompagne les entreprises avec des solutions
                          informatiques innovantes, fiables et adaptées à leurs besoins
                          afin d'accélérer leur transformation digitale.
                       </p>

                    </div>

                    <div class="da-footer__top-social mb-30">

                       <span><a href="#"><i class="fab fa-facebook-f"></i></a></span>
                       <span><a href="#"><i class="fab fa-twitter"></i></a></span>
                       <span><a href="#"><i class="fab fa-behance"></i></a></span>
                       <span><a href="#"><i class="fab fa-youtube"></i></a></span>

                    </div>

                 </div>


                 <!-- Entreprise -->
                 <div class="col-xl-3 col-md-6">

                    <div class="tp-footer__widget mb-40">

                       <h3 class="tp-footer__widget-title mb-35">
                          Entreprise
                       </h3>

                       <ul id="company">

                          <li>
                             <a href="{{ route('about') }}">
                                À propos
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('services') }}">
                                Services
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('portfolio') }}">
                                Portfolio
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('contact') }}">
                                Contact
                             </a>
                          </li>

                       </ul>

                    </div>

                 </div>


                 <!-- Services -->
                 <div class="col-xl-2 col-md-6">

                    <div class="tp-footer__widget mb-40">

                       <h3 class="tp-footer__widget-title mb-35">
                          Services
                       </h3>

                       <ul>

                          <li>
                             <a href="{{ route('service.conseil') }}">
                                Conseil Informatique
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('service.web') }}">
                                Développement Web
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('service.applications') }}">
                                Développement d'applications
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('service.uiux') }}">
                                Design UI / UX
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('service.support') }}">
                                Support Technique
                             </a>
                          </li>

                       </ul>

                    </div>

                 </div>


                 <!-- Actualités -->
                 <div class="col-xl-4 col-md-6">

                    <div class="tp-footer__widget bs-pl-60 mb-40">

                       <h3 class="tp-footer__widget-title mb-35">
                          Actualités
                       </h3>

                       <div class="footer-blog-feed mb-20 d-flex align-items-center">

                          <div class="footer-blog-info pt-5">

                             <div class="footer-blog-info-meta mb-10">

                                <span>
                                   <a href="#">
                                      <b class="ft-blog-cta">
                                         Technologie
                                      </b>
                                   </a>
                                </span>

                                <span>
                                   <a href="#">
                                      / Par Supreme IT
                                   </a>
                                </span>

                             </div>

                             <h5 class="footer-blog-info-title">

                                <a href="#">
                                   Les tendances du numérique pour les entreprises
                                </a>

                             </h5>

                          </div>

                       </div>


                       <div class="mb-25">
                          <div class="tp-border-bottom"></div>
                       </div>


                       <div class="footer-blog-feed d-flex mb-20">

                          <div class="footer-blog-info pt-5">

                             <div class="footer-blog-info-meta mb-10">

                                <span>
                                   <a href="#">
                                      <b class="ft-blog-cta">
                                         Technologie
                                      </b>
                                   </a>
                                </span>

                                <span>
                                   <a href="#">
                                      / Par Supreme IT
                                   </a>
                                </span>

                             </div>

                             <h5 class="footer-blog-info-title">

                                <a href="#">
                                   Comment renforcer la cybersécurité de votre entreprise ?
                                </a>

                             </h5>

                          </div>

                       </div>

                    </div>

                 </div>

              </div>

           </div>


           <!-- Footer bottom -->
           <div class="tp-footer__bottom pt-25 pb-25">

              <div class="row align-items-center">

                 <div class="col-md-8 col-12">

                    <div class="tp-copyrigh-text text-center text-lg-start">

                       <span>
                          © 2026 Supreme IT.
                          <a href="#">Tous droits réservés.</a>
                          - 2026
                       </span>

                    </div>

                 </div>


                 <div class="col-md-4 d-none d-md-block">

                    <div class="tp-footer-menu text-end">

                       <ul>

                          <li>
                             <a href="{{ route('about') }}">
                                À propos
                             </a>
                          </li>

                          <li>
                             <a href="{{ route('contact') }}">
                                Contact
                             </a>
                          </li>

                       </ul>

                    </div>

                 </div>

              </div>

           </div>

        </div>

     </div>

  </footer>
  <!-- FOOTER END -->
```

   </main>

@endsection
