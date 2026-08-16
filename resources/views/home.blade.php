@extends('layout')

@section('content')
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
                              <li><a href="#">Anglais</a> </li>
                              <li><a href="#">Arabic</a> </li>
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
                 <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Supreme IT" style="height: 60px;">
                     </div>
                  </div>
                  <div class="col-xl-6 d-none d-xl-block">
                 @include('partials.navbar')
                  </div>
                  <div class="col-xl-3 d-none d-xl-block">
                     <div class="d-flex justify-content-end">
                        <div class="tp-it-header__main-cta">
                           <span><i class="fas fa-envelope-open"></i> Support Email</span>
                           <b><a href="mailto:info@gencio.com">contact@supremeit.ma</a></b>
                        </div>
                     </div>

                  </div>
                  <div class="col-9 d-xl-none">
                     <div class="tp-header-search-nav d-flex justify-content-end">
                        <div class="tp-header-search p-relative">
                           <form action="#" method="POST">
                              <input type="text" placeholder="Keyword...">
                              <button type="submit"><i class="fal fa-search"></i></button>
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
            <img src="assets/img/hero/nav-parrten-top.png" alt="">
         </div>
         <div class="tp-offcanvas__top tp-border-bottom pb-30 mb-30">
            <div class="tp-offcanvas-close">
               <span><i class="fal fa-times"></i></span>
            </div>
            <div class="tp-offcanvas__logo mb-50">
               <a href="index.html"><img src="assets/img/logo/black-logo.png" alt="sticky-logo"></a>
            </div>
           Nous accompagnons les entreprises dans leur transformation digitale grâce à des solutions web innovantes
            <div class="tp-offcanvas__social">
               <span> <a href="#"><i class="fab fa-facebook-f"></i></a></span>
               <span> <a href="#"><i class="fab fa-twitter"></i></a></span>
               <span> <a href="#"><i class="fab fa-behance"></i></a></span>
               <span> <a href="#"><i class="fab fa-youtube"></i></a></span>
            </div>
         </div>
         <div class="tp-offcanvas__widget mb-40 d-none d-xl-block">
            <h3 class="tp-footer__widget-title mb-35">
               Contactez-nous
            </h3>
            <div class="tp-offcanvas-cta d-flex align-items-center tp-border-bottom pb-20  mb-30">
               <span class="icon mr-20"><img src="assets/img/icons/ofp-phone.png" alt=""></span>
               <span>
                  <span class="d-block mb-0">Numéro de téléphone</span>
                  <b><a href="callto:0002229090"> Appelez-nous: 000-222-9090 </a></b>
               </span>
            </div>

            <div class="tp-offcanvas-cta d-flex align-items-center tp-border-bottom pb-20 mb-30">
               <span class="icon mr-20"><img src="assets/img/icons/ofc-mail-icon.png" alt=""></span>
               <span>
                  <span class="d-block mb-0">Email address</span>
                  <b><a href="mailto:info@webmail.com"> info@webmail.com </a></b>
               </span>
            </div>
            <div class="tp-offcanvas-cta d-flex align-items-center pb-20  mb-30">
               <span class="icon mr-20"><img src="assets/img/icons/ofc-locaiton.png" alt=""></span>
               <span>
                   <span class="d-block mb-0">1300 Don City, NYC</span>
                  <b><a href="callto:0002229090"> Call Us: 000-222-9090 </a></b>
               </span>
            </div>
         </div>
         <div class="tp-mobile-menu">
         </div>
         <div class="tp-offcanvas__bottom mt-80 d-none d-lg-block">
            <p>Our team applies its wide ranging in
               experience to determining.</p>
            <div class="tp-offcanvas-btn-wrapper">
               <a href="#" class="tp-common-btn">get in touch
                  <span>
                     <i class="fal fa-long-arrow-right"></i>
                     <i class="fal fa-long-arrow-right"></i>
                  </span>
               </a>
            </div>
         </div>

         <div class="offc-bottom-pattern">
            <img src="assets/img/hero/nav-parrten-botoom.png" alt="">
         </div>
      </div>
   </div>
   <div class="body-overlay"></div>

   <!-- back to top start  -->
   <a href="#main-wrapper" id="tp-backto-top" class="tp-back-to-top show">
      <span>
         <i class="fal fa-angle-double-up"></i>
      </span>
  </a>
  <!-- back to top end  -->
   <main>
     <!-- slider start -->
