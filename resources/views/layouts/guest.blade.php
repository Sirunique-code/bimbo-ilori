<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-G38XVXDHPV"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-G38XVXDHPV');
    </script>

    @php
        $pageTitle = strip_tags(!empty($title) ? $title : 'Bimbo Ilori | Life Purpose & Clarity Strategist in Nigeria — BIPPs (Bimbo Ilori Purpose Programs)');
        $rawDescription = !empty($description) ? $description : 'Bimbo Ilori is a leading Life Purpose & Clarity Strategist in Nigeria and founder of BIPPs (Bimbo Ilori Purpose Programs) — offering clarity coaching, 100+ LPPD books, the STC Book Series exclusively for schools, and organizational consulting.';
        $pageDescription = Str::limit(preg_replace('/\s+/', ' ', strip_tags($rawDescription)), 220);
        $pageKeywords = !empty($keywords) ? $keywords : 'life purpose and clarity strategist in Nigeria, Life Purpose & Clarity Strategist, Bimbo Ilori, BIPPs, Bimbo Ilori Purpose Programs, Life Purpose Coach in Nigeria, Clarity Coach Nigeria, Personal Development Strategist Nigeria, LPPD Books, STC Students Transformation Companion, ThriveForge Coaching, Kingswitbloc Consults';
        
        $rawImage = !empty($image) ? $image : asset('assets/img/featured-image.jpg');
        $pageImage = Str::startsWith($rawImage, ['http://', 'https://', '//']) ? $rawImage : asset($rawImage);
        
        $pageUrl = !empty($url) ? $url : url()->current();
        $pageType = !empty($type) ? $type : 'website';
    @endphp

    <meta charset="utf-8">
    <title>{{ $pageTitle }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="author" content="Bimbo Ilori">
    <meta name="robots" content="index, follow">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $pageUrl }}">

    <!-- Open Graph Meta Tags (Specifically Formatted for WhatsApp & Social Media Previews) -->
    <meta property="og:site_name" content="BIPPs (Bimbo Ilori Purpose Programs)">
    <meta property="og:type" content="{{ $pageType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:secure_url" content="{{ $pageImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $pageTitle }}">
    @if(($pageType ?? 'website') === 'article')
        @if(!empty($publishedTime))
    <meta property="article:published_time" content="{{ $publishedTime }}">
        @endif
        @if(!empty($author))
    <meta property="article:author" content="{{ $author }}">
        @endif
        @if(!empty($section))
    <meta property="article:section" content="{{ $section }}">
        @endif
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <meta name="twitter:site" content="@yourtwitterhandle">

    {{ $meta ?? '' }}
    @stack('meta')

    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@graph": [
            {
              "@type": "Organization",
              "@id": "https://bimboilori.com/#organization",
              "name": "Bimbo Ilori Purpose Programs (BIPPs)",
              "alternateName": "BIPPs",
              "url": "https://bimboilori.com",
              "logo": "https://bimboilori.com/assets/img/bi-logo-mini-full2.png",
              "description": "BIPPs (Bimbo Ilori Purpose Programs) is the institutional brand founded by Bimbo Ilori, Life Purpose & Clarity Strategist in Nigeria, offering clarity coaching, organizational consulting, 100+ LPPD books, and the STC Book Series exclusively for schools.",
              "founder": {
                "@id": "https://bimboilori.com/#bimbo-ilori"
              },
              "areaServed": {
                "@type": "Country",
                "name": "Nigeria"
              },
              "sameAs": [
                "https://www.facebook.com/bimbo.a.ilori?mibextid=ZbWKwL",
                "https://www.instagram.com/bimboilori_bi/",
                "https://www.linkedin.com/in/bimbo-iiori",
                "https://open.spotify.com/show/7iwYHW0a9gsFQeNRIQOErH?si=bOyVq0sWRaiPa5xlvjtrNA",
                "https://www.youtube.com/@bippshub"
              ]
            },
            {
              "@type": "Person",
              "@id": "https://bimboilori.com/#bimbo-ilori",
              "name": "Bimbo Ilori",
              "alternateName": ["BI", "Abimbola Ilori"],
              "jobTitle": "Life Purpose & Clarity Strategist",
              "description": "Bimbo Ilori is a renowned Life Purpose & Clarity Strategist in Nigeria, Chartered Administrator, author of 100+ LPPD books as well as the STC (Students Transformation Companion) Book Series exclusively for schools, and founder of BIPPs (Bimbo Ilori Purpose Programs).",
              "url": "https://bimboilori.com/about",
              "image": "https://bimboilori.com/assets/img/strategy.jpg",
              "worksFor": {
                "@id": "https://bimboilori.com/#organization"
              },
              "address": {
                "@type": "PostalAddress",
                "addressCountry": "NG"
              },
              "knowsAbout": [
                "Life Purpose Strategy",
                "Clarity Coaching",
                "Personal Development",
                "Organizational Strategy",
                "Leadership Development",
                "Child and Student Development"
              ],
              "sameAs": [
                "https://www.facebook.com/bimbo.a.ilori?mibextid=ZbWKwL",
                "https://www.instagram.com/bimboilori_bi/",
                "https://www.linkedin.com/in/bimbo-iiori"
              ]
            },
            {
              "@type": "WebSite",
              "@id": "https://bimboilori.com/#website",
              "url": "https://bimboilori.com",
              "name": "BIPPs (Bimbo Ilori Purpose Programs)",
              "publisher": {
                "@id": "https://bimboilori.com/#organization"
              }
            }
          ]
        }
    </script>

    <!-- Favicon -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" loading="lazy">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin loading="lazy">
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet" loading="lazy">

    <!-- Icon Font Stylesheet -->
    <!-- Font Awesome 6.4+ CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" defer>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" defer>

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        .b-bidi-rev {
            unicode-bidi: bidi-override !important;
            direction: rtl !important;
            display: inline-block !important;
            user-select: text;
        }
        [data-secure-action] {
            cursor: pointer;
        }
    </style>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @livewireStyles

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1927742851377054');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1927742851377054&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
</head>


