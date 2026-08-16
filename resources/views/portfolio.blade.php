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
                        <span> <a href="#"><i class="fab fa-facebook-f"></i></a></span>
                        <span> <a href="#"><i class="fab fa-twitter"></i></a></span>
                        <span> <a href="#"><i class="fab fa-behance"></i></a></span>
                        <span> <a href="#"><i class="fab fa-youtube"></i></a></span>
                        <span> <a href="#"><i class="fab fa-linkedin"></i></a></span>
                     </div>
                  </div>

                  <div class="col-6">
                     <div class="tp-it-header__top-right text-end">
                        <div class="tp-it-header__top-right-menu">
                        </div>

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
                        <a href="{{ url('/') }}">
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


   <div class="tp-offcanvas-wrapper">

      <div class="tp-offcanvas white-bg">

         <div class="offc-top-pattern">
            <img src="{{ asset('assets/img/hero/nav-parrten-top.png') }}" alt="">
         </div>

         <div class="tp-offcanvas__top tp-border-bottom pb-30 mb-30">

            <div class="tp-offcanvas-close">
               <span>
                  <i class="fal fa-times"></i>
               </span>
            </div>

            <div class="tp-offcanvas__logo mb-50">
               <a href="{{ url('/') }}">
                  <img src="{{ asset('assets/img/logo/black-logo.png') }}"
                       alt="Supreme IT">
               </a>
            </div>

            <p>
               Supreme IT accompagne les entreprises dans leur transformation digitale
               grâce à des solutions informatiques innovantes et fiables.
            </p>

            <div class="tp-offcanvas__social">
               <span><a href="#"><i class="fab fa-facebook-f"></i></a></span>
               <span><a href="#"><i class="fab fa-linkedin-in"></i></a></span>
               <span><a href="#"><i class="fab fa-instagram"></i></a></span>
               <span><a href="#"><i class="fab fa-youtube"></i></a></span>
            </div>

         </div>


         <div class="tp-offcanvas__widget mb-40 d-none d-xl-block">

            <h3 class="tp-footer__widget-title mb-35">
               Contactez-nous
            </h3>

            <div class="tp-offcanvas-cta d-flex align-items-center tp-border-bottom pb-20 mb-30">

               <span class="icon mr-20">
                  <img src="{{ asset('assets/img/icons/ofp-phone.png') }}" alt="">
               </span>

               <span>
                  <span class="d-block mb-0">Téléphone</span>
                  <b>
                     <a href="tel:+212600000000">
                        +212 6 00 00 00 00
                     </a>
                  </b>
               </span>

            </div>


            <div class="tp-offcanvas-cta d-flex align-items-center tp-border-bottom pb-20 mb-30">

               <span class="icon mr-20">
                  <img src="{{ asset('assets/img/icons/ofc-mail-icon.png') }}" alt="">
               </span>

               <span>
                  <span class="d-block mb-0">Adresse e-mail</span>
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
                  <span class="d-block mb-0">Oujda, Maroc</span>
                  <b>Supreme IT</b>
               </span>

            </div>

         </div>


         <div class="tp-mobile-menu"></div>


         <div class="tp-offcanvas__bottom mt-80 d-none d-lg-block">

            <p>
               Découvrez nos réalisations et les projets développés
               pour accompagner nos clients vers la réussite.
            </p>

            <div class="tp-offcanvas-btn-wrapper">

               <a href="{{ url('/contact') }}" class="tp-common-btn">

                  Demander un devis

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

   </div>


   <div class="body-overlay"></div>


   <main>

      <!-- breadcrumb area start -->

      <div class="breadcrumb__area theme-bg pt-120 pb-120"
           data-background="{{ asset('assets/img/breadcrumb/breadcrumb-bg.png') }}">

         <div class="container">

            <div class="row">

               <div class="col-xxl-12">

                  <div class="breadcrumb__content p-relative z-index-1">

                     <div class="breadcrumb__list mb-10">

                        <span>
                           <a href="{{ url('/') }}">
                              Accueil
                           </a>
                        </span>

                        <span class="dvdr dvdr-line"></span>

                        <span class="tp-bc-acive-menu">
                           Portfolio
                        </span>

                     </div>

                     <h3 class="breadcrumb__title">
                        Our Portfolios
                     </h3>

                  </div>

               </div>

            </div>

         </div>

      </div>

      <!-- breadcrumb area end -->


      <!-- portfolio area start -->

      <div class="tp-portfoliop-page-area pt-120 pb-120">

         <div class="container">

            <div class="tp-portfolio-header mb-30">

               <div class="row">

                  <div class="col-12">

                     <div class="tp-pf-btn-group text-center">

                        <button class="active" data-filter="*">
                           Tous
                        </button>

                        <a href="{{ route('dev.web') }}" class="tp-btn">
                           Développement Web
                        </a>

                        <a href="{{ route('applications') }}" class="tp-btn">
                           Applications
                        </a>

                        <a href="{{ route('cybersecurite') }}" class="tp-btn">
                           Cybersécurité
                        </a>

                        <a href="{{ route('support.it') }}" class="tp-btn">
                           Support IT
                        </a>

                     </div>

                  </div>

               </div>

            </div>


            <!-- Portfolio dynamique -->

            <div class="row tp-portfolio-isotop-active">

               @foreach($portfolios as $portfolio)

                  <div class="col-12 tp-portfolio-item mb-25 w-img design consultancy">

                     <div class="pf-item-wrapper p-relative">

                        <div class="pf-single-item">

                           <a href="{{ route('portfolio.show', $portfolio->id) }}">

                              <img src="{{ asset('assets/img/portfolio/' . basename($portfolio->image)) }}"
                                   alt="{{ $portfolio->titre }}">

                           </a>

                        </div>


                        <div class="pf-single-item__info">

                           <span>
                              {{ $portfolio->categorie }}
                           </span>

                           <h3 class="pf-single-item__title">

                              <a href="{{ route('portfolio.show', $portfolio->id) }}">
                                 {{ $portfolio->titre }}
                              </a>

                           </h3>

                        </div>

                     </div>

                  </div>

               @endforeach

            </div>

            <!-- Fin Portfolio dynamique -->


            <div class="pt-istop-btn-wrapper text-center mt-30">

               <a href="{{ url('/contact') }}" class="tp-common-btn">

                  Demander un devis

                  <span>
                     <i class="fal fa-plus"></i>
                     <i class="fal fa-plus"></i>
                  </span>

               </a>

            </div>

         </div>

      </div>

      <!-- portfolio area end -->

   </main>


   <!-- footer -->

   <footer>

      <div class="bs-footer it-footer white-bg"
           data-background="{{ asset('assets/img/footer/footer-patter.png') }}">

         <div class="container">

            <div class="bs-footer__main pb-10 pt-80 tp-border-bottom">

               <div class="row justify-content-center">

                  <div class="col-xl-3 col-md-6">

                     <div class="tp-footer__widget mb-40">

                        <p class="pr-40">
                           Supreme IT accompagne les entreprises avec des solutions informatiques innovantes,
                           fiables et adaptées à leurs besoins afin d'accélérer leur transformation digitale.
                        </p>

                     </div>

                     <div class="da-footer__top-social mb-30">

                        <span>
                           <a href="#">
                              <i class="fab fa-facebook-f"></i>
                           </a>
                        </span>

                        <span>
                           <a href="#">
                              <i class="fab fa-twitter"></i>
                           </a>
                        </span>

                        <span>
                           <a href="#">
                              <i class="fab fa-behance"></i>
                           </a>
                        </span>

                        <span>
                           <a href="#">
                              <i class="fab fa-youtube"></i>
                           </a>
                        </span>

                     </div>

                  </div>


                  <div class="col-xl-3 col-md-6">

                     <div class="tp-footer__widget mb-40">

                        <h3 class="tp-footer__widget-title mb-35">
                           Entreprise
                        </h3>

                        <ul id="company">

                           <li>
                              <a href="{{ url('/about') }}">
                                 À propos
                              </a>
                           </li>

                           <li>
                              <a href="{{ url('/services') }}">
                                 Services
                              </a>
                           </li>

                           <li>
                              <a href="{{ url('/portfolio') }}">
                                 Portfolio
                              </a>
                           </li>

                           <li>
                              <a href="{{ url('/contact') }}">
                                 Contact
                              </a>
                           </li>

                        </ul>

                     </div>

                  </div>


                  <div class="col-xl-2 col-md-6">

                     <div class="tp-footer__widget mb-40">

                        <h3 class="tp-footer__widget-title mb-35">
                           Services
                        </h3>

                        <ul>

                           <li>
                              <a href="#">
                                 Conseil en informatique
                              </a>
                           </li>

                           <li>
                              <a href="#">
                                 Développement Web
                              </a>
                           </li>

                           <li>
                              <a href="#">
                                 Développement d'applications
                              </a>
                           </li>

                           <li>
                              <a href="#">
                                 Cybersécurité & Protection des données
                              </a>
                           </li>

                           <li>
                              <a href="#">
                                 Réseaux & Infrastructure
                              </a>
                           </li>

                           <li>
                              <a href="#">
                                 Transformation digitale
                              </a>
                           </li>

                        </ul>

                     </div>

                  </div>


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
                                       / Par <b>Supreme IT</b>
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


            <div class="tp-footer__bottom pt-25 pb-25">

               <div class="row align-items-center">

                  <div class="col-md-8 col-12">

                     <div class="tp-copyrigh-text text-center text-lg-start">

                        <span>
                           © 2026 Supreme IT.
                           <a href="#">
                              Tous droits réservés.
                           </a>
                           - 2026
                        </span>

                     </div>

                  </div>


                  <div class="col-md-4 d-none d-md-block">

                     <div class="tp-footer-menu text-end">

                        <ul>

                           <li>
                              <a href="{{ url('/about') }}">
                                 À propos
                              </a>
                           </li>

                           <li>
                              <a href="{{ url('/contact') }}">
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


@endsection