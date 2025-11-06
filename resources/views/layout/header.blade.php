
<!doctype html>
<html class="no-js" lang="en">
    <head>
        <title>Aculance.ae - Innovative Digital Agency & IT Solutions</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="author" content="ThemeZaa">
        <meta name="viewport" content="width=device-width,initial-scale=1.0" />
        <meta name="description" content="Elevate your online presence with aculance.ae - a modern, versatile, multipurpose Bootstrap 5 responsive HTML5, SCSS template using highly creative 52+ ready demos.">
        <!-- favicon icon -->
        <!-- <link rel="shortcut icon" href="images/favicon.png"> -->
        <link rel="shortcut icon" href="{{ asset('public/uploads/logo/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('public/uploads/images/apple-touch-icon-57x57.png') }}">
        <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('public/uploads/images/apple-touch-icon-72x72.png') }}">
        <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('public/uploads/images/apple-touch-icon-114x114.png') }}">
        <!-- google fonts preconnect -->
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <!-- style sheets and font icons -->        
        <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/vendors.min.css') }}"/>
        <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/icon.min.css') }}"/>        
        <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/style.css') }}"/>
        <link rel="stylesheet" href="{{ asset('public/assets/frontend/css/responsive.css') }}"/>
        <link rel="stylesheet" href="{{ asset('public/assets/frontend/demos/it-business/it-business.css') }}" />
    </head>
    <body data-mobile-nav-style="full-screen-menu" data-mobile-nav-bg-color="#252840">  
        <!-- start header -->
        <header> 
            <!-- start navigation -->
            <nav class="navbar navbar-expand-lg header-transparent bg-transparent header-reverse glass-effect" data-header-hover="light">
                <div class="container-fluid">
                    <div class="col-auto col-xxl-3 col-lg-2 me-lg-0 me-auto">
                        <a class="navbar-brand" href="{{ url('/') }}">
                            <img src="{{ asset('public/uploads/logo/logo-c.png') }}" data-at2x="images/demo-it-business-logo-white@2x.png" alt="" class="default-logo">
                            <img src="{{ asset('public/uploads/logo/logo-b.png') }}" data-at2x="images/demo-it-business-logo-black@2x.png" alt="" class="alt-logo">
                            <img src="{{ asset('public/uploads/logo/logo-b.png') }}" data-at2x="images/demo-it-business-logo-black@2x.png" alt="" class="mobile-logo"> 
                        </a>
                    </div>
                    <div class="col-auto col-xxl-6 col-lg-8 menu-order position-static">
                        <button class="navbar-toggler float-start" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
                            <span class="navbar-toggler-line"></span>
                            <span class="navbar-toggler-line"></span>
                            <span class="navbar-toggler-line"></span>
                            <span class="navbar-toggler-line"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-center" id="navbarNav"> 
                            <ul class="navbar-nav"> 
                                <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                                <li class="nav-item"><a href="{{ route('about') }}" class="nav-link">About</a></li> 
                                <li class="nav-item"><a href="#services" class="nav-link">Services</a></li> 
                                <!-- <li class="nav-item dropdown dropdown-with-icon-style02">
                                    <a  href="demo-it-business-services.html" class="nav-link">Services</a>
                                    <i class="fa-solid fa-angle-down dropdown-toggle" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink"> 
                                        <li><a href="demo-it-business-services-details.html"><i class="bi bi-briefcase"></i>Data analytics</a></li>
                                        <li><a href="demo-it-business-services-details.html"><i class="bi bi-clipboard-data"></i>Finance consulting</a></li>
                                        <li><a href="demo-it-business-services-details.html"><i class="bi bi-peace"></i>Technology innovation</a></li>
                                        <li><a href="demo-it-business-services-details.html"><i class="bi bi-bar-chart-line"></i>Digital commerce</a></li>
                                        <li><a href="demo-it-business-services-details.html"><i class="bi bi-send-check"></i>Artificial intelligence</a></li>
                                        <li><a href="demo-it-business-services-details.html"><i class="bi bi-globe2"></i>Cloud computing</a></li>
                                    </ul>
                                </li> -->
                                <!-- <li class="nav-item"><a href="demo-it-business-case-studies.html" class="nav-link">Case studies</a></li> -->
                                <!-- <li class="nav-item"><a href="demo-it-business-blog.html" class="nav-link">Blog</a></li> -->
                                <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-auto col-xxl-3 col-lg-2 text-end d-none d-sm-flex">
                        <div class="header-icon">
                            <div class="header-button"><a href="{{ route('contact') }}" class="btn btn-large btn-transparent-white-light btn-rounded text-transform-none border-1">Start a project<i class="fa-solid fa-arrow-right"></i></a></div>
                        </div>  
                    </div>
                </div>
            </nav>
            <!-- end navigation -->
        </header>
        <!-- end header -->  

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const homeUrl = "{{ url('/') }}";
        // Intercept click on any link with href="#services"
        document.querySelectorAll('a[href="#services"]').forEach(link => {
            link.addEventListener('click', function (e) {
                // Always prevent default scroll behavior
                e.preventDefault();
                // If we are on the homepage ("/")
                if (window.location.pathname === "/" || window.location.pathname === "/index") {
                    const section = document.querySelector("#services");
                    if (section) {
                        section.scrollIntoView({ behavior: "smooth" });
                    }
                } else {
                    // If on another page, redirect to homepage + hash
                    window.location.href = homeUrl + "#services";
                }
            });
        });
        // When the homepage loads with #services in the URL
        if (window.location.hash === "#services") {
            const section = document.querySelector("#services");
            if (section) {
                setTimeout(() => {
                    section.scrollIntoView({ behavior: "smooth" });
                }, 400); // wait a bit for layout to load
            }
        }
    });
</script>
