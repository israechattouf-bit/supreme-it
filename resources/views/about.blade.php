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
                     <a href="{{ url('/') }}">
    <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Supreme IT" style="height: 60px;">
</a>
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
                           <form action="#">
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
           <p>Supreme IT accompagne les entreprises dans leur transformation digitale grâce à des solutions informatiques innovantes.</p>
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
                  <span class="d-block mb-0">Phone number</span>
                  <b><a href="callto:0002229090"> Call Us: 000-222-9090 </a></b>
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
                   <span class="d-block mb-0">Oujda,Maroc</span>
                  <b><a href="callto:0002229090"> +212 6 90 9635 32 </a></b>
               </span>
            </div>
         </div>
         <div class="tp-mobile-menu">
         </div>
         <div class="tp-offcanvas__bottom mt-80 d-none d-lg-block">
            <p>Notre équipe est à votre écoute pour répondre à vos besoins et vous 
               accompagner dans tous vos projets numériques.
               </p>
            <div class="tp-offcanvas-btn-wrapper">
               <a href="#" class="tp-common-btn">Demander un devis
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
   <!-- off canvas area  -->
   <main>
   <!-- breadcrumb area start -->
   <div class="breadcrumb__area theme-bg pt-120 pb-120"
      data-background="{{ asset('assets/img/breadcrumb/breadcrumb-bg.png') }}">

      <div class="container">
         <div class="row">
            <div class="col-xxl-12">
               <div class="breadcrumb__content p-relative z-index-1">

                  <div class="breadcrumb__list mb-10">
                     <span><a href="{{ url('/') }}">Accueil</a></span>
                     <span class="dvdr dvdr-line"></span>
                     <span class="tp-bc-acive-menu">À propos</span>
                  </div>

                  <h3 class="breadcrumb__title">À propos de Supreme IT</h3>

               </div>
            </div>
         </div>
      </div>

   </div>
   <!-- breadcrumb area end -->
    <!-- About Section -->
<div class="law-about-area pt-120 pb-90">
    <div class="container">

        <!-- Titre -->
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="section-title-wraper text-center mb-5">

                    <div class="tp-section">

                        <h2 class="tp-section__title mb-4">
                            Nous accompagnons les entreprises <br>
                            dans leur transformation digitale
                        </h2>

                        <p class="text-grey">
                            Supreme IT accompagne les entreprises avec des solutions
                            informatiques innovantes, fiables et adaptées à leurs
                            besoins. Nous intervenons dans le développement web,
                            les applications, les réseaux, la cybersécurité et la
                            transformation digitale afin d'améliorer leur performance
                            et de soutenir leur croissance.
                        </p>

                    </div>

                </div>

            </div>
        </div>

        <!-- Grande image -->
        <div class="row">
            <div class="col-12 text-center mb-5">

                <img src="{{ asset('assets/img/about/about-1.jpg') }}"
                     class="img-fluid rounded"
                     alt="Supreme IT"
                     style="width:100%;
                            height:650px;
                            object-fit:cover;">

            </div>
        </div>

        <!-- Notre engagement -->
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="law-ab-author theme-bg p-4 text-center rounded">

                    <span class="cornblue-text-color">
                        Notre engagement
                    </span>

                    <h4 class="law-ab-auther-name text-black mb-0">
                        Équipe Supreme IT
                    </h4>

                </div>

            </div>
        </div>

    </div>
</div>
      <!-- cta are  -->
      <div class="tp-bs-cta-area pt-105 pb-120 theme-bg p-relative tp-ab-cta-overlay"
         data-background="assets/img/cta/cta-ab-bg.jpg">
         <div class="container">
            <div class="row">
               <div class="col-12">
                  <div class="bs-cta-section text-center">
                     <span class="bs-cta-section__subtitle mb-5 d-inline-block wow tpfadeUp">
                         Besoin d'un accompagnement informatique ?</span>
                     <div class="cd-intro">
                        <h3
                           class="bs-cta-section__title ca-cta-section-title cd-headline loading-bar mb-55 ca-cta-title wow tpfadeUp">
                           <span>Donnez une nouvelle dimension à votre entreprise<br>
    avec les solutions de <span>Supreme IT</span>
                          
                           <span>Consulting</span>
                        </h3>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="bs-cta-btns text-center">
                  <a href="#" class="tp-btn mr-30 wow tpfadeUp">Demander un devis<span><i class="fal fa-long-arrow-right"></i>
                        <i class="fal fa-long-arrow-right"></i></span></a>
                  <a href="#" class="tp-white-btn cronblue-g-color wow tpfadeUp"><span><i class="fab fa-google"></i>
                        <i class="fab fa-google"></i></span> Nous contacter </a>
               </div>
            </div>
         </div>
         <!-- <div class="red-nots">
            <img src="assets/img/cta/point-bg.png" alt="">
         </div> -->
         <div class="thumb-animation d-none d-lg-block">
            <div class="like-thumb z-index-11">
               <img src="assets/img/cta/like-thumb.jpg" alt="">
            </div>
            <div class="like-thumb-border z-index-11">
            </div>
         </div>
      </div>
      <!-- cta end -->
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


   
@endsection