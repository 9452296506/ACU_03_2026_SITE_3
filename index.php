<!DOCTYPE html>
<html class=" w-mod-js">
<head>
    <meta charset="utf-8">
    <title>Bionetic</title>
    <meta content="El secreto del cabello sano BIONETIC" name="description">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="css/new-bladerunner.webflow.shared.32a40d248.min.css" rel="stylesheet" type="text/css" crossorigin="anonymous">
    <link href="css/new-bladerunner.webflow.6863c631741f370edf568232-678cabe7c.min.css" rel="stylesheet" type="text/css" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous">
    <link href="images/product.webp" rel="shortcut icon" type="image/x-icon">
    <link href="images/product.webp" rel="apple-touch-icon">
    <style>
        .ss-lightbox[hidden] { display: none !important; }
        /* safety для bg-case відео */
        .bg-case, .bg-case video {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
        }
    </style>
    <!-- CSS Patch For Mobile Tables In Seo Block -->
    <style>
        @media screen and (max-width: 479px) {
          .mobile-table table {
            border-collapse: separate !important;
            border: 1px solid #9c9c9c !important;
            border-radius: 12px;
            overflow: hidden;
          }
        }
    </style>
    <!-- Snippet for GSAP Courses -->
    <style>
        .horizontal-trigger {height: calc(100% - 100vh);}
    </style>
    <style>
        /* Style For Changing Next/Prev Button Styles in Mentors Swiper */ 
        .mentors-prev,
        .mentors-next {
          color: black; /* Active Stateн */
          transition: color 0.2s ease;
        }
        .mentors-prev.is-disabled,
        .mentors-next.is-disabled {
          color: #cecece; /* Inactive State */
        }
    </style>
    <style>
        /* Styles for Insta Slider  */
        @media (min-width: 992px) {
          .insta-slide {
            transition: transform 0.6s ease-in-out;
            transform: scale(1);
            z-index: 1;
          }
          .insta-slide.swiper-slide-active {
            transform: scale(1.1);
            z-index: 2;
          }
        }
    </style>
    <!-- FAQ Drpodown Comparison -->
    <style>
        .accordion-description {
          overflow: hidden;
          height: 0;
          opacity: 0;
          visibility: hidden;
          transition: height 0.2s ease, opacity 0.2s ease;
          display: block !important;
        }
        .accordion-description.open {
          opacity: 1;
          visibility: visible;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
</head>
<body>
    <div class="page-wrapper">
        <div data-w-id="743361e9-78ed-b28c-488c-ab88a29b6bbf" data-animation="default" data-collapse="medium" data-duration="400" data-easing="ease" data-easing2="ease" role="banner" class="navbar-component w-nav">
            <div class="hide">
                <div class="w-embed w-script">
                    <!-- Navbar Overlay CSS -->
                    <style>
                        .navbar-overlay {
                          position: fixed;
                          top: 0;
                          left: 0;
                          width: 100vw;
                          height: 100vh;
                          background: black; /* суцільний чорний */
                          z-index: 99;
                          pointer-events: none;
                          opacity: 0;
                          transition: opacity 0.3s ease;
                        }
                        .navbar-overlay.is-visible {
                          opacity: 0.35; /* регулюй інтенсивність затемнення */
                          pointer-events: auto;
                        }
                        .navbar-overlay { pointer-events: none; }
                    </style>
                </div>
                <div class="w-embed">
                    <!-- Hover Animation On Elements Inside Navbar -->
                    <style>
                        @media (min-width: 1200px) {
                          .navbar-link,
                          .dropdown-navbar,
                          .navbar-label,
                          .icon-dd-header-desktop {
                            transition: color 0.5s ease, fill 0.5s ease;
                          }
                          .navbar_menu-left:hover .navbar-link,
                          .navbar_menu-left:hover .dropdown-navbar {
                            color: #B2B2B2;
                          }
                          .navbar_menu-left:hover .navbar-link .navbar-label,
                          .navbar_menu-left:hover .dropdown-navbar .navbar-label,
                          .navbar_menu-left:hover .navbar-link .icon-dd-header-desktop,
                          .navbar_menu-left:hover .dropdown-navbar .icon-dd-header-desktop {
                            color: #B2B2B2;
                            fill: #B2B2B2;
                          }
                          .navbar_menu-left .navbar-link:hover,
                          .navbar_menu-left .dropdown-navbar:hover {
                            color: black;
                          }
                          .navbar_menu-left .navbar-link:hover .navbar-label,
                          .navbar_menu-left .dropdown-navbar:hover .navbar-label,
                          .navbar_menu-left .navbar-link:hover .icon-dd-header-desktop,
                          .navbar_menu-left .dropdown-navbar:hover .icon-dd-header-desktop {
                            color: black;
                            fill: black;
                          }
                        }
                    </style>
                </div>
                <div class="w-embed">
                    <!-- Fix Padding For Navbar Links -->
                    <style>
                        .w-nav-link {
                        padding: 0;
                        }
                    </style>
                </div>
                <div class="w-embed">

                </div>
                <div class="w-embed">
                    <!-- Navbar Dropdown Broder Fix -->
                    <style>
                        .dropdown-toggle-navbar {
                          border-bottom: 1px solid #ececec;
                        }
                        .dropdown-toggle-navbar.w--open,
                        .dropdown-toggle-navbar.w--nav-dropdown-toggle-open {
                          border-bottom: 1px solid #ececec;
                        }
                    </style>
                </div>
                <div class="w-embed">
                    <!-- Sticky Position For Navbar -->
                    <style>
                        .navbar-component {
                        position: sticky !important;
                        top: 0;
                        }
                    </style>
                </div>
                <div class="w-embed">
                    <!-- Change Links Color On Hover Inside Authors Elements In Navbar Menu-->
                    <style>
                        .author-wrap-nav:hover .links-16px.underline {
                          color: #50f;
                        }
                        .links-16px.underline {
                          transition: color 0.3s ease;
                        }
                    </style>
                </div>
                <div class="w-embed">
                    <!-- White Color For The Navbar List -->
                    <style>
                        .navbar-list {
                          background-color: #fff !important;
                        }
                    </style>
                </div>
                <div class="w-embed w-script">
                    <!-- Lock Scroll Function -->
                </div>
                <div class="w-embed">
                    <!-- Fix Gray Border For Dropdown In Navbar -->
                    <style>
                        .dropdown-toggle-navbar {
                          border-bottom: 1px solid transparent !important;
                        }
                        .dropdown-toggle-navbar:hover {
                          border-bottom: 1px solid #000 !important;
                        }
                        .w--open > .dropdown-toggle-navbar {
                          border-bottom: 1px solid #000 !important;
                        }
                    </style>
                </div>
                <div class="w-embed w-script">
                    <!-- Swiper: load-on-demand, desktop-only, quick toggle between OLD/NEW selectors -->
                </div>
            </div>
            <div class="container-large navbar-fix-spacing">
                <div class="navbar-content-wrap">
                    <div class="header-logos-wrapper"><a aria-current="page" class="navbar-logo-link w-nav-brand w--current">
                            <div class="bb-logo w-embed"><p style="font-size: 1.3rem; font-weight: 700;">Bionetic</p>
                            </div>
                        </a>
                        <div>
                            <div id="mou-logo-header" class="mou-logo w-embed"></div>
                            <div class="hide">
                                <div class="w-embed w-script">
                                    <p style="font-size: 1.3rem; font-weight: 700;">Bionetic</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="button-hamburger w-nav-button">
                        <div class="hamburger-menu-icon">
                            <div class="line-top-menu"></div>
                            <div class="line-middle-menu"></div>
                            <div class="line-bottom-menu"></div>
                        </div>
                    </div>
                    <nav role="navigation" class="navbar-menu w-nav-menu">
                        <div class="navbar_menu-right">
                          <button class="hero-button btn button-cta-black_32px" type="button" data-modal-open="">Hacer pedido</button>   
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <main class="main-wrapper">
            <div class="w-embed">
                <style>
                    .main-wrapper {
                      overflow-x: clip;
                      position: relative;
                    }
                </style>
            </div>
            <section data-w-id="598ffe6f-d806-ff5c-2615-8d5a2cc0b6a6" class="hero-section-home">
                <div  data-autoplay="true" data-loop="true" data-wf-ignore="true" class="bg-video w-background-video w-background-video-atom"><img src="images/2152020241.jpg" alt=""></div>
                <div class="logo-and-eyebrow-wrap">
                    <div class="blending-different">
                        <div class="text-color-white">
                            <div class="eyebrow-hero">El secreto del cabello sano BIONETIC</div><br>
                            <div class="eyebrow-hero">Remedio combinado para reparar el cabello con fitoqueratina, aminoácidos, vitaminas y bioestimulantes</div>
                            <div class="w-embed">
                                <style>
                                    .eyebrow-hero {
                                      transform: translateZ(0);
                                      will-change: transform;
                                    }
                                </style>
                            </div>
                        </div>
                    </div>
                </div>
                <div></div>
            </section>
            <section data-w-id="1f21e9ef-9521-b0aa-0966-0e1b07cfedd2" class="padding_top_bottom_80px">
                <div class="padding-global">
                    <div class="container-large">
                        <div class="section-title-block">
                            <div class="label-wrapper width-304px">
                                <div class="icon-20px w-embed"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="7" y="7" width="6" height="6" fill="#5500FF"></rect>
                                    </svg></div>
                                <div class="text-label1-14px text-weight-semibold">La fórmula única con fitoqueratina REDUCE LA CAÍDA DEL CABELLO EN UN 80 %</div>
                            </div>
                            <div class="wrapper_text_976px_max">
                                <div animate="" class="heading-style-h1-48px text-all-caps">Las células madre vegetales elaboradas a partir de proteínas hidrolizadas de soja y trigo saturan los folículos con nutrientes y mejoran los procesos metabólicos.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="padding_top_bottom_80px">
                <div class="padding-global">
                    <div class="container-large">
                        <div class="benefits-grid">
                            <div id="w-node-_086ec2cd-c9f7-742c-7d9b-b9eef02da917-df568232" class="benefit-item">
                                <div class="tag-title-wrapper-b">
                                    <div class="benefit-badge">
                                        <div class="text-label1-14px text-weight-semibold">RECUPERACIÓN</div>
                                    </div>
                                    <div class="text-all-caps">
                                        <div class="heading-style-h3-28px">profunda</div>
                                    </div>
                                </div>
                                <div class="text-color-neutral40">
                                    <p class="text2-16px text-weight-semibold">favorece la activación de los folículos dormidos y estimula el crecimiento de nuevos cabellos sanos</p>
                                </div>
                            </div>
                            <div id="w-node-_1a545cc9-7e62-cef7-8ea6-89b60562740f-df568232" class="benefit-item">
                                <div class="tag-title-wrapper-b">
                                    <div class="benefit-badge">
                                        <div class="text-label1-14px text-weight-semibold">CRECIMIENTO</div>
                                    </div>
                                    <div class="text-all-caps">
                                        <div class="heading-style-h3-28px">activo</div>
                                    </div>
                                </div>
                                <div class="text-color-neutral40">
                                    <p class="text2-16px text-weight-semibold">ayuda a mejorar la microcirculación y el aporte de nutrientes a los folículos</p>
                                </div>
                            </div>
                            <div id="w-node-_61919ce8-899c-1ee7-50d2-fdbd193aee7a-df568232" class="benefit-item">
                                <div class="tag-title-wrapper-b">
                                    <div class="benefit-badge">
                                        <div class="text-label1-14px text-weight-semibold">BELLEZA</div>
                                    </div>
                                    <div class="text-all-caps">
                                        <div class="heading-style-h3-28px">renovada</div>
                                    </div>
                                </div>
                                <div class="text-color-neutral40">
                                    <p class="text2-16px text-weight-semibold">mejora el estado del cabello, favorece su brillo, sedosidad y facilita el peinado</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="padding_top_bottom_80px">
                <div class="padding-global p-16">
                    <div class="container-large">
                        <div class="section-title-block">
                            <div class="label-wrapper width-304px">
                                <div class="icon-20px w-embed"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="7" y="7" width="6" height="6" fill="#5500FF"></rect>
                                    </svg></div>
                                <div class="text-label1-14px text-weight-semibold">¿Sufres de caída del cabello, caspa o canas?</div>
                            </div>
                            <div class="wrapper_text_976px_max">
                                <div class="text-all-caps">
                                    <h2 id="remove_nbsp" class="heading-style-h2-36px">¡DESCUBRE POR QUÉ!</h2>
                                </div>
                            </div>
                        </div>
                        <div class="w-layout-grid grid-partners"><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment"><h3>SOL</h3></div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Deshidrata el cabello, lo vuelve seco y frágil</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed">
                                      <h3>HUMEDAD</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Puede provocar cabello sucio y crecimiento bacteriano</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed"><h3>Fuentes de calor</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Dañan la estructura, resecan el cabello y evaporan la humedad</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment"><h3>Medicamentos</h3></div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Dificultan el suministro de nutrientes, afectan los folículos y favorecen la caída del cabello</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed">
                                      <h3>Estrés</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Provoca la caída del cabello y ralentiza el crecimiento</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed">
                                      <h3>Hormonas</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Aumentan la sensibilidad y pueden provocar atrofia de los folículos</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed">
                                      <h3>Avitaminosis</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Provoca canas prematuras y caída del cabello</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed">
                                      <h3>Cuidado incorrecto</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">Favorece la aparición de caspa, caída, opacidad y fragilidad</div>
                                </div>
                            </a></div>
                    </div>
                </div>
            </section>
            <section class="cta_1">
                <div class="padding-global">
                    <div class="container-large">
                        <div class="cta-content-wrapper">
                            <div class="photo-logo-block"><img src="images/1647581.jpg" loading="lazy" sizes="100vw"  alt="" class="cta-image-home_3deg_plus"></div>
                            <div class="cta-form-block gap-80px">
                                <div id="heading-cta1" class="heading-style-h3-28px text-all-caps">Experta capilar JANET FARRELL</div>
                                <div class="form-cta w-form">
                                  <p>“Bionetic es una nueva palabra en el sector de la belleza y el cuidado del cabello. Los extractos, aminoácidos y vitaminas favorecen la nutrición y la hidratación, mientras que la fitoqueratina previene la caída del cabello y activa los mecanismos de crecimiento. <br>
                                    Los virus de nueva generación, la ecología y el ritmo de vida provocan el deterioro del cabello. El spray puede sustituir los tratamientos profesionales para restaurar el cabello mediante el cuidado en casa. <br>
                                    Un solo producto es capaz de resolver todos los problemas causados por diferentes factores: despertar los folículos capilares, reactivar el crecimiento y hacer que el cabello sea brillante y saludable.”</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
                        <section class="padding_top_bottom_80px">
                <div class="padding-global">
                    <div class="container-large">
                        <div class="section-title-block flex-start-top-left">
                            <div class="label-wrapper width-239px">
                                <div class="icon-20px w-embed"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="7" y="7" width="6" height="6" fill="#5500FF"></rect>
                                    </svg></div>
                                <div class="text-label1-14px text-weight-semibold">El secreto de la recuperación está en la acción sobre el cuero cabelludo. Allí se encuentran las estructuras vivas responsables de la nutrición del cabello y de su estado.</div>
                            </div>
                            <div class="text-all-caps">
                                <h2 class="rich-text h4">Para activar el crecimiento del cabello se necesitan células madre. Estas se forman en presencia de aminoácidos, nutrientes y vitaminas. La fórmula del spray Bionetic proporciona todos los ingredientes necesarios para el crecimiento del cabello y la prevención de la caída.</h2>
                            </div>
                        </div>
                        <div data-current="Tab 1" data-easing="ease" data-duration-in="300" data-duration-out="100" class="tabs-motive w-tabs">
                            <div class="tabs-content-motive w-tab-content">
                                <div data-w-tab="Tab 1" class="tab-conent-motive w-tab-pane w--tab-active">
                                    <div>
                                        <div class="motive-item-wrapper">
                                            <div class="w-layout-grid content-grid-motive">
                                                <div class="text-color-neutral300">
                                                    <div class="text1-18px text-weight-semibold">/ 01</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold">Aplicación sencilla</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold">El producto es fácil de aplicar y no requiere enjuague. El spray se distribuye uniformemente sobre la piel y a lo largo del cabello</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="motive-item-wrapper">
                                            <div class="w-layout-grid content-grid-motive">
                                                <div class="text-color-neutral300">
                                                    <div class="text1-18px text-weight-semibold">/ 02</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold">Resultado visible</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold">Gracias a la nutrición y la hidratación, el cabello puede volverse más vivo, desaparecerán la sequedad y la rigidez, y aparecerá el brillo</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="motive-item-wrapper">
                                            <div class="w-layout-grid content-grid-motive">
                                                <div class="text-color-neutral300">
                                                    <div class="text1-18px text-weight-semibold">/ 03</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold"> Caída detenida</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold">El spray puede proteger los folículos de la muerte prematura y compensar las sustancias esenciales para el cabello </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="motive-item-wrapper">
                                            <div class="w-layout-grid content-grid-motive">
                                                <div class="text-color-neutral300">
                                                    <div class="text1-18px text-weight-semibold">/ 04</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold">Producto unisex</div>
                                                </div>
                                                <div class="text-color-neutral0">
                                                    <div class="text1-18px text-weight-semibold">Adecuado para mujeres y hombres. Ayuda a afrontar problemas causados por diversos factores</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
                        <section id="cases" class="padding_top_bottom_80px background-color-brand">
                <div class="hide">
                    <div class="w-embed">
                        <style>
                            #cases {
                              clip-path: polygon(
                                0 20px,                 
                                100% 0,                 
                                100% calc(100% - 20px), 
                                0 100%                  
                              );
                            }
                        </style>
                    </div>
                </div>
                <div class="padding-global">
                    <div class="container-large">
                        <div class="section-title-block">
                            <div class="label-wrapper width-304px">
                                <div class="icon-20px w-embed"><svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="7" y="7.82031" width="6" height="6" fill="white"></rect>
                                    </svg></div>
                                <div class="text-color-white">
                                </div>
                            </div>
                            <div class="wrapper_text_976px_max">
                                <div class="text-all-caps">
                                    <h2 class="heading-style-h2-36px text-color-white">3 grupos de COMPONENTES ACTIVOS</h2>
                                </div>
                            </div>
                        </div>
                        <div class="lightbox-videos-wrapper"><a data-reviews-for="tab-beauty" class="ss-lightbox w-inline-block w-lightbox">
                                <div class="storie-photo-wrapper">
                                    <div  class="bg-case w-background-video w-background-video-atom"><img src="images/633478.jpg" alt=""></div>
                                </div>
                                <div class="card-description-story">
                                    <div class="text-weight-semibold">
                                        <p class="text1-18px text-color-white">FITOQUERATINA proteínas de trigo y soja</p>
                                    </div>
                                    <div class="name-wrapper-story">
                                        <div class="text-weight-semibold">
                                            <div class="text1-18px text-color-white"><ul>
                                              <li>contienen queratina</li>
                                              <li>mejoran el crecimiento</li>
                                              <li>despiertan los folículos</li>
                                              <li>fortalecen la estructura</li>
                                              <li>rellenan las áreas dañadas</li>
                                              <li>protegen contra los efectos externos</li>
                                            </ul></div>
                                        </div>
                                    </div>
                                </div>
                            </a><a data-reviews-for="tab-beauty" class="ss-lightbox w-inline-block w-lightbox">
                                <div class="storie-photo-wrapper">
                                    <div  class="bg-case w-background-video w-background-video-atom"><img src="images/977935.jpg" alt=""></div>
                                </div>
                                <div class="card-description-story">
                                    <div class="text-weight-semibold">
                                        <p class="text1-18px text-color-white">VITAMINAS + BIOESTIMULANTES vitaminas B-6, B-3, extractos, glucosamina</p>
                                    </div>
                                    <div class="name-wrapper-story">
                                        <div class="text-weight-semibold">
                                            <div class="text1-18px text-color-white"><ul>
                                              <li>calman la piel</li>
                                              <li>regulan el sebo</li>
                                              <li>activan el metabolismo</li>
                                              <li>fortalecen el cabello</li>
                                              <li>aportan brillo</li>
                                              <li>protegen del sol</li>
                                            </ul></div>
                                        </div>
                                    </div>
                                </div>
                            </a><a data-reviews-for="tab-beauty" class="ss-lightbox w-inline-block w-lightbox">
                                <div class="storie-photo-wrapper">
                                    <div  class="bg-case w-background-video w-background-video-atom"><img src="images/729149.jpg" alt=""></div>
                                </div>
                                <div class="card-description-story">
                                    <div class="text-weight-semibold">
                                        <p class="text1-18px text-color-white">AMINOÁCIDOS arginina, ornitina, citrulina</p>
                                    </div>
                                    <div class="name-wrapper-story">
                                        <div class="text-weight-semibold">
                                            <div class="text1-18px text-color-white"><ul>
                                              <li>dilatan los vasos</li>
                                              <li>mejoran la nutrición</li>
                                              <li>protegen contra la caída</li>
                                              <li>favorecen el crecimiento del cabello</li>
                                              <li>restauran la estructura</li>
                                              <li>aumentan el flujo sanguíneo hacia las raíces</li>
                                            </ul></div>
                                        </div>
                                    </div>
                                </div>
                            </a></div>
                    </div>
                </div>
            </section>
                        <section class="background-color-black padding_top_bottom_80px">
                <div class="padding-global">
                    <div class="container-large">
                        <div id="custom-logic-for-mobile-table" class="hide">
                            <div class="w-embed w-script"></div>
                        </div>
                        <div class="section-title-block">
                            <div class="label-wrapper width-304px">
                                <div class="icon-20px w-embed"><svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="7" y="7.82031" width="6" height="6" fill="white"></rect>
                                    </svg></div>
                                <div class="text-color-white">
                                </div>
                            </div>
                            <div class="wrapper_text_976px_max">
                                <div class="text-all-caps">
                                    <h2 class="heading-style-h2-36px text-color-white">3 pasos para tener cabello sano con BIONETIC</h2>
                                </div>
                            </div>
                        </div>
                        <div class="compare-table-wrapper">
                            <div class="w-layout-grid compare-grid-row">
                                <div>
                                    <div class="text2-16px text-color-white">Paso 1</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde973-3afde94f">
                                    <div class="text2-16px text-color-white">Activación</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde973-3afde94f">
                                    <div class="text2-16px text-color-white">COMPONENTES ACTIVOS</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde973-3afde94f">
                                    <div class="text2-16px text-color-white">Agitar el frasco antes de usar</div>
                                </div>
                            </div>
                            <div class="w-layout-grid compare-grid-row">
                                <div>
                                    <div class="text2-16px text-color-white">Paso 2</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde983-3afde94f">
                                    <div class="text2-16px text-color-white">Sencillo</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde983-3afde94f">
                                    <div class="text2-16px text-color-white">APLICACIÓN</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde983-3afde94f">
                                    <div class="text2-16px text-color-white">Pulverizar el spray en las raíces del cabello y masajear el cuero cabelludo</div>
                                </div>
                            </div>
                            <div class="w-layout-grid compare-grid-row">
                                <div>
                                    <div class="text2-16px text-color-white">Paso 3</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde993-3afde94f">
                                    <div class="text2-16px text-color-white">Diario</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde993-3afde94f">
                                    <div class="text2-16px text-color-white">RECUPERACIÓN</div>
                                </div>
                                <div id="w-node-_52636efc-2d2b-ab7d-c068-074f3afde993-3afde94f">
                                    <div class="text2-16px text-color-white">Utilizar diariamente para restaurar la salud del cabello</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
                        <section class="padding_top_bottom_80px">
                <div class="padding-global p-16">
                    <div class="container-large">
                        <div class="section-title-block">
                            <div class="label-wrapper width-304px">
                                <div class="icon-20px w-embed"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="7" y="7" width="6" height="6" fill="#5500FF"></rect>
                                    </svg></div>
                            </div>
                            <div class="wrapper_text_976px_max">
                                <div class="text-all-caps">
                                    <h2 id="remove_nbsp" class="heading-style-h2-36px">Opiniones sobre BIONETIC</h2>
                                </div>
                            </div>
                        </div>
                        <div class="w-layout-grid grid-partners"><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment"><h3>Giovanna, 38 años</h3></div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">"Después de un mes usando Bionetic vi un gran resultado. El cabello se volvió más espeso, parece sano, brillante y lleno de vida. ¡Hace un mes mi cepillo quedaba lleno de mechones! Añadí Bionetic a mi cuidado en casa y obtuve un resultado excelente. ¡Así de simple!"</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed">
                                      <h3>Silvia, 43 años</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">"Debido a una infección viral, mi cabello empezó a caerse. En pocos meses el volumen disminuyó varias veces, aunque antes tenía un cabello largo y lujoso. Tuve que cortarlo… ¡Gracias a Bionetic pude recuperarlo! Lo utilicé según las instrucciones y ahora mi cabello crece sano, suave y brillante. ¡Y la densidad también volvió!"</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment">
                                    <div class="w-embed"><h3>Giorgio, 48 años</h3></div>
                                </div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">"Después de los 30 empecé a perder cabello. La zona frontal es el punto débil de los hombres. Me sentía avergonzado porque aún era joven y ya tenía ese problema. Mi esposa pidió Bionetic. Me ayudó a que volviera a crecer cabello. Aparecieron nuevos cabellos, las zonas calvas disminuyeron y la caída se redujo. Ahora lo usa toda mi familia y todos estamos muy satisfechos."</div>
                                </div>
                            </a><a rel="nofollow" target="_blank" class="partner-item w-inline-block">
                                <div class="logo-wrapper-employment"><h3>Enrico, 31 años</h3></div>
                                <div class="text-color-neutral40">
                                    <div class="text2-16px text-weight-semibold">"De joven tenía el cabello muy espeso. Pero con la edad empezó a caerse y a volverse graso rápidamente. Mis colegas me hablaron del remedio Bionetic. Lo pedí y empecé a usarlo. En los primeros días noté que el cabello se mantenía limpio por más tiempo y, al final, volvió la densidad y la caída disminuyó. Además, el cuidado es muy sencillo y no requiere mucho tiempo. Solo se pulveriza un par de veces, se masajea la cabeza y el producto empieza a actuar."</div>
                                </div>
                            </a></div>
                    </div>
                </div>
            </section>
            <section class="cta_1">
                <div class="padding-global">
                    <div class="container-large">
                        <div class="cta-content-wrapper">
                            <div class="photo-logo-block"><img src="images/product.webp" loading="lazy" sizes="100vw"  alt="" class="cta-image-home_3deg_plus"></div>
                            <div class="cta-form-block gap-80px">
                                <div class="form-cta w-form">
                                  <h2>¡La posibilidad de mejorar tu cabello AL MÁXIMO!</h2>  
                                  <h2>Fortalecimiento, restauración, hidratación y nutrición. Protección contra los daños y prevención de la caída.</h2>   
                                  <h2>¡Todo en 1 Bionetic!</h2>                         
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        <footer class="footer_new">
            <div class="margin_bottom_40px w-embed">
                <style>
                    .footer-photo-wrapper {
                      width: 100vw;
                      margin: 0;
                      padding: 0;
                    }
                    .footer-photo-wrapper picture,
                    .footer-photo-wrapper img {
                      width: 100%;
                      height: auto;
                      display: block;
                    }
                </style>
                <div class="footer-photo-wrapper">
                    <picture>
                        <source srcset="images/68b9b1e06247de07032f7f68_footer-photos-desktop_1%252C5.webp" media="(min-width: 1025px)">
                        <source srcset="images/68b9b310d94a52180c2e08c2_footer-tablet-1%252C5.webp" media="(min-width: 768px)">
                        <img loading="lazy" src="images/68b9b31088dc30292debfabd_footer-mobile-1%252C5.webp" alt="Footer photos">
                    </picture>
                </div>
            </div>
            <div class="wrapper-bottom-footer">
                <div class="text-color-white">
                    <div class="text-label1-14px">&copy; <script>document.write(new Date().getFullYear());</script> All rights reserved</div>
                </div>
            </div>
        </footer>
    </div>
    <link rel="stylesheet" href="css/modal.css">
    <div class="backdrop is-hidden" data-modal>
        <div class="modal">
          <button type="button" class="close-button" data-modal-close>
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 50 50">
                <path d="M 7.71875 6.28125 L 6.28125 7.71875 L 23.5625 25 L 6.28125 42.28125 L 7.71875 43.71875 L 25 26.4375 L 42.28125 43.71875 L 43.71875 42.28125 L 26.4375 25 L 43.71875 7.71875 L 42.28125 6.28125 L 25 23.5625 Z"></path>
            </svg>
          </button>
          <br>
          <br>
          <p class="form-title2">Deje sus datos y nuestro gerente se pondrá en contacto con usted.</p>
          <p class="form-title2">Nuevo precio: 39€</p>
          <form class="form" method="post" action="">
                <label class="form-label" for="name">¡Introduzca su nombre!</label>
                <div class="input-wrap">
                  <input class="form-input" type="text" name="name" id="name" />
                </div>
                <label class="form-label" for="tel">Introduzca su número de teléfono</label>
                <div class="input-wrap">
                  <input class="form-input" type="tel" name="tel" id="tel" />
                </div>
                <label class="form-label" for="comm">Su comentario</label>
                <div class="input-wrap">
                  <input class="form-input" type="text" name="comm" id="comm" />
                </div>
                <br>
            <button class="form-button btn" type="submit" style="color:#000000;background-color:#e6bee1;font-weight:700;">Enviar</button>
          </form>
        </div>
    </div>
    <script src="js/index.js"></script>
</body>
</html>