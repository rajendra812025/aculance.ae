@include('/layout/header')

<style>
    .services-box-style-03 {
    display: flex;
    flex-direction: column;
    height: 100%;
    }
    .swiper-slide {
    display: flex;
    height: auto;
    }
    .services-box-style-03 .bg-white {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    }
    .swiper-wrapper {
    align-items: stretch;
    }
</style>
        <!-- start hero section -->
        <section class="cover-background full-screen ipad-top-space-margin py-0 md-h-750px sm-h-650px" style>
            <div class="opacity-very-light bg-black"></div>
            <div class="shape-image-animation bottom-0 p-0 w-100 d-none d-md-block"> 
                <svg xmlns="http://www.w3.org/2000/svg" widht="3000" height="400" viewBox="0 180 2500 200" fill="#ffffff"> 
                <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
                <animate
                    attributeName="d"
                    dur="5s"
                    values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
                    repeatCount="indefinite"
                    />
                </path>
                </svg>
            </div> 
            <div class="container h-100"> 
                <div class="row align-items-center h-100">
                    <div class="col-xl-6 col-lg-8 col-md-10 position-relative z-index-1" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>   
                        <span class="ps-25px pe-25px pt-5px pb-5px mb-25px text-uppercase text-white fs-12 ls-1px fw-600 border-radius-100px bg-gradient-dark-gray-transparent d-flex w-70 sm-w-100"><i class="bi bi-megaphone text-white icon-small me-10px"></i>Your Growth. Our Strategy. One Team.</span>
                        <h1 class="text-white fw-600 ls-minus-2px mb-25px">We Create Ideas that Grow.</h1> 
                        <div><p class="fw-300 fs-18 w-85 sm-w-95 text-white opacity-6">We partner with startups, enterprises, and visionary brands to deliver strategic Consultants, digital solutions, and business transformation — with precision and purpose.</p></div>
                        <a href="{{ url('/') }}" target="blank" class="btn btn-extra-large btn-switch-text btn-gradient-purple-pink btn-rounded me-10px ls-0px mt-15px">
                            <span>
                                <span class="btn-double-text" data-text="Explore crafto">Explore Aculance.ae</span>
                                <span><i class="fa-brands fa-youtube"></i></span>
                            </span>
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-extra-large btn-switch-text btn-transparent-white-light btn-rounded border-1 ls-0px mt-15px">
                            <span>
                                <span class="btn-double-text" data-text="Contact us">Contact us</span>
                                <span><i class="fa-regular fa-envelope"></i></span>
                            </span>
                        </a>
                    </div>  
                </div> 
            </div>
        </section>
        <!-- end hero section -->
        <!-- start section -->
        <section class="pt-3 sm-pt-50px">
            <div class="container">
                <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 justify-content-center mb-7" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-01 md-mb-30px">
                        <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                            <div class="feature-box-icon me-20px">
                                <!-- <img src="https://via.placeholder.com/80x80" alt=""/> -->
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block fs-18 text-dark-gray fw-700 mb-5px">Grow Your Business with Confidence</span>
                                <p class="w-80 xl-w-90 lg-w-100">At Aculance Consultants, we turn challenges into growth opportunities. Our strategic approach helps your business scale smarter and faster.</p>
                            </div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-01 md-mb-30px">
                        <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                            <div class="feature-box-icon me-20px">
                                <!-- <img src="https://via.placeholder.com/80x80" alt=""/> -->
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block fs-18 text-dark-gray fw-700 mb-5px">Cost-Saving Strategies</span>
                                <p class="w-80 xl-w-90 lg-w-100">We optimize your marketing efforts with smart budgeting and impactful social media strategies — boosting visibility without overspending.</p>
                            </div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-01 md-mb-30px">
                        <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                            <div class="feature-box-icon me-20px">
                                <!-- <img src="https://via.placeholder.com/80x80" alt=""/> -->
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block fs-18 text-dark-gray fw-700 mb-5px">Boost Performance & Engagement</span>
                                <p class="w-80 xl-w-90 lg-w-100">With result-driven email campaigns, we help you connect better, increase conversions, and strengthen customer loyalty.</p>
                            </div>
                        </div>
                    </div>
                    <!-- end features box item --> 
                </div>
                <div class="row mb-10 align-items-center">
                    <div class="col-lg-5 position-relative md-mb-20">
                        <div class="w-70 xs-w-80" data-animation-delay="50" data-shadow-animation="true">
                            <!-- <img src="https://via.placeholder.com/640x784" alt="" class="border-radius-8px w-100"> -->
                        </div>
                        <div class="w-60 overflow-hidden position-absolute right-minus-15px xs-right-15px xs-w-60 bottom-minus-50px" data-shadow-animation="true" data-animation-delay="250" data-bottom-top="transform: translateY(50px)" data-top-bottom="transform: translateY(-50px)">
                            <!-- <img src="https://via.placeholder.com/640x784" alt="" class="border-radius-8px w-100 box-shadow-quadruple-large" /> -->
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6 offset-lg-1" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <span class="ps-25px pe-25px mb-20px text-uppercase text-base-color fs-12 lh-40 fw-700 border-radius-100px bg-gradient-very-light-gray-transparent d-inline-flex"><i class="bi bi-award fs-16 me-5px"></i>Creative approach</span>
                        <h3 class="text-dark-gray fs-50 fw-700 ls-minus-2px">Powerful Agency for Corporate Growth.</h3>
                        <p class="mb-40px sm-mb-25px">At Aculance Consultants, we build smart and scalable digital solutions for businesses of all sizes. From startups to established brands, we create meaningful, user-focused designs and strategies that help your business stand out and grow.</p>
                        <div class="progress-bar-style-02">
                            <!-- start progress bar item -->
                            <div class="progress mb-15px border-radius-50px fw-700 fs-11 lh-11 text-white bg-white">
                                <div class="progress-bar bg-gradient-flamingo-red-transparent m-0" role="progressbar" aria-valuenow="98" aria-valuemin="0" aria-valuemax="100" aria-label="business">
                                    <span class="progress-bar-percent text-flamingo">98%</span>
                                </div>
                                <div class="progress-bar-title text-uppercase">business growth</div>
                            </div>
                            <!-- end progress bar item -->
                            <!-- start progress bar item -->
                            <div class="progress border-radius-50px fw-700 fs-11 lh-11 text-white bg-white">
                                <div class="progress-bar bg-gradient-base-color-transparent m-0" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" aria-label="technology">
                                    <span class="progress-bar-percent text-base-color">85%</span>
                                </div>
                                <div class="progress-bar-title text-uppercase">new technology</div>
                            </div>
                            <!-- end progress bar item -->
                        </div>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-lg-5 row-cols-md-3 row-cols-sm-2 clients-style-06 justify-content-center ps-3 pe-3 xs-mt-40px" data-anime='{ "el": "childs", "scale": [0.8,1], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <!-- start client item -->
                    <div class="col client-box text-center md-mb-40px">
                        <a href="#"><img src="{{ asset('public/uploads/images/logo-walmart-dark-blue.svg') }}" alt=""></a>
                    </div>
                    <!-- end client item -->
                    <!-- start client item -->
                    <div class="col client-box text-center md-mb-40px">
                        <a href="#"><img src="{{ asset('public/uploads/images/logo-netflix-dark-blue.svg') }}" alt=""></a>
                    </div>
                    <!-- end client item -->
                    <!-- start client item -->
                    <div class="col client-box text-center md-mb-40px">
                        <a href="#"><img src="{{ asset('public/uploads/images/logo-invision-dark-blue.svg') }}" alt=""></a>
                    </div>
                    <!-- end client item -->
                    <!-- start client item -->
                    <div class="col client-box text-center sm-mb-40px">
                        <a href="#"><img src="{{ asset('public/uploads/images/logo-yahoo-dark-blue.svg') }}" alt=""></a>
                    </div> 
                    <!-- end client item -->
                    <!-- start client item -->
                    <div class="col client-box text-center">
                        <a href="#"><img src="{{ asset('public/uploads/images/logo-amazon-dark-blue.svg') }}" alt=""></a>
                    </div> 
                    <!-- end client item -->
                </div> 
            </div>
        </section>
        <!-- end section --> 
        <!-- start section -->
        <section class="overflow-hidden bg-very-light-gray position-relative" id="services">
            <div class="container">
                <div class="row align-items-center mb-5 sm-mb-30px text-center text-lg-start" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col-lg-5 md-mb-30px"> 
                        <h3 class="text-dark-gray fw-700 ls-minus-2px mb-0">Understanding Your Business. Empowering Your Growth.</h3>
                    </div> 
                    <div class="col-lg-4 offset-xl-1 last-paragraph-no-margin md-mb-30px"> 
                        <p>We understand your needs and craft strategic, customized solutions that drive growth.</p>
                    </div> 
                    <div class="col-xl-2 col-lg-3 d-flex justify-content-center">
                        <!-- start slider navigation -->
                        <div class="slider-one-slide-prev-1 icon-small text-dark-gray swiper-button-prev slider-navigation-style-04 bg-white box-shadow-large"><i class="fa-solid fa-arrow-left"></i></div>
                        <div class="slider-one-slide-next-1 icon-small text-dark-gray swiper-button-next slider-navigation-style-04 bg-white box-shadow-large"><i class="fa-solid fa-arrow-right"></i></div> 
                        <!-- end slider navigation -->
                    </div>
                </div>
                <div class="row align-items-center" data-anime='{ "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col-12">
                        <div class="outside-box-right-20 sm-outside-box-right-0">
                            <div class="swiper magic-cursor slider-one-slide" data-slider-options='{ "slidesPerView": 1, "spaceBetween": 30, "loop": true, "navigation": { "nextEl": ".slider-one-slide-next-1", "prevEl": ".slider-one-slide-prev-1" }, "autoplay": { "delay": 4000, "disableOnInteraction": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "1200": { "slidesPerView": 4 }, "992": { "slidesPerView": 3 }, "768": { "slidesPerView": 2 }, "320": { "slidesPerView": 1 } }, "effect": "slide" }'>
                                <div class="swiper-wrapper">
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">analytics</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Digital Transformation</a>
                                                    <p>Reimagine your business with digital solutions that simplify operations, enhance customer experience, and unlock new opportunities.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style -->
                                    </div>
                                    <!-- end slider item -->
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Finance</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Brand Marketing & Maintenance</a>
                                                    <p>Build and maintain a brand that stands out. We craft strategies that connect emotionally and drive measurable engagement.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style --> 
                                    </div>
                                    <!-- end slider item -->
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">analytics</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Custom Software Development</a>
                                                    <p>Empower your business with scalable, secure, and high-performing software built around your unique needs.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style -->
                                    </div>
                                    <!-- end slider item -->
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Digital</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Performance Marketing</a>
                                                    <p>Accelerate your growth with ROI-focused digital campaigns. We deliver measurable results through precision targeting and optimization.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style -->
                                    </div>
                                    <!-- end slider item -->
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-4px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Digital</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Digital Transformation</a>
                                                    <p>Reimagine your business with digital solutions that simplify operations, enhance customer experience, and unlock new opportunities.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style -->
                                    </div>
                                    <!-- end slider item -->
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">analytics</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Brand Marketing & Maintenance</a>
                                                    <p>Build and maintain a brand that stands out. We craft strategies that connect emotionally and drive measurable engagement.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style -->
                                    </div>
                                    <!-- end slider item -->
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Finance</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Custom Software Development</a>
                                                    <p>Empower your business with scalable, secure, and high-performing software built around your unique needs.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style --> 
                                    </div>
                                    <!-- end slider item -->
                                    <!-- start slider item --> 
                                    <div class="swiper-slide">
                                        <!-- start services box style --> 
                                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                                            <div class="position-relative">
                                                <!-- <a href="demo-it-business-services-details.html"><img src="https://via.placeholder.com/600x440" alt=""></a> -->
                                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">analytics</a>
                                            </div>
                                            <div class="bg-white">
                                                <div class="ps-65px pe-65px pt-30px pb-30px text-center">
                                                    <a href="#" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Performance Marketing</a>
                                                    <p>Accelerate your growth with ROI-focused digital campaigns. We deliver measurable results through precision targeting and optimization.</p> 
                                                </div> 
                                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                                    <a href="#" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                                        <span>
                                                            <span class="btn-text">Explore services</span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                        </span> 
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end services box style -->
                                    </div>
                                    <!-- end slider item -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div> 
        </section>
        <!-- end section -->
        <!-- start section -->
        <section class="bg-dark-gray">
            <div class="container">
                <div class="row justify-content-center mb-5 sm-mb-30px">
                    <div class="col-xl-6 col-lg-8 col-md-10 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <h3 class="text-white mb-0 fw-600">Serving every industry with precision, innovation, and purpose-driven execution.</h3>
                    </div>
                </div>
                <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-0" data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 300, "delay":0, "staggervalue": 100, "easing": "easeOutQuad" }'>
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Microphone-4 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Publishing</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 sm-border-end-0 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Basket-Coins icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Finance</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Bee icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Sciences</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 md-border-end-0 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Management icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Consultant</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-French-Fries icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Food</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-1 md-border-end sm-border-end-0 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Road-3 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Travel</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 md-border-bottom border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Cow icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Dairy</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 md-border-end-0 md-border-bottom border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Diamond icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Jewellery</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 sm-border-bottom border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Drop icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Energy</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 sm-border-end-0 sm-border-bottom border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Environmental-3 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Farming</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Gear icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Industries</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-1 border-color-transparent-white-light border-color-transparent-on-hover">
                            <div class="feature-box-icon">
                                <i class="line-icon-Environmental-3 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Events</span> 
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>  
                    </div>
                    <!-- end features box item -->
                </div>
            </div>
        </section>
        <!-- end section -->
        <!-- start section -->
        <section class="p-0 bg-midnight-blue">
            <div class="container">
                <div class="row align-items-center justify-content-center g-0" data-anime='{  "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col-auto d-flex align-items-center">
                        <!-- <img src="https://via.placeholder.com/130x98" alt=""> -->
                        <div class="fs-17 lh-26 last-paragraph-no-margin text-white pt-15px pb-15px fw-500">
                            <p>Save your precious time and effort spent for finding a solution. <a href="{{ route('contact') }}" class="text-decoration-line-bottom text-white">Contact us now</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->
        <!-- start section -->
        <section class="position-relative"> 
            <div class="container">
                <div class="row align-items-center mb-4" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col-xl-5 lg-mb-30px text-center text-xl-start">
                        <h3 class="text-dark-gray fw-700 mb-0 ls-minus-2px">Recent case studies</h3>
                    </div>
                    <div class="col-xl-7 tab-style-04 text-center text-xl-end">
                        <!-- filter navigation -->
                        <!-- <ul class="portfolio-filter nav nav-tabs justify-content-center justify-content-xl-end border-0 fw-500">
                            <li class="nav active"><a data-filter="*" href="#">All</a></li>
                            <li class="nav"><a data-filter=".selected" href="#">Selected</a></li>
                            <li class="nav"><a data-filter=".digital" href="#">Digital</a></li>
                            <li class="nav"><a data-filter=".branding" href="#">Branding</a></li>
                            <li class="nav"><a data-filter=".web" href="#">Web</a></li>
                        </ul> -->
                        <!-- end filter navigation --> 
                    </div>
                </div> 
                <div class="row" data-anime='{  "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col-12 filter-content p-md-0">
                        <ul class="portfolio-modern portfolio-wrapper grid-loading grid grid-3col xxl-grid-3col xl-grid-3col lg-grid-3col md-grid-2col sm-grid-2col xs-grid-1col gutter-extra-large">
                            <li class="grid-sizer"></li>
                            <!-- start portfolio item -->
                            <li class="grid-item selected digital transition-inner-all">
                                <a href="#">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image border-radius-4px">
                                            <!-- <img src="https://via.placeholder.com/700x820" alt="" /> -->
                                        </div>
                                        <div class="portfolio-hover box-shadow-extra-large">
                                            <div class="bg-white d-flex align-items-center align-self-end text-start border-radius-4px ps-30px pe-30px pt-20px pb-20px lg-p-20px w-100">
                                                <div class="me-auto">
                                                    <div class="fs-12 fw-500 text-medium-gray text-uppercase lh-24">Branding</div>
                                                    <div class="fw-700 text-dark-gray text-uppercase lh-initial">Tailoring</div>
                                                </div>
                                                <div class="ms-auto"><i class="feather icon-feather-plus icon-extra-medium text-dark-gray lh-36"></i></div> 
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item web branding transition-inner-all">
                                <a href="#">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image border-radius-6px">
                                            <!-- <img src="https://via.placeholder.com/700x820" alt="" /> -->
                                        </div>
                                        <div class="portfolio-hover box-shadow-extra-large">
                                            <div class="bg-white d-flex align-items-center align-self-end text-start border-radius-4px ps-30px pe-30px pt-20px pb-20px lg-p-20px w-100">
                                                <div class="me-auto">
                                                    <div class="fs-12 fw-500 text-medium-gray text-uppercase lh-24">Design</div>
                                                    <div class="fw-700 text-dark-gray text-uppercase lh-initial">Spanio</div>
                                                </div>
                                                <div class="ms-auto"><i class="feather icon-feather-plus icon-extra-medium text-dark-gray lh-36"></i></div> 
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item web branding transition-inner-all">
                                <a href="#">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image border-radius-6px">
                                            <!-- <img src="https://via.placeholder.com/700x820" alt="" /> -->
                                        </div>
                                        <div class="portfolio-hover box-shadow-extra-large">
                                            <div class="bg-white d-flex align-items-center align-self-end text-start border-radius-4px ps-30px pe-30px pt-20px pb-20px lg-p-20px w-100">
                                                <div class="me-auto">
                                                    <div class="fs-12 fw-500 text-medium-gray text-uppercase lh-24">Branding</div>
                                                    <div class="fw-700 text-dark-gray text-uppercase lh-initial">Herbal</div>
                                                </div>
                                                <div class="ms-auto"><i class="feather icon-feather-plus icon-extra-medium text-dark-gray lh-36"></i></div> 
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item selected digital transition-inner-all">
                                <a href="#">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image border-radius-6px">
                                            <!-- <img src="https://via.placeholder.com/700x820" alt="" /> -->
                                        </div>
                                        <div class="portfolio-hover box-shadow-extra-large">
                                            <div class="bg-white d-flex align-items-center align-self-end text-start border-radius-4px ps-30px pe-30px pt-20px pb-20px lg-p-20px w-100">
                                                <div class="me-auto">
                                                    <div class="fs-12 fw-500 text-medium-gray text-uppercase lh-24">Brochure</div>
                                                    <div class="fw-700 text-dark-gray text-uppercase lh-initial">Cropo</div>
                                                </div>
                                                <div class="ms-auto"><i class="feather icon-feather-plus icon-extra-medium text-dark-gray lh-36"></i></div> 
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item selected branding transition-inner-all">
                                <a href="#">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image border-radius-6px">
                                            <!-- <img src="https://via.placeholder.com/700x820" alt="" /> -->
                                        </div>
                                        <div class="portfolio-hover box-shadow-extra-large">
                                            <div class="bg-white d-flex align-items-center align-self-end text-start border-radius-4px ps-30px pe-30px pt-20px pb-20px lg-p-20px w-100">
                                                <div class="me-auto">
                                                    <div class="fs-12 fw-500 text-medium-gray text-uppercase lh-24">Design</div>
                                                    <div class="fw-700 text-dark-gray text-uppercase lh-initial">Violator</div>
                                                </div>
                                                <div class="ms-auto"><i class="feather icon-feather-plus icon-extra-medium text-dark-gray lh-36"></i></div> 
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item digital web transition-inner-all">
                                <a href="#">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image border-radius-6px">
                                            <!-- <img src="https://via.placeholder.com/700x820" alt="" /> -->
                                        </div>
                                        <div class="portfolio-hover box-shadow-extra-large">
                                            <div class="bg-white d-flex align-items-center align-self-end text-start border-radius-4px ps-30px pe-30px pt-20px pb-20px lg-p-20px w-100">
                                                <div class="me-auto">
                                                    <div class="fs-12 fw-500 text-medium-gray text-uppercase lh-24">Digital</div>
                                                    <div class="fw-700 text-dark-gray text-uppercase lh-initial">Pixflow</div>
                                                </div>
                                                <div class="ms-auto"><i class="feather icon-feather-plus icon-extra-medium text-dark-gray lh-36"></i></div> 
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item --> 
                        </ul>
                    </div>
                </div> 
            </div>
        </section>
        <!-- end section -->
        <!-- start section -->
        <section class="pt-0">
            <div class="container background-no-repeat background-position-top" style>
                <div class="row justify-content-center mb-2">
                    <div class="col-xxl-6 col-lg-8 col-md-9 text-center" data-anime='{ "el": "childs", "translateY": [0, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'> 
                        <h3 class="text-dark-gray fw-700 ls-minus-2px">Brands That Believe in Us.</h3>
                    </div>
                </div>
                <div class="row justify-content-center align-items-center mb-6 sm-mb-8">  
                    <div class="col-xl-10 position-relative">
                        <div class="swiper magic-cursor testimonials-style-06" data-slider-options='{ "loop": true, "autoplay": { "delay": 4000, "disableOnInteraction": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "navigation": { "nextEl": ".swiper-button-next-nav", "prevEl": ".swiper-button-previous-nav", "effect": "fade" } }'>
                            <div class="swiper-wrapper">
                                <!-- start testimonial item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center justify-content-center">
                                        <div class="col-8 col-md-4 col-sm-6 text-center md-mb-30px">
                                            <!-- <img alt="" src="https://via.placeholder.com/270x245"> -->
                                        </div>
                                        <div class="col-lg-5 col-md-7 last-paragraph-no-margin text-center text-md-start">                                            
                                            <h6 class="text-dark-gray fw-700 ls-minus-2px">Babylon Group</h6>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">“Aculance has been a true digital growth partner for us. Their team completely transformed our online presence for Babylon Inn and Babylon International with engaging social media campaigns and impactful web strategies. Their consistency and creativity have been a major boost to our brand visibility.”</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Marketing Head, Babylon Group</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- end testimonial item -->
                                <!-- start testimonial item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center justify-content-center">
                                        <div class="col-8 col-md-4 col-sm-6 text-center md-mb-30px">
                                            <!-- <img alt="" src="https://via.placeholder.com/270x245"> -->
                                        </div>
                                        <div class="col-lg-5 col-md-7 last-paragraph-no-margin text-center text-md-start">
                                            <h6 class="text-dark-gray fw-700 ls-minus-2px">Farzi Cafe Raipur</h6>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">“Working with Aculance was a refreshing experience. Their creative team understood our vibe perfectly and delivered visually stunning social media content that reflects the Farzi experience. Engagement and footfall have both improved remarkably.”</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Restaurant Manager, Farzi Cafe Raipur</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- end testimonial item -->
                                <!-- start testimonial item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center justify-content-center">
                                        <div class="col-8 col-md-4 col-sm-6 text-center md-mb-30px">
                                            <!-- <img alt="" src="https://via.placeholder.com/270x245"> -->
                                        </div>
                                        <div class="col-lg-5 col-md-7 last-paragraph-no-margin text-center text-md-start">
                                            <h6 class="text-dark-gray fw-700 ls-minus-2px">Italfood.ae</h6>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">“The Aculance team has been instrumental in building Italfood’s online presence across the Middle East. From video marketing to SEO and brand storytelling, they helped us connect authentically with our audience and highlight the quality of our Italian cheeses.”</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Managing Director, Italfood.ae</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- end testimonial item -->
                                <!-- start testimonial item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center justify-content-center">
                                        <div class="col-8 col-md-4 col-sm-6 text-center md-mb-30px">
                                            <!-- <img alt="" src="https://via.placeholder.com/270x245"> -->
                                        </div>
                                        <div class="col-lg-5 col-md-7 last-paragraph-no-margin text-center text-md-start">
                                            <h6 class="text-dark-gray fw-700 ls-minus-2px">Conclusive.ae</h6>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">“Aculance Consultants helped us with complete digital strategy and lead generation for our Podcast Production and Web/App Development services. Their SEO insights and creative execution brought measurable results in a short time.”</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Founder, Conclusive.ae</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- end testimonial item -->
                                <!-- start testimonial item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center justify-content-center">
                                        <div class="col-8 col-md-4 col-sm-6 text-center md-mb-30px">
                                            <!-- <img alt="" src="https://via.placeholder.com/270x245"> -->
                                        </div>
                                        <div class="col-lg-5 col-md-7 last-paragraph-no-margin text-center text-md-start">
                                            <h6 class="text-dark-gray fw-700 ls-minus-2px">Solarka.in</h6>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">“Aculance handled our website development and digital marketing with precision. Their technical understanding and timely delivery helped us enhance our online credibility and attract more B2B inquiries. A reliable and proactive team!”</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Director, Solarka.in</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- end testimonial item -->
                            </div>
                            <!-- start slider navigation -->
                            <div class="swiper-button-previous-nav swiper-button-prev md-left-0px"><i class="feather icon-feather-arrow-left icon-extra-medium text-dark-gray"></i></div>
                            <div class="swiper-button-next-nav swiper-button-next md-right-0px"><i class="feather icon-feather-arrow-right icon-extra-medium text-dark-gray"></i></div>
                            <!-- end slider pagination -->
                        </div>
                    </div> 
                </div>
                <div class="row row-cols-1 row-cols-md-3 justify-content-center" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.1, 1], "rotateX": [50, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col sm-mb-30px">
                        <div class="bg-white h-100 border-radius-6px text-center box-shadow-quadruple-large box-shadow-quadruple-large-hover">
                            <div class="pt-10 pb-10">
                                <img src="{{ asset('public/uploads/images/logo-monday-dark-gray-02.svg') }}" class="h-40px md-h-35px sm-h-40px" alt="" />
                            </div>
                            <div class="border-top fs-16 p-15px lg-ps-25px lg-pe-25px md-ps-15px md-pe-15px last-paragraph-no-margin">
                                <p>Project management - <span class="fw-600 text-dark-gray">275% Growth</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col sm-mb-30px">
                        <div class="bg-white h-100 border-radius-6px text-center box-shadow-quadruple-large box-shadow-quadruple-large-hover">
                            <div class="pt-10 pb-10">
                                <img src="{{ asset('public/uploads/images/logo-dropbox-dark-gray-02.svg') }}" class="h-40px md-h-35px sm-h-40px" alt="" />
                            </div>
                            <div class="border-top fs-16 border-1 border-color-extra-medium-gray p-15px last-paragraph-no-margin">
                                <p>Team management - <span class="fw-600 text-dark-gray">195% Growth</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="bg-white h-100 border-radius-6px text-center box-shadow-quadruple-large box-shadow-quadruple-large-hover">
                            <div class="pt-10 pb-10">
                                <img src="{{ asset('public/uploads/images/logo-slack-dark-gray-02.svg') }}" class="h-40px md-h-35px sm-h-40px" alt="" />
                            </div>
                            <div class="border-top fs-16 border-1 border-color-extra-medium-gray p-15px last-paragraph-no-margin">
                                <p>Secure storage - <span class="fw-600 text-dark-gray">235% Growth</span></p>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </section>
        <!-- end section -->
        <!-- start section -->
        <section class="cover-background one-third-screen sm-h-500px pb-0 position-relative" style>
            <div class="opacity-extra-medium bg-dark-gray"></div> 
            <div class="container h-100"> 
                <div class="row align-items-center justify-content-center h-100">
                    <div class="col-xl-8 col-lg-10 mb-9 md-mb-15 position-relative z-index-1 text-center d-flex flex-wrap align-items-center justify-content-center" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>   
                        <span class="ps-25px pe-25px pt-5px pb-5px mb-25px text-uppercase text-white fs-12 ls-1px fw-600 border-radius-100px bg-gradient-dark-gray-transparent d-inline-flex align-items-center text-start sm-lh-20"><i class="bi bi-megaphone text-white d-inline-block align-middle icon-small me-10px"></i> Let’s Build Something Remarkable Together.</span>
                        <h2 class="text-white fw-600 ls-minus-2px mb-50px">We Create Smart, Creative Solutions That Help Your Business Grow.</h2> 
                        <a href="#" class="btn btn-extra-large btn-switch-text btn-gradient-purple-pink btn-rounded me-10px">
                            <span>
                                <span class="btn-double-text" data-text="Have an Idea? Let’s Build It">Have an Idea? Let’s Build It</span>
                                <span><i class="fa-solid fa-arrow-right"></i></span>
                            </span>
                        </a> 
                    </div>  
                </div> 
            </div>
            <div class="shape-image-animation p-0 w-100 bottom-minus-40px xl-bottom-0px d-none d-md-block"> 
                <svg xmlns="http://www.w3.org/2000/svg" widht="3000" height="400" viewBox="0 180 2500 200" fill="#ffffff"> 
                <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
                <animate
                    attributeName="d"
                    dur="5s"
                    values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
                    repeatCount="indefinite"
                    />
                </path>
                </svg>
            </div>
        </section>
        <!-- end section -->
        <!-- start subscription popup -->
        <div id="subscribe-popup" class="mfp-hide subscribe-popup">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8 p-60px pt-40px pb-40px xs-p-30px xs-pt-30px xs-pb-30px position-relative box-shadow-quadruple-large bg-white border-radius-10px">
                        <div class="row">
                            <div class="col-12 text-center mb-20px">
                                <!-- <img src="https://via.placeholder.com/160x160" alt=""/> -->
                            </div>
                            <div class="col-12 newsletter-popup position-relative">
                                <h5 class="d-inline-block fw-500 text-dark-gray ls-minus-1px mb-20px">Grow Your Business with <span class="fw-700">Aculance Consultants.</span></h5>
                                <div class="col icon-with-text-style-08 mb-5px" style="">
                                    <div class="feature-box feature-box-left-icon-middle d-inline-flex align-middle">
                                        <div class="feature-box-icon me-15px">
                                            <i class="bi bi-wallet2 icon-small text-base-color"></i>
                                        </div>
                                        <div class="feature-box-content">
                                            <span class="text-dark-gray">Increase conversions.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col icon-with-text-style-08 mb-5px" style="">
                                    <div class="feature-box feature-box-left-icon-middle d-inline-flex align-middle">
                                        <div class="feature-box-icon me-15px">
                                            <i class="bi bi-calendar-check icon-small text-base-color"></i>
                                        </div>
                                        <div class="feature-box-content">
                                            <span class="text-dark-gray">Save time & reduce marketing stress.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col icon-with-text-style-08 md-mb-15px" style="">
                                    <div class="feature-box feature-box-left-icon-middle d-inline-flex align-middle">
                                        <div class="feature-box-icon me-15px">
                                            <i class="bi bi-clock icon-small text-base-color"></i>
                                        </div>
                                        <div class="feature-box-content">
                                            <span class="text-dark-gray">Stand out in your industry.</span>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('contact') }}" class="btn btn-extra-large btn-gradient-purple-pink btn-rounded btn-box-shadow d-block mt-30px">Let's talk now <i class="fa-solid fa-arrow-right"></i></a>
                                <button title="Close (Esc)" type="button" class="mfp-close mfp-close-btn text-dark-gray mx-auto mt-10px">No thanks</button>
                            </div>
                            <button title="Close (Esc)" type="button" class="mfp-close text-dark-gray"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end subscription popup -->
        
    @include('/layout/footer')