<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <div class="container-fluid">

        <a href="{{ route('welcome') }}" class="navbar-brand d-flex align-items-center px-3">
            <img src="{{ asset('assets/img/bi-logo-full2.png') }}"
                 alt="Bimbo Ilori Logo"
                 height="25">
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">

            <div class="navbar-nav ms-auto">

                <a href="{{ route('welcome') }}" class="nav-link">Home</a>

                <a href="{{ route('about.index') }}" class="nav-link">About</a>

                <!-- Programs -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Programs
                    </a>

                    <div class="dropdown-menu">

                        <a class="dropdown-item" href="{{ route('courses') }}">
                            Coaching
                        </a>

                        <a class="dropdown-item" href="{{ route('kbloc') }}">
                            Consultations
                        </a>

                        <a class="dropdown-item" href="{{ route('child-partner') }}">
                            Child Development Partnership
                        </a>
                    </div>
                </div>

                <!-- Books -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Books
                    </a>

                    <div class="dropdown-menu">

                        <a class="dropdown-item" href="{{ route('books.index') }}">
                            LPPD Books
                        </a>

                        <a class="dropdown-item" href="/childdevelopment#stc-collections">
                            STC Book Series (Schools)
                        </a>

                        <a class="dropdown-item" href="{{ route('books.index') }}#walk-in-stores">
                            <i class="fa fa-map-marker-alt text-primary me-1"></i> Walk-In Stores (Kano)
                        </a>
                    </div>
                </div>
                
                  <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="{{ route('child-development') }}">
                        Child Hub
                    </a>
                </div>

                <!-- Resources -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Resources
                    </a>

                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('podcast') }}">
                            Podcasts
                        </a>
                        <a class="dropdown-item" href="{{ route('purpose-insight') }}">
                            Purpose Insight
                        </a>

                       
                    </div>
                </div>

                <a href="{{ route('contact.index') }}" class="nav-link">
                    Contact
                </a>

            </div>

            <a href="{{ route('subscribe') }}"
               class="btn btn-primary px-lg-4 py-3 d-none d-lg-block">
                Subscribe
            </a>

        </div>

    </div>