<div class="tp-it-slider-area">
    <div class="swiper-container ptg-slider-active">
        <div class="swiper-wrapper">

            <!-- Hero 1 -->
            <div class="tp-it-slider it-slider-height fix swiper-slide"
                data-background="{{ asset('assets/img/slider/hero-1.jpg') }}">

                <div class="container">
                    <div class="row align-items-center">

                        <!-- Texte -->
                        <div class="col-lg-6 col-12">
                            <div class="it-slider__content">

                                <h2 class="it-slider__content-title mb-20"
    data-animation="tpfadeUp"
    data-delay=".5s"
    style="font-size:53px; line-height:1.2; margin-top:40px;">
    Des solutions informatiques innovantes pour votre entreprise
</h2>

                                <p class="mb-50"
                                   data-animation="tpfadeUp"
                                   data-delay=".6s">
                                    Supreme IT accompagne les entreprises avec des solutions en
                                    développement web, applications, réseaux, cybersécurité et
                                    transformation digitale.
                                </p>

                                <a href="{{ url('/contact') }}"
                                   class="tp-slider-btn orange-chat-color tp-btn-hover alt-color alt-bg-orange"
                                   data-animation="tpfadeUp"
                                   data-delay=".9s">

                                    <span class="mr-10">
                                        <i class="fas fa-comments"></i>
                                        <i class="fas fa-comments"></i>
                                    </span>

                                    Demander un devis
                                    <b></b>
                                </a>

                            </div>
                        </div>

                        <!-- Colonne droite vide (pas d'image) -->
                        <div class="col-lg-6 d-none d-lg-block"></div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
<!-- slider end -->

     

      <!-- about start  -->
      <div class="tp-it-about theme-bg-2 pt-120 pb-90">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-6">
                  <div class="tp-it-about-info mb-30">
                     <div class="section-title-wraper tp-border-bottom mb-40">
                        <div class="tp-section">
                           <span class="tp-section__subtitle vogue-text-color white-bg mb-15 wow tpfadeUp"><i
                                 class="before-border"></i> À propos de Supreme IT
                              </span>
                           <h2 class="tp-section__title vogue-text-color mb-30 wow tpfadeUp" data-wow-delay=".3s"> Des solutions informatiques<br>
                              innovantes pour votre entreprise</h2>
                           <p class="wow tpfadeUp" data-wow-delay=".4s">Supreme IT accompagne les entreprises dans leur transformation numérique en proposant des solutions fiables, performantes et adaptées à leurs besoins. Notre objectif est d'améliorer votre productivité tout en 
                              garantissant la sécurité de vos systèmes.</p>
                        </div>
                     </div>
                     <div class="tp-it-author-info wow tpfadeUp" data-wow-delay=".5s">
                        <p>   Nous mettons notre expertise au 
                           service de votre réussite grâce à des solutions informatiques sur mesure, un accompagnement personnalisé et un support technique de qualité.
</p>
      
                     </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-it-about-right mb-30 wow tpfadeUp">
                <img src="{{ asset('assets/img/slider/slider2-team.png') }}"
     alt="Équipe Supreme IT"
     style="width:100%; max-width:100%; height:auto;">
               </div>
            </div>
         </div>
      </div>
<div class="tp-it-brand vogue-bg pt-100 pb-100">
    <div class="container">

        <div class="it-breand-title text-center mb-60">
            <span>Ils nous font confiance</span>
        </div>

        <div style="
            display:flex;
            justify-content:center;
            align-items:center;
            gap:50px;
            flex-wrap:wrap;">

            <!-- CIH -->
            <div style="
                width:190px;
                height:120px;
                background:#fff;
                border-radius:10px;
                display:flex;
                justify-content:center;
                align-items:center;">

                <img src="{{ asset('assets/img/brand/cih.png') }}"
                     alt="CIH Bank"
                     style="max-width:150px; max-height:80px;">
            </div>

            <!-- COLAIMO -->
            <div style="
                width:190px;
                height:120px;
                background:#fff;
                border-radius:10px;
                display:flex;
                justify-content:center;
                align-items:center;">

                <img src="{{ asset('assets/img/brand/colaimo.png') }}"
                     alt="Colaimo"
                     style="max-width:150px; max-height:80px;">
            </div>

            <!-- ASTRAZENECA -->
            <div style="
                width:190px;
                height:120px;
                background:#fff;
                border-radius:10px;
                display:flex;
                justify-content:center;
                align-items:center;">

                <img src="{{ asset('assets/img/brand/astrazeneca.png') }}"
                     alt="AstraZeneca"
                     style="max-width:150px; max-height:80px;">
            </div>
<!-- ATTIJARIWAFA BANK -->
<div style="
    width:190px;
    height:120px;
    background:#fff;
    border-radius:10px;
    display:flex;
    justify-content:center;
    align-items:center;">

    <img src="{{ asset('assets/img/brand/attijariwafa.png') }}"
         alt="Attijariwafa Bank"
         style="max-width:150px; max-height:80px;">
</div>
        </div>

    </div>
</div>
       <!-- about end  -->

<!-- portfolio start -->
<div class="tp-it-portfolio pt-120 pb-120">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="section-title-wraper pb-80">
               <div class="tp-section text-center">
                  <span class="tp-section__subtitle vogue-text-color white-bg mb-15 wow tpfadeUp">
                     <i class="before-border"></i>
                     Portfolio
                     <i class="after-border"></i>
                  </span>
                  <h2 class="tp-section__title vogue-text-color wow tpfadeUp" data-wow-delay=".3s">
                     Découvrez quelques-uns de nos projets
                  </h2>
               </div>
            </div>
         </div>
      </div>

      <div class="row">

         <!-- Projet 1 -->
         <div class="col-lg-6 col-xl-4">
            <div class="tp-porffolio-wrapper mb-30">
               <div class="it-portfolio-item wow tpfadeUp" data-wow-delay=".3s">
                  <div class="it-portfolio-item__thumb w-img p-relative">
                     <img src="assets/img/portfolio/it-pt-1 (3).jpg" alt="">
                     <div class="it-portfolio-item__thumb-logo">
                        <img src="assets/img/portfolio/logo/pt-logo-1.png" alt="">
                     </div>
                  </div>

                  <div class="it-portfolio-item__content it-pt-border">
                     <div class="it-portfolio-item__meta">
                        <a href="#">Développement Web,</a>
                        <a href="#">Application Métier</a>
                     </div>

                     <h3 class="it-portfolio-item__title">
                        <a href="portfolio-2.html">
                           Plateforme de gestion d'entreprise
                        </a>
                     </h3>

                     <p class="mb-20">
                        Une solution web permettant de gérer les activités,
                        les clients et les ressources de l'entreprise.
                     </p>
                  </div>
               </div>

               <div class="tp-pt-full-btn">
               <a href="{{ route('portfolio.show', 5) }}" class="it-portfolio-item__btn">
   Voir le projet
   <span class="mt-5">
      <i class="fal fa-long-arrow-right"></i>
      <i class="fal fa-long-arrow-right"></i>
   </span>
</a>
               </div>
            </div>
         </div>

         <!-- Projet 2 -->
         <div class="col-lg-6 col-xl-4">
            <div class="tp-porffolio-wrapper mb-30">
               <div class="it-portfolio-item wow tpfadeUp" data-wow-delay=".4s">
                  <div class="it-portfolio-item__thumb w-img p-relative">
                     <img src="assets/img/portfolio/it-pt-2 (2).jpg" alt="">
                     <div class="it-portfolio-item__thumb-logo">
                        <img src="assets/img/portfolio/logo/pt-logo-2.png" alt="">
                     </div>
                  </div>

                  <div class="it-portfolio-item__content it-pt-border">
                     <div class="it-portfolio-item__meta">
                        <a href="#">Développement Web,</a>
                        <a href="#">Site Vitrine</a>
                     </div>

                     <h3 class="it-portfolio-item__title">
                        <a href="portfolio-2.html">
                           Site web professionnel pour une entreprise
                        </a>
                     </h3>

                     <p class="mb-20">
                        Un site moderne et responsive conçu pour améliorer
                        la visibilité et l'image de l'entreprise.
                     </p>
                  </div>
               </div>

               <div class="tp-pt-full-btn">
                
                  <a href="{{ route('portfolio.show', 6) }}" class="it-portfolio-item__btn">
    Voir le projet
    <span class="mt-5">
        <i class="fal fa-long-arrow-right"></i>
        <i class="fal fa-long-arrow-right"></i>
    </span>
</a>
               </div>
            </div>
         </div>

         <!-- Projet 3 -->
         <div class="col-lg-6 col-xl-4">
            <div class="tp-porffolio-wrapper mb-30">
               <div class="it-portfolio-item wow tpfadeUp" data-wow-delay=".5s">
                  <div class="it-portfolio-item__thumb w-img p-relative">
                     <img src="assets/img/portfolio/it-pt-3 (2).jpg" alt="">
                     <div class="it-portfolio-item__thumb-logo">
                        <img src="assets/img/portfolio/logo/pt-logo-3.png" alt="">
                     </div>
                  </div>

                  <div class="it-portfolio-item__content it-pt-border">
                     <div class="it-portfolio-item__meta">
                        <a href="#">Cybersécurité,</a>
                        <a href="#">Infrastructure</a>
                     </div>

                     <h3 class="it-portfolio-item__title">
                        <a href="portfolio-2.html">
                           Sécurisation des systèmes informatiques
                        </a>
                     </h3>

                     <p class="mb-20">
                        Protection des réseaux et des données grâce à des
                        solutions fiables contre les cybermenaces.
                     </p>
                  </div>
               </div>

               <div class="tp-pt-full-btn">
                
                  <a href="{{ route('portfolio.show', 7) }}" class="it-portfolio-item__btn">
    Voir le projet
    <span class="mt-5">
        <i class="fal fa-long-arrow-right"></i>
        <i class="fal fa-long-arrow-right"></i>
    </span>
</a>
               </div>
            </div>
         </div>

      </div>

      <div class="row">
         <div class="col-12">
            <div class="it-portfolio-btn-wrapper text-center mt-20">
              
                  <a href="{{ route('portfolio') }}" class="tp-border-btn vogue-text-color tp-btn-hover alt-bg-orange">
    Voir toutes nos réalisations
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
<!-- portfolio end -->
     

      <!-- testimonial start  -->
<div class="tp-it-testimonial fix pb-120">
   <div class="it-testi-wraper theme-bg-2 pt-120 pb-125">
      <div class="container">
         <div class="row">
            <div class="col-12 col-md-8">
               <div class="section-title-wraper">
                  <div class="tp-section">
                     <span class="tp-section__subtitle vogue-text-color white-bg mb-15">
                        <i class="before-border"></i>
                        Témoignages
                     </span>
                     <h2 class="tp-section__title vogue-text-color mb-70">
                        Ce que disent nos clients
                     </h2>
                  </div>
               </div>
            </div>

            <div class="col-md-4 d-none d-md-block">
               <div class="it-testi-navigation text-end p-relative pt-40">
                  <div class="it-testi-button-prev">
                     <i class="fal fa-long-arrow-left"></i>
                  </div>
                  <div class="it-testi-button-next">
                     <i class="fal fa-long-arrow-right"></i>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="container">
      <div class="tp-it-testi-active swiper-container">
         <div class="swiper-wrapper">

            <!-- Témoignage 1 -->
            <div class="it-testimonial swiper-slide">
               <div class="it-testimonial-box p-relative" style="min-height:260px;">
                  <div class="it-testimonial-box__ratting">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fal fa-star"></i>
                  </div>

                 <div class="it-testimonial-box__review">
   “ Supreme IT a modernisé notre infrastructure avec professionnalisme.
   Une équipe réactive et toujours à l'écoute. ”
</div>

                  <div class="it-testimonial-bg">
                     <img src="{{ asset('assets/img/testimonial/testi-icon-bg.png') }}" alt="">
                  </div>
               </div>

               <div class="tp-testimonial-reviewer d-flex align-items-center ml-40">
                  <div class="it-tesi-reviewer-name">
                     <h4 class="mb-5 vogue-text-color">Imade Rezzouk</h4>
                     <span>Directeur d'entreprise</span>
                  </div>
               </div>
            </div>

            <!-- Témoignage 2 -->
            <div class="it-testimonial swiper-slide">
               <div class="it-testimonial-box p-relative" style="min-height:260px;">
                  <div class="it-testimonial-box__ratting">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fal fa-star"></i>
                  </div>

                  <div class="it-testimonial-box__review">
                     “ Les solutions de Supreme IT ont renforcé la sécurité de nos systèmes
                     et amélioré notre productivité au quotidien. ”
                  </div>

                  <div class="it-testimonial-bg">
                     <img src="{{ asset('assets/img/testimonial/testi-icon-bg.png') }}" alt="">
                  </div>
               </div>

               <div class="tp-testimonial-reviewer d-flex align-items-center ml-40">
                  <div class="it-tesi-reviewer-name">
                     <h4 class="mb-5 vogue-text-color">Sara El Idrissi</h4>
                     <span>Responsable informatique</span>
                  </div>
               </div>
            </div>

            <!-- Témoignage 3 -->
            <div class="it-testimonial swiper-slide">
               <div class="it-testimonial-box p-relative" style="min-height:260px;">
                  <div class="it-testimonial-box__ratting">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fal fa-star"></i>
                  </div>

                  <div class="it-testimonial-box__review">
                     “ Une équipe compétente et efficace qui nous accompagne
                     avec des solutions fiables et un excellent niveau de qualité. ”
                  </div>

                  <div class="it-testimonial-bg">
                     <img src="{{ asset('assets/img/testimonial/testi-icon-bg.png') }}" alt="">
                  </div>
               </div>

               <div class="tp-testimonial-reviewer d-flex align-items-center ml-40">
                  <div class="it-tesi-reviewer-name">
                     <h4 class="mb-5 vogue-text-color">Zakaria Amrani</h4>
                     <span>Chef de projet</span>
                  </div>
               </div>
            </div>

         </div>
      </div>
   </div>
</div>
<!-- testimonial end -->
<!-- it cta area start -->
<div class="it-cta-area pb-115">
    <div class="container">
        <div class="tp-border-top pt-120"></div>

        <div class="row">

            <!-- LEFT -->
            <div class="col-lg-6 wow tpfadeUp" data-wow-delay=".3s">

                <div class="it-cta__title">
                    <div class="section-title-wraper">
                        <div class="tp-section">

                            <span class="tp-section__subtitle vogue-text-color white-bg mb-15">
                                <i class="before-border"></i>
                                Contactez-nous
                            </span>

                            <h2 class="tp-section__title vogue-text-color mb-45">
                                Vous avez un projet ? <br>
                                Parlons-en ensemble.
                            </h2>

                        </div>
                    </div>
                </div>

                <div class="it-cta__info">

                    <span>
                        <i class="fas fa-phone"></i>
                        <a href="tel:+212690963532">
                            +212 6 90 9635 32
                        </a>
                    </span>

                    <span>
                        <i class="fas fa-map-marker-alt"></i>
                        Oujda, Maroc
                    </span>

                    <span>
                        <i class="fas fa-envelope-open"></i>
                        <a href="mailto:contact@supremeit.ma">
                            contact@supremeit.ma
                        </a>
                    </span>

                    <span>
                        <i class="fas fa-clock"></i>
                        Lun-ven : 09:00 - 18:00
                    </span>

                </div>
            </div>


            <!-- FORM -->
            <div class="col-lg-6">

                <div class="it-cta-form wow tpfadeUp" data-wow-delay=".4s">

                    <form action="{{ route('contact.store') }}" method="POST">

                        @csrf

                        <div class="row">

                            <!-- NOM -->
                            <div class="col-lg-6">
                                <div class="input-item">
                                    <span>
                                        <i class="fas fa-user"></i>
                                    </span>

                                    <input
                                        type="text"
                                        name="nom"
                                        placeholder="Nom complet"
                                        required>
                                </div>
                            </div>


                            <!-- EMAIL -->
                            <div class="col-lg-6">
                                <div class="input-item">
                                    <span>
                                        <i class="fas fa-envelope-open"></i>
                                    </span>

                                   <input type="email" name="email" placeholder="Adresse email" required>
                                </div>
                            </div>


                            <!-- TELEPHONE -->
                            <div class="col-lg-6">
                                <div class="input-item">
                                    <span>
                                        <i class="fas fa-phone"></i>
                                    </span>

                                    <input
                                        type="tel"
                                        name="telephone"
                                        placeholder="Téléphone">
                                </div>
                            </div>


                            <!-- SERVICE -->
                            <div class="col-lg-6">
                                <div class="input-item">

                                    <span>
                                        <i class="fas fa-book"></i>
                                    </span>
<select name="sujet" required>
    <option value="" selected disabled>Choisissez un service</option>
    <option value="Développement Web">Développement Web</option>
    <option value="Cybersécurité">Cybersécurité</option>
    <option value="Conseil Informatique">Conseil Informatique</option>
</select>
                                </div>
                            </div>


                            <!-- MESSAGE -->
                            <div class="col-12">
                                <div class="input-item-textarea">

                                    <span>
                                        <i class="fas fa-pen"></i>
                                    </span>

                                    <textarea
                                        name="message"
                                        placeholder="Décrivez votre projet"
                                        required></textarea>

                                </div>


                                <!-- BUTTON -->
                                <button
                                    type="submit"
                                    class="it-cta-form-submit border-0">

                                    Envoyer la demande

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</div>
<!-- it cta area end -->

      <div class="tp-it-blog theme-bg-2 pt-120 pb-90">
         <div class="container">
            <div class="row">
               <div class="row">
                  <div class="col-12">
                     <div class="section-title-wraper pb-80">
                        <div class="tp-section text-center">
                           <span class="tp-section__subtitle vogue-text-color white-bg mb-15 wow tpfadeUp"><i
                                 class="before-border"></i>
                               Actualités <i class="after-border"></i></span>
                           <h2 class="tp-section__title vogue-text-color wow tpfadeUp">Nos actualités & conseils</h2>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-xl-4 col-lg-6">
                  <div class="it-blog mb-30 wow tpfadeUp" data-wow-delay=".3s" >
                     <div class="it-blog__thumb w-img">
                        <div class="fix">
                          <img src="{{ asset('assets/img/blog/blog-1.jpg') }}" alt="">
                        </div>
                        <div class="it-blog-date">
                           <span><b>24</b> Nov</span>
                        </div>
                     </div>
                     <div class="it-blog-info white-bg">
                        <div class="it-blog__meta">
                           <span><a href="#"><b class="it-blog-cta">Technology</b></a></span>
                           <span><a href="#"> / Par <b>Supreme IT</b></a> </span>
                        </div>
                        <h3 class="it-blog__title"><a href="blog.html">
                              Les tendances du numérique pour les entreprises
                                </a>
</h3> 
                        <p class="m-0">   Découvrez les dernières innovations technologiques qui permettent aux entreprises
                            d'améliorer leur productivité, leur sécurité et leur transformation digitale.</p>
                     </div>
                  </div>
               </div>
               <div class="col-xl-4 col-lg-6">
                  <div class="it-blog mb-30 wow tpfadeUp" data-wow-delay=".4s" >
                     <div class="it-blog__thumb w-img">
                        <div class="fix">
                           <img src="{{ asset('assets/img/blog/blog-2.jpg') }}" alt="">
                        </div>
                        <div class="it-blog-date">
                           <span><b>16</b> Dec</span>
                        </div>
                     </div>
                     <div class="it-blog-info white-bg">
                        <div class="it-blog__meta">
                           <span><a href="#"><b class="it-blog-cta">Cybersécurité</b></a></span>
                           <span><a href="#">  / Par <b>Supreme IT</b></a> </span>
                        </div>
                        <h3 class="it-blog__title"><a href="blog.html"> Comment protéger efficacement vos données ? </a></h3>
                        <p class="m-0">
                          Adoptez les bonnes pratiques en matière de cybersécurité afin de protéger vos informations et celles de vos clients contre les menaces numériques. …</p>
                     </div>
                  </div>
               </div>
               <div class="col-xl-4 col-lg-6">
                  <div class="it-blog mb-30 wow tpfadeUp" data-wow-delay=".5s" >
                     <div class="it-blog__thumb w-img">
                        <div class="fix">
                          <img src="{{ asset('assets/img/blog/blog-3.jpg') }}" alt="">
                        </div>
                        <div class="it-blog-date">
                           <span><b>10</b> Nov</span>
                        </div>
                     </div>
                     <div class="it-blog-info white-bg">
                        <div class="it-blog__meta">
                           <span><a href="#"><b class="it-blog-cta">Développement Web</b></a></span>
                           <span><a href="#"> / Par <b>Supreme IT</b></a> </span>
                        </div>
                        <h3 class="it-blog__title"><a href="blog.html">  Pourquoi investir dans un site web professionnel ?</a></h3>
                        <p class="m-0">Un site web moderne améliore votre visibilité, renforce votre image de marque et facilite la communication avec vos clients.
</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

   </main>
   
<footer>
   <div class="bs-footer it-footer white-bg" data-background="assets/img/footer/footer-patter.png">
      <div class="container">
         <div class="bs-footer__main pb-10 pt-80 tp-border-bottom">
            <div class="row justify-content-center">
               <div class="col-xl-3 col-md-6">
                  <div class="tp-footer__widget mb-40">
                
                   
                     <p class="pr-40">
                         Supreme IT accompagne les entreprises avec des solutions informatiques innovantes,
   fiables et adaptées à leurs besoins afin d'accélérer leur transformation digitale.
                  </div>
                  <div class="da-footer__top-social mb-30">
                     <span> <a href="#"><i class="fab fa-facebook-f"></i></a></span>
                     <span> <a href="#"><i class="fab fa-twitter"></i></a></span>
                     <span> <a href="#"><i class="fab fa-behance"></i></a></span>
                     <span> <a href="#"><i class="fab fa-youtube"></i></a></span>
                  </div>
               </div>
               <div class="col-xl-3 col-md-6">
                  <div class="tp-footer__widget mb-40">
                     <h3 class="tp-footer__widget-title mb-35">
                        Entreprise
                     </h3>
                     <ul id="company">
                       <li><a href="{{ url('/about') }}">À propos</a></li>
                       <li><a href="{{ url('/services') }}">Services</a></li>
                       <li><a href="{{ url('/portfolio') }}">Portfolio</a></li>
                       <li><a href="{{ url('/contact') }}">Contact</a></li>
                       
            
                        
                     </ul>
                  </div>
               </div>
               <div class="col-xl-2 col-md-6">
                  <div class="tp-footer__widget mb-40">
                     <h3 class="tp-footer__widget-title mb-35">
                        Services
                     </h3>
                     <ul>
                        <li><a href="#">Conseil en informatique</a></li>
                        <li><a href="#">Développement Web</a></li>
                        <li><a href="#">Développement d'applications</a></li>
                       <li><a href="#">Cybersécurité & Protection des données</a></li>
                        <li><a href="#">Réseaux & Infrastructure</a></li>
                        <li><a href="#">Transformation digitale</a></li>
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
                              <span><a href="#"><b class="ft-blog-cta">Technologie</b></a></span>
                              <span><a href="#"> / Par Supreme IT</b></a> </span>
                           </div>
                           <h5 class="footer-blog-info-title"><a href="blog.html"> Les tendances du numérique pour les entreprises
                                 </a></h5>
                        </div>
                     </div>
                     <div class="mb-25">
                        <div class="tp-border-bottom"></div>
                     </div>
                     <div class="footer-blog-feed d-flex mb-20">
                        
                        <div class="footer-blog-info pt-5">
                           <div class="footer-blog-info-meta mb-10">
                              <span><a href="#"><b class="ft-blog-cta">Technologie</b></a></span>
                              <span><a href="#"> / Par <b> Supreme IT</b></a> </span>
                           </div>
                           <h5 class="footer-blog-info-title"><a href="blog.html">Comment renforcer la cybersécurité de votre entreprise ?
                                </a></h5>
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
                     <span>© 2026 Supreme IT.  <a href="#">Tous droits réservés.</a> - 2026</span>
                  </div>
               </div>
               <div class="col-md-4 d-none d-md-block">
                  <div class="tp-footer-menu text-end">
                     <ul>
                       <li><a href="{{ url('/about') }}">À propos</a></li>
                       <li><a href="{{ url('/contact') }}">Contact</a></li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</footer>


<!-- JS here -->
<script src="assets/js/jquery.js"></script>
<script src="assets/js/waypoints.js"></script>
<script src="assets/js/modernizr.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/meanmenu.js"></script>
<script src="assets/js/swiper-bundle.js"></script>
<script src="assets/js/slick.js"></script>
<script src="assets/js/magnific-popup.js"></script>
<script src="assets/js/counterup.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/nice-select.js"></script>

<script src="assets/js/tilt.jquery.min.js"></script>
<script src="assets/js/isotope-pkgd.js"></script>
<script src="assets/js/imagesloaded-pkgd.js"></script>
<script src="assets/js/ajax-form.js"></script>
<script src="assets/js/headline.js"></script>
<script src="assets/js/main.js"></script>

@endsection