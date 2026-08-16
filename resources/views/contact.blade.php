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
                        <a href="index.html"><img src="assets/img/logo/logo.png" alt="Supreme IT" style="height: 60px;"></a>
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
            <a href="{{ url('/') }}">
               <img src="assets/img/logo/black-logo.png" alt="Supreme IT">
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
               <img src="assets/img/icons/ofp-phone.png" alt="">
            </span>
            <span>
               <span class="d-block mb-0">Téléphone</span>
               <b><a href="tel:+212600000000">+212 6 00 00 00 00</a></b>
            </span>
         </div>

         <div class="tp-offcanvas-cta d-flex align-items-center tp-border-bottom pb-20 mb-30">
            <span class="icon mr-20">
               <img src="assets/img/icons/ofc-mail-icon.png" alt="">
            </span>
            <span>
               <span class="d-block mb-0">Adresse e-mail</span>
               <b><a href="mailto:contact@supremeit.ma">contact@supremeit.ma</a></b>
            </span>
         </div>

         <div class="tp-offcanvas-cta d-flex align-items-center pb-20 mb-30">
            <span class="icon mr-20">
               <img src="assets/img/icons/ofc-locaiton.png" alt="">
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
            Besoin d'un accompagnement pour votre projet informatique ?
            Notre équipe est à votre écoute.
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
         <img src="assets/img/hero/nav-parrten-botoom.png" alt="">
      </div>
   </div>
</div>

<div class="body-overlay"></div>
<!-- off canvas area -->
  <main>
   <!-- breadcrumb area start -->
   <div class="breadcrumb__area theme-bg pt-120 pb-120"
      data-background="assets/img/breadcrumb/breadcrumb-bg.png">
      <div class="container">
         <div class="row">
            <div class="col-xxl-12">
               <div class="breadcrumb__content p-relative z-index-1">

                  <div class="breadcrumb__list mb-10">
                     <span><a href="{{ url('/') }}">Accueil</a></span>
                     <span class="dvdr dvdr-line"></span>
                     <span class="tp-bc-acive-menu">Contact</span>
                  </div>

                  <h3 class="breadcrumb__title">
                     Contactez-nous
                  </h3>

               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- breadcrumb area end -->

    <!-- contact page info start -->
<div class="contact-page-area pt-120 pb-90 wow tpfadeUp">
   <div class="container">

      <div class="row">
         <div class="col-12">
            <div class="contact-img-1 pb-100 w-img">
             <img src="{{ asset('assets/img/cta/oft (18).png') }}" alt="Contact Supreme IT">
            </div>
         </div>
      </div>

      <div class="row">

         <div class="col-lg-2">
            <span class="say-hello">Contact</span>
         </div>

         <div class="col-lg-10">

            <div class="tp-contact-page-info">
               <h3 class="tp-section__title pb-60 mb-60 tp-border-bottom">
                  Notre équipe est à votre écoute pour répondre à vos besoins et vous accompagner dans tous vos projets informatiques.
               </h3>
            </div>

            <div class="row">

               <div class="col-lg-4">
                  <div class="contact-cta-item mb-30">
                     <b>Service commercial</b><br>
                     <a href="mailto:contact@supremeit.ma">
                        contact@supremeit.ma
                     </a><br>
                     <a href="tel:+212600000000">
                        +212 6 90 96 35 32
                     </a>
                  </div>
               </div>

               <div class="col-lg-4">
                  <div class="contact-cta-item mb-30">
                     <b>Support technique</b><br>
                     <a href="mailto:support@supremeit.ma">
                        support@supremeit.ma
                     </a><br>
                     <a href="tel:+212600000000">
                        +212 6 90 96 35 32
                     </a>
                  </div>
               </div>

               <div class="col-lg-4">
                  <div class="contact-cta-item mb-30">
                     <b>Informations générales</b><br>
                     <a href="mailto:info@supremeit.ma">
                        info@supremeit.ma
                     </a><br>
                     <a href="tel:+212600000000">
                        +212 6 90 96 35 32
                     </a>
                  </div>
               </div>

            </div>

         </div>

      </div>

   </div>
</div>
<!-- contact page info end -->

      <div class="tp-contact-map p-relative">
         <div>
            <iframe
             src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3281.0455244671202!2d-1.9222188258442536!3d34.67880048439025!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd78654a5446863b%3A0xd21a65314bb0331a!2sSUPREME%20IT%20-%20Agence%20de%20Digital%20Marketing%2C%20D%C3%A9veloppement%20Web%20et%20SEO%20.!5e0!3m2!1sfr!2sma!4v1785020880906!5m2!1sfr!2sma" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
              
         </div>
        
      </div>
   </main>
   <div class="container pt-80 pb-80">

    <h2>Contactez-nous</h2>

    <form action="{{ route('contact.store') }}" method="POST">

        @csrf

        <div style="margin-bottom:15px;">
            <label>Nom</label><br>
            <input type="text" name="nom" style="width:100%;padding:10px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Email</label><br>
            <input type="email" name="email" style="width:100%;padding:10px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Téléphone</label><br>
            <input type="text" name="telephone" style="width:100%;padding:10px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Sujet</label><br>
            <input type="text" name="sujet" style="width:100%;padding:10px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Message</label><br>
            <textarea name="message" rows="6" style="width:100%;padding:10px;"></textarea>
        </div>

        <button type="submit">
            Envoyer
        </button>

    </form>

</div>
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