</nav>
<!-- Navbar End -->
    <p class="text-left mt-3 mb-0 fst-italic" style="color:  #3F207F; font-size: 0.6rem; padding-left: 4.3rem;">
        ...Transforming Lives, Translating Purpose...
    </p>


    <!-- Navbar End -->


    {{ $slot }}


    @livewireScripts

    <!-- WhatsApp Floating Button (Scrape-Protected) -->
    <a href="javascript:void(0)" class="whatsapp-float-button" data-secure-action="whatsapp" title="Chat on WhatsApp" aria-label="WhatsApp">
        <img src="{{ asset('assets/img/whatsapp.png') }}" alt="WhatsApp">
    </a>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5">
        <div class="container py-5">
            <div class="row g-5">



                <!-- Contact Info -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-4">Contact</h4>
                     
                    <p class="mb-2"><i class="fa fa-globe me-2"></i> <a href="https://bimboilori.com"
                            class="text-light text-decoration-none">bimboilori.com</a></p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-2"></i> <a href="javascript:void(0)"
                            class="text-light text-decoration-none" data-secure-action="call"><span class="b-bidi-rev">7263 678 209 432+</span></a></p>
                    <p class="mb-3"><i class="fa fa-envelope me-2"></i> <a href="javascript:void(0)"
                            class="text-light text-decoration-none" data-secure-action="email"><span class="b-bidi-rev">moc.liamg@95obmibiroli</span></a></p>

                   <div class="d-flex pt-3">
    <a class="btn btn-outline-light btn-social me-2"
        href="https://www.instagram.com/bimboilori_bi"><i class="fab fa-instagram"></i></a>
    <a class="btn btn-outline-light btn-social me-2"
        href="https://www.facebook.com/bimbo.a.ilori?mibextid=ZbWKwL"><i class="fab fa-facebook-f"></i></a>
    <a class="btn btn-outline-light btn-social me-2"
        href="https://open.spotify.com/show/7iwYHW0a9gsFQeNRIQOErH?si=bOyVq0sWRaiPa5xlvjtrNA"><i class="fab fa-spotify"></i></a>
    <a class="btn btn-outline-light btn-social me-2"
        href="https://www.linkedin.com/in/bimbo-iiori"><i class="fab fa-linkedin-in"></i></a>
    <!-- <a class="btn btn-outline-light btn-social"
        href="https://youtube.com/@solpodcast-k8w?si=l-ElE0j6q3IcvBKN"><i class="fab fa-youtube"></i></a>-->
</div>

                </div>
                
                 <!-- Newsletter -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-4">Join our Mailing List</h4>
                    <p>Subscribe to receive periodic Purpose Insights, BIPPs updates and resources to engage more deeply with the BIPPs Community.</p>
                    <form id="newsletter-form" action="{{ route('subscribe') }}" method="POST">
                        @csrf
                        <!-- Anti-bot honeypot fields (hidden from humans, filled by bots) -->
                        <div style="display:none !important; visibility:hidden !important; opacity:0; position:absolute; left:-9999px;">
                            <input type="text" name="b_hp_name" tabindex="-1" autocomplete="off" value="">
                            <input type="text" name="website_url" tabindex="-1" autocomplete="off" value="">
                            <input type="hidden" name="_sub_ts" value="{{ encrypt(time()) }}">
                        </div>

                        <div class="position-relative" style="max-width: 100%;">
                            <input class="form-control border-0 w-100 py-3 ps-4 pe-5 rounded" type="email"
                                name="email" placeholder="Enter your email" required>
                            <button type="submit"
                                class="btn btn-primary position-absolute top-0 end-0 mt-2 me-2 px-4">Sign Up</button>
                        </div>
                    </form>
                    <div id="message-container" class="mt-2">
                        @if(session('newsletter_success'))
                            <div class="alert alert-success py-2 px-3 rounded-3 small mb-0 mt-2 d-flex align-items-center">
                                <i class="fa fa-check-circle me-2 text-success"></i>
                                <span>{{ session('newsletter_success') }}</span>
                            </div>
                        @elseif(session('newsletter_error'))
                            <div class="alert alert-danger py-2 px-3 rounded-3 small mb-0 mt-2 d-flex align-items-center">
                                <i class="fa fa-exclamation-circle me-2 text-danger"></i>
                                <span>{{ session('newsletter_error') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

               

                <!-- Quick Links -->
<div class="col-lg-4 col-md-12">
    <h4 class="text-white mb-4">Quick Links</h4>

    <ul class="list-unstyled">

        <li class="mb-2">
            <a href="{{ route('welcome') }}" class="text-light text-decoration-none">
                <i class="fa fa-angle-right me-2"></i> Home
            </a>
        </li>

        <li class="mb-2">
            <a href="{{ route('about.index') }}" class="text-light text-decoration-none">
                <i class="fa fa-angle-right me-2"></i> About
            </a>
        </li>

        <li class="mb-2">
            <span class="text-light">
                <i class="fa fa-angle-right me-2"></i> Programs
            </span>

            <ul class="list-unstyled ms-4 mt-2">
                <li>
                    <a href="{{ route('courses') }}" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> Coaching
                    </a>
                </li>

                <li>
                    <a href="{{ route('kbloc') }}" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> Consultations
                    </a>
                </li>

                <li>
                    <a href="{{ route('child-partner') }}" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> Child Development Partnership
                    </a>
                </li>
            </ul>
        </li>

        <li class="mb-2">
            <span class="text-light">
                <i class="fa fa-angle-right me-2"></i> Books
            </span>

            <ul class="list-unstyled ms-4 mt-2">
                <li>
                    <a href="{{ route('books.index') }}" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> LPPD Books
                    </a>
                </li>

                <li>
                    <a href="/childdevelopment#stc-collections" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> STC Book Series (Schools)
                    </a>
                </li>

                <li>
                    <a href="{{ route('books.index') }}#walk-in-stores" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> Walk-In Stores (Kano)
                    </a>
                </li>
            </ul>
        </li>

        <li class="mb-2">
            <a href="{{ route('child-development') }}" class="text-light text-decoration-none">
                <i class="fa fa-angle-right me-2"></i> Child Hub
            </a>
        </li>

        <li class="mb-2">
            <span class="text-light">
                <i class="fa fa-angle-right me-2"></i> Resources
            </span>

            <ul class="list-unstyled ms-4 mt-2">
                <li>
                    <a href="{{ route('podcast') }}" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> Podcasts
                    </a>
                </li>
                    
                <li>
                    <a href="{{ route('purpose-insight') }}" class="text-light text-decoration-none">
                        <i class="fa fa-caret-right me-2"></i> Purpose Insight
                    </a>
                </li>
            </ul>
        </li>

        <li class="mb-2">
            <a href="{{ route('testimonials.index') }}" class="text-light text-decoration-none">
                <i class="fa fa-angle-right me-2"></i> Testimonials
            </a>
        </li>

        <li>
            <a href="{{ route('contact.index') }}" class="text-light text-decoration-none">
                <i class="fa fa-angle-right me-2"></i> Contact
            </a>
        </li>

    </ul>
</div>


            </div>
        </div>

        <!-- Copyright -->
        <div class="container">
            <div class="text-center py-3 border-top">
                <p class="fst-italic" style="font-size: 0.7rem; color:#E4B548;">...Principles, Purpose, Progress...
                </p>
                <p class="mb-0">&copy; {{ date('Y') }} <strong class="text-white">BIPPs (Bimbo Ilori Purpose Programs)</strong> &bull; <a class="text-light text-decoration-none"
                        href="https://bimboilori.com">bimboilori.com</a>. All Rights Reserved.</p>
            </div>
        </div>
    </div>
    <!-- Footer End -->


 <!-- Ebook Popup 
    <div id="ebookPopup" class="popup-overlay">
    <div class="popup-box">
        <button class="close-popup">&times;</button>

        <h2>Download Your Free E-Book</h2>
        <p>🎁 TAKE ADVANTAGE OF THE BOOKS BY BI FREE GIVEAWAY 🎁</p>

        <a href="{{ url('/e-book') }}" class="popup-btn">
            Download Now
        </a>
    </div>
   </div> -->
 


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-dark btn-lg-square back-to-top" style="display: none;">
        <i class="bi bi-arrow-up"></i>
    </a>



    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        // Show the button when scrolling down
        window.addEventListener('scroll', function() {
            const button = document.querySelector('.back-to-top');
            if (window.scrollY > 300) {
                button.style.display = 'inline-flex';
            } else {
                button.style.display = 'none';
            }
        });

        // Scroll to top on click
        document.querySelector('.back-to-top').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
    
     <script>
    document.addEventListener('DOMContentLoaded', function () {
        const popup = document.getElementById('ebookPopup');
        const closeBtn = document.querySelector('.close-popup');

        if (!popup) return;

        // Show popup after 2 seconds
        if (!sessionStorage.getItem('ebookPopupShown')) {
            setTimeout(() => {
                popup.style.display = 'flex';
                sessionStorage.setItem('ebookPopupShown', 'true');
            }, 2000);
        }

        closeBtn.addEventListener('click', function () {
            popup.style.display = 'none';
        });

        window.addEventListener('click', function (e) {
            if (e.target === popup) {
                popup.style.display = 'none';
            }
        });
    });
</script>







    <!-- Newsletter AJAX Submission & Anti-Spam UX Handler -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const forms = [
            { formId: 'newsletter-form', msgId: 'message-container' },
            { formId: 'purpose-newsletter-form', msgId: 'purpose-message-container' }
        ];

        forms.forEach(function (item) {
            const form = document.getElementById(item.formId);
            const msgContainer = document.getElementById(item.msgId);
            if (!form) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
                const formData = new FormData(form);

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Subscribing...';
                }

                if (msgContainer) {
                    msgContainer.innerHTML = '';
                }

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: formData
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(({ status, body }) => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;
                    }

                    if (body.success) {
                        form.reset();
                        if (msgContainer) {
                            msgContainer.innerHTML = `
                                <div class="alert alert-success py-2 px-3 rounded-3 small mb-0 mt-2 d-flex align-items-center text-dark shadow-sm">
                                    <i class="fa fa-check-circle me-2 text-success fs-5"></i>
                                    <span>${body.message || 'Thank you for subscribing to our newsletter!'}</span>
                                </div>
                            `;
                        }
                    } else {
                        if (msgContainer) {
                            msgContainer.innerHTML = `
                                <div class="alert alert-danger py-2 px-3 rounded-3 small mb-0 mt-2 d-flex align-items-center text-dark shadow-sm">
                                    <i class="fa fa-exclamation-circle me-2 text-danger fs-5"></i>
                                    <span>${body.message || 'Please check your email and try again.'}</span>
                                </div>
                            `;
                        }
                    }
                })
                .catch(error => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;
                    }
                    if (msgContainer) {
                        msgContainer.innerHTML = `
                            <div class="alert alert-danger py-2 px-3 rounded-3 small mb-0 mt-2 d-flex align-items-center text-dark shadow-sm">
                                <i class="fa fa-exclamation-circle me-2 text-danger fs-5"></i>
                                <span>Unable to complete request. Please try again.</span>
                            </div>
                        `;
                    }
                });
            });
        });
    });
    </script>

    <!-- Anti-Scraping Protection for Contact Channels (Phone, Email, WhatsApp) -->
    <script>
    (function() {
        var _p = 'KzIzNDkwMjg3NjM2Mjc=';
        var _w = 'MjM0OTAyODc2MzYyNw==';
        var _e = 'aWxvcmliaW1ibzU5QGdtYWlsLmNvbQ==';

        window.launchSecureCall = function(e) {
            if (e && e.preventDefault) e.preventDefault();
            window.location.href = 'tel:' + atob(_p);
        };

        window.launchSecureEmail = function(e) {
            if (e && e.preventDefault) e.preventDefault();
            window.location.href = 'mailto:' + atob(_e);
        };

        window.launchSecureWhatsApp = function(e, customMsg) {
            if (e && e.preventDefault) e.preventDefault();
            var target = 'https://wa.me/' + atob(_w);
            if (customMsg) {
                target += '?text=' + encodeURIComponent(customMsg);
            }
            window.open(target, '_blank', 'noopener,noreferrer');
        };

        function bindSecureActions() {
            document.querySelectorAll('[data-secure-action="call"]').forEach(function(el) {
                el.onclick = function(e) { launchSecureCall(e); };
            });

            document.querySelectorAll('[data-secure-action="email"]').forEach(function(el) {
                el.onclick = function(e) { launchSecureEmail(e); };
            });

            document.querySelectorAll('[data-secure-action="whatsapp"]').forEach(function(el) {
                el.onclick = function(e) {
                    var msg = el.getAttribute('data-prefill') || '';
                    launchSecureWhatsApp(e, msg);
                };
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindSecureActions);
        } else {
            bindSecureActions();
        }
    })();
    </script>
</body>

</html>
