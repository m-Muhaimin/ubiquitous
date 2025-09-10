<!doctype html>
<html lang="en">

<?php
    $css = '<link rel="stylesheet" href="assets/fonts/webfonts/plus-jakarta-sans/stylesheet.css" />';
?>
<?php include "./partials/head.php" ?>

<body>
    <div class="page-wrapper relative z-[1] bg-white">
        <!--...::: Header Start :::... -->
        <header class="site-header site-header--absolute is--white py-3" id="sticky-menu">
            <div class="container-default">
                <div class="flex items-center justify-between gap-x-8">
                    <!-- Header Logo -->
                    <a href="index.php" class="">
                        <img src="assets/img/logo-blue-dark.png" alt="Masco" width="109" height="24" />
                    </a>
                    <!-- Header Logo -->

                    <!-- Header Navigation -->
                    <div class="menu-block-wrapper">
                        <div class="menu-overlay"></div>
                        <nav class="menu-block" id="append-menu-header">
                            <div class="mobile-menu-head">
                                <div class="go-back">
                                    <i class="fa-solid fa-angle-left"></i>
                                </div>
                                <div class="current-menu-title"></div>
                                <div class="mobile-menu-close">&times;</div>
                            </div>
                            <ul class="site-menu-main">
                                <li class="nav-item nav-item-has-children">
                                    <a href="#" class="nav-link-item drop-trigger">Demo <i class="fa-solid fa-angle-down"></i>
                                    </a>
                                    <ul class="sub-menu" id="submenu-1">
                                        <li class="sub-menu--item">
                                            <a href="index.php">Digital agency</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-2.php">Chat software</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-3.php">Fitness App</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-4.php">Online Courses</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-5.php">SEO Agency</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-6.php">Cold Email</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-7.php">Web Hosting</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-8.php">Startup</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-9.php">Tracking Software</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-10.php">AI Writing Tool</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-11.php">Website Builder</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-12.php">AI Photo Editor</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-13.php">initial coin offering (ICO)</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-14.php">AI Content Generator</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="index-15.php">IT Service</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a href="about.php" class="nav-link-item">About</a>
                                </li>
                                <li class="nav-item nav-item-has-children">
                                    <a href="#" class="nav-link-item drop-trigger">Services
                                        <i class="fa-solid fa-angle-down"></i>
                                    </a>
                                    <ul class="sub-menu" id="submenu-2">
                                        <li class="sub-menu--item">
                                            <a href="services.php">Services</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="service-details.php">Service Details</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="nav-item nav-item-has-children">
                                    <a href="#" class="nav-link-item drop-trigger">Pages <i class="fa-solid fa-angle-down"></i>
                                    </a>
                                    <ul class="sub-menu" id="submenu-3">
                                        <li class="sub-menu--item nav-item-has-children">
                                            <a href="#" data-menu-get="h3" class="drop-trigger">blogs <i class="fa-solid fa-angle-right"></i></a>
                                            <ul class="sub-menu shape-none" id="submenu-4">
                                                <li class="sub-menu--item">
                                                    <a href="blog.php">blogs</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="blog-details.php">blog details</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="sub-menu--item nav-item-has-children">
                                            <a href="#" data-menu-get="h3" class="drop-trigger">Team
                                                <i class="fa-solid fa-angle-right"></i>
                                            </a>
                                            <ul class="sub-menu shape-none" id="submenu-5">
                                                <li class="sub-menu--item">
                                                    <a href="teams.php">Teams</a>
                                                </li>
                                                
                                            </ul>
                                        </li>
                                        <li class="sub-menu--item nav-item-has-children">
                                            <a href="#" data-menu-get="h3" class="drop-trigger">FAQ
                                                <i class="fa-solid fa-angle-right"></i>
                                            </a>
                                            <ul class="sub-menu shape-none" id="submenu-6">
                                                <li class="sub-menu--item">
                                                    <a href="faq.php">FAQ-1</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="faq-2.php">FAQ-2</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="faq-3.php">FAQ-3</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="faq-4.php">FAQ-4</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="sub-menu--item nav-item-has-children">
                                            <a href="#" data-menu-get="h3" class="drop-trigger">Portfolio
                                                <i class="fa-solid fa-angle-right"></i>
                                            </a>
                                            <ul class="sub-menu shape-none" id="submenu-7">
                                                <li class="sub-menu--item">
                                                    <a href="portfolio.php">Portfolio Classic</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="portfolio-2.php">Portfolio Masonry</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="portfolio-3.php">Portfolio Modern</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="portfolio-4.php">Portfolio Minimal</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="portfolio-details.php">Portfolio Details</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="sub-menu--item nav-item-has-children">
                                            <a href="#" data-menu-get="h3" class="drop-trigger">Pricing
                                                <i class="fa-solid fa-angle-right"></i>
                                            </a>
                                            <ul class="sub-menu shape-none" id="submenu-8">
                                                <li class="sub-menu--item">
                                                    <a href="pricing.php">Pricing-1</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="pricing-2.php">Pricing-2</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="sub-menu--item nav-item-has-children">
                                            <a href="#" data-menu-get="h3" class="drop-trigger">Careers
                                                <i class="fa-solid fa-angle-right"></i>
                                            </a>
                                            <ul class="sub-menu shape-none" id="submenu-9">
                                                <li class="sub-menu--item">
                                                    <a href="careers.php">Career</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="career-details.php">Career Details</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="sub-menu--item nav-item-has-children">
                                            <a href="#" data-menu-get="h3" class="drop-trigger">Utilities
                                                <i class="fa-solid fa-angle-right"></i>
                                            </a>
                                            <ul class="sub-menu shape-none" id="submenu-10">
                                                <li class="sub-menu--item">
                                                    <a href="login.php">Login</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="signup.php">Signup</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="reset-password.php">Reset Password</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="coming-soon.php">Coming Soon</a>
                                                </li>
                                                <li class="sub-menu--item">
                                                    <a href="error-404.php">Error 404</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="nav-item nav-item-has-children">
                                    <a href="#" class="nav-link-item drop-trigger">Contact
                                        <i class="fa-solid fa-angle-down"></i>
                                    </a>
                                    <ul class="sub-menu" id="submenu-11">
                                        <li class="sub-menu--item">
                                            <a href="contact.php">Contact-1</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="contact-2.php">Contact-2</a>
                                        </li>
                                        <li class="sub-menu--item">
                                            <a href="contact-3.php">Contact-3</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <!-- Header Navigation -->

                    <!-- Header User Event -->
                    <div class="flex items-center gap-6">
                        <a href="login.php" class="btn-text hidden hover:text-ColorBlue md:inline-block">Login</a>
                        <a href="signup.php" class="btn is-blue is-rounded btn-animation group hidden md:inline-block"><span>Sign up free</span></a>
                        <!-- Responsive Offcanvas Menu Button -->
                        <div class="block lg:hidden">
                            <button id="openBtn" class="hamburger-menu mobile-menu-trigger">
                                <span></span>
                                <span></span>
                                <span></span>
                            </button>
                        </div>
                    </div>
                    <!-- Header User Event -->
                </div>
            </div>
        </header>
        <!--...::: Header End :::... -->

        <main class="main-wrapper relative overflow-hidden">
            <!--...::: Breadcrumb Section Start :::... -->
            <?php
                $title='Our Services';
                $subTitle='Our Services';
            ?>
            <?php include "./partials/breadcrumb.php" ?>
            <!--...::: Breadcrumb Section End :::... -->

            <!--...::: Service Section Start :::... -->
            <div class="section-service">
                <div class="relative z-10 overflow-hidden">
                    <!-- Section Space -->
                    <div class="section-space">
                        <!-- Section Container -->
                        <div class="container-default">
                            <!-- Service List -->
                            <div class="grid gap-6 sm:grid-cols-2">
                                <!-- Service Item -->
                                <div class="jos" data-jos_delay="0">
                                    <div class="group rounded-[10px] bg-white p-8 transition-all duration-300 ease-in-out hover:shadow-[0_4px_60px_0_rgba(10,16,47,0.06)] lg:p-10">
                                        <div class="flex flex-col gap-x-10 gap-y-6 sm:gap-y-8 lg:flex-row">
                                            <div class="relative mx-auto flex w-16 items-center justify-center lg:w-[98px]">
                                                <img src="assets/img/icons/icon-black-service-1.svg" alt="icon-service-1" width="98" height="100" class="opcity-100 h-auto w-full transition-all duration-300 ease-in-out group-hover:opacity-0" />
                                                <img src="assets/img/icons/icon-blue-service-1.svg" alt="icon-service-1" width="98" height="100" class="absolute h-auto w-full opacity-0 transition-all duration-300 ease-in-out group-hover:opacity-100" />
                                            </div>
                                            <div class="flex-1 text-center lg:text-left">
                                                <div class="mb-4 text-xl font-semibold leading-[1.33] -tracking-[0.5px] text-ColorBlack lg:text-2xl">
                                                    Branding & Digital Strategies
                                                </div>
                                                <p class="mb-5 line-clamp-2 text-ColorBlack/80">
                                                    Brand strategy is all about developing a unique
                                                    identity that distinguishes your business from
                                                </p>
                                                <a href="service-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Find out more
                                                    <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Service Item -->
                                <!-- Service Item -->
                                <div class="jos" data-jos_delay="0.3">
                                    <div class="group rounded-[10px] bg-white p-8 transition-all duration-300 ease-in-out hover:shadow-[0_4px_60px_0_rgba(10,16,47,0.06)] lg:p-10">
                                        <div class="flex flex-col gap-x-10 gap-y-6 sm:gap-y-8 lg:flex-row">
                                            <div class="relative mx-auto flex w-16 items-center justify-center lg:w-[98px]">
                                                <img src="assets/img/icons/icon-black-service-2.svg" alt="icon-service-2" width="98" height="100" class="opcity-100 h-auto w-full transition-all duration-300 ease-in-out group-hover:opacity-0" />
                                                <img src="assets/img/icons/icon-blue-service-2.svg" alt="icon-service-2" width="98" height="100" class="absolute h-auto w-full opacity-0 transition-all duration-300 ease-in-out group-hover:opacity-100" />
                                            </div>
                                            <div class="flex-1 text-center lg:text-left">
                                                <div class="mb-4 text-xl font-semibold leading-[1.33] -tracking-[0.5px] text-ColorBlack lg:text-2xl">
                                                    Web Design & App Development
                                                </div>
                                                <p class="mb-5 line-clamp-2 text-ColorBlack/80">
                                                    Web design & development is an umbrella term that
                                                    describes the process of creating a website
                                                </p>
                                                <a href="service-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Find out more
                                                    <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Service Item -->
                                <!-- Service Item -->
                                <div class="jos" data-jos_delay="0.6">
                                    <div class="group rounded-[10px] bg-white p-8 transition-all duration-300 ease-in-out hover:shadow-[0_4px_60px_0_rgba(10,16,47,0.06)] lg:p-10">
                                        <div class="flex flex-col gap-x-10 gap-y-6 sm:gap-y-8 lg:flex-row">
                                            <div class="relative mx-auto flex w-16 items-center justify-center lg:w-[98px]">
                                                <img src="assets/img/icons/icon-black-service-3.svg" alt="icon-service-3" width="98" height="100" class="opcity-100 h-auto w-full transition-all duration-300 ease-in-out group-hover:opacity-0" />
                                                <img src="assets/img/icons/icon-blue-service-3.svg" alt="icon-service-3" width="98" height="100" class="absolute h-auto w-full opacity-0 transition-all duration-300 ease-in-out group-hover:opacity-100" />
                                            </div>
                                            <div class="flex-1 text-center lg:text-left">
                                                <div class="mb-4 text-xl font-semibold leading-[1.33] -tracking-[0.5px] text-ColorBlack lg:text-2xl">
                                                    Results-Driven Digital Marketing
                                                </div>
                                                <p class="mb-5 line-clamp-2 text-ColorBlack/80">
                                                    Digital marketing potential customers using the
                                                    internet & other forms of digital communication
                                                </p>
                                                <a href="service-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Find out more
                                                    <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Service Item -->
                                <!-- Service Item -->
                                <div class="jos" data-jos_delay="0.9">
                                    <div class="group rounded-[10px] bg-white p-8 transition-all duration-300 ease-in-out hover:shadow-[0_4px_60px_0_rgba(10,16,47,0.06)] lg:p-10">
                                        <div class="flex flex-col gap-x-10 gap-y-6 sm:gap-y-8 lg:flex-row">
                                            <div class="relative mx-auto flex w-16 items-center justify-center lg:w-[98px]">
                                                <img src="assets/img/icons/icon-black-service-4.svg" alt="icon-service-4" width="98" height="100" class="opcity-100 h-auto w-full transition-all duration-300 ease-in-out group-hover:opacity-0" />
                                                <img src="assets/img/icons/icon-blue-service-4.svg" alt="icon-service-4" width="98" height="100" class="absolute h-auto w-full opacity-0 transition-all duration-300 ease-in-out group-hover:opacity-100" />
                                            </div>
                                            <div class="flex-1 text-center lg:text-left">
                                                <div class="mb-4 text-xl font-semibold leading-[1.33] -tracking-[0.5px] text-ColorBlack lg:text-2xl">
                                                    Custom Software Development
                                                </div>
                                                <p class="mb-5 line-clamp-2 text-ColorBlack/80">
                                                    Custom Software Development is the process of
                                                    conceptualizing, designing, building & deploying
                                                </p>
                                                <a href="service-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Find out more
                                                    <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Service Item -->
                                <!-- Service Item -->
                                <div class="jos" data-jos_delay="1.2">
                                    <div class="group rounded-[10px] bg-white p-8 transition-all duration-300 ease-in-out hover:shadow-[0_4px_60px_0_rgba(10,16,47,0.06)] lg:p-10">
                                        <div class="flex flex-col gap-x-10 gap-y-6 sm:gap-y-8 lg:flex-row">
                                            <div class="relative mx-auto flex w-16 items-center justify-center lg:w-[98px]">
                                                <img src="assets/img/icons/icon-black-service-5.svg" alt="icon-service-5" width="98" height="100" class="opcity-100 h-auto w-full transition-all duration-300 ease-in-out group-hover:opacity-0" />
                                                <img src="assets/img/icons/icon-blue-service-5.svg" alt="icon-service-5" width="98" height="100" class="absolute h-auto w-full opacity-0 transition-all duration-300 ease-in-out group-hover:opacity-100" />
                                            </div>
                                            <div class="flex-1 text-center lg:text-left">
                                                <div class="mb-4 text-xl font-semibold leading-[1.33] -tracking-[0.5px] text-ColorBlack lg:text-2xl">
                                                    Search Engine Optimization
                                                </div>
                                                <p class="mb-5 line-clamp-2 text-ColorBlack/80">
                                                    SEO is the practice of orienting your website to
                                                    rank higher on a sear engine results more traffic
                                                </p>
                                                <a href="service-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Find out more
                                                    <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Service Item -->
                                <!-- Service Item -->
                                <div class="jos" data-jos_delay="1.5">
                                    <div class="group rounded-[10px] bg-white p-8 transition-all duration-300 ease-in-out hover:shadow-[0_4px_60px_0_rgba(10,16,47,0.06)] lg:p-10">
                                        <div class="flex flex-col gap-x-10 gap-y-6 sm:gap-y-8 lg:flex-row">
                                            <div class="relative mx-auto flex w-16 items-center justify-center lg:w-[98px]">
                                                <img src="assets/img/icons/icon-black-service-6.svg" alt="icon-service-6" width="98" height="100" class="opcity-100 h-auto w-full transition-all duration-300 ease-in-out group-hover:opacity-0" />
                                                <img src="assets/img/icons/icon-blue-service-6.svg" alt="icon-service-6" width="98" height="100" class="absolute h-auto w-full opacity-0 transition-all duration-300 ease-in-out group-hover:opacity-100" />
                                            </div>
                                            <div class="flex-1 text-center lg:text-left">
                                                <div class="mb-4 text-xl font-semibold leading-[1.33] -tracking-[0.5px] text-ColorBlack lg:text-2xl">
                                                    Social Media Strategies
                                                </div>
                                                <p class="mb-5 line-clamp-2 text-ColorBlack/80">
                                                    A social media strategy is an outline of content
                                                    that your business will post, the responsibilities
                                                </p>
                                                <a href="service-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Find out more
                                                    <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Service Item -->
                            </div>
                            <!-- Service List -->
                        </div>
                        <!-- Section Container -->
                    </div>
                    <!-- Section Space -->
                </div>
            </div>
            <!--...::: Service Section End :::... -->

            <!-- Horizontal Separator -->
            <div class="horizontal-line bg-ColorBlack"></div>

            <!--...::: Service Hero Section Start :::... -->
            <section class="section-about-hero">
                <!-- Section Space -->
                <div class="section-space">
                    <!-- Section Container -->
                    <div class="container-custom has-container-custom">
                        <!-- About Hero Area -->
                        <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-[60px] xl:gap-[100px] xxl:grid-cols-[1fr_minmax(0,_1.1fr)]">
                            <!-- About Hero Image Block -->
                            <div class="jos order-2 lg:order-1" data-jos_animation="fade-left" data-jos_delay="0">
                                <div class="relative flex items-center justify-center mx-auto lg:mx-0 max-w-full sm:max-w-[80%] md:max-w-[70%] lg:max-w-full">
                                    <img src="assets/img/th-1/about-hero-2.jpg" alt="hero image" width="580" height="550" class="h-auto w-full" />
                                    <a data-fslightbox="gallery" href="https://www.youtube.com/watch?v=3nQNiWdeH2Q" class="group group absolute flex h-[100px] w-[100px] items-center justify-center rounded-[50%] bg-white text-ColorBlue" aria-label="video-play">
                                        <span class="text-2xl transition-all duration-300 ease-linear group-hover:scale-110"><i class="fa-solid fa-play"></i></span>
                                    </a>
                                </div>
                            </div>
                            <!-- About Hero Image Block -->
                            <!-- About Hero Content Block -->
                            <div class="jos order-1 lg:order-2" data-jos_animation="fade-right" data-jos_delay="0.3">
                                <!-- Section Wrapper -->
                                <div>
                                    <!-- Section Block -->
                                    <div class="mb-5">
                                        <h2>
                                            Our vision is to build brands and provide world-class
                                            experiences to our clients
                                        </h2>
                                    </div>
                                    <!-- Section Block -->
                                    <p>
                                        SINCE 1998, we transform bold business ideas into
                                        exceptional digital products. We ideate, design, and
                                        develop data-driven digital products made to answer
                                        business challenges.
                                    </p>
                                    <!-- Horizontal Line Separator -->
                                    <div class="my-7 h-px w-full bg-ColorBlack opacity-10 xl:my-10 xxl:my-14"></div>
                                    <!-- BlockQuote Block-->
                                    <div>
                                        <blockquote class="mb-6 font-semibold italic text-opacity-80">
                                            “We love what we do & create partnerships with our
                                            clients to ensure their digital transformation is
                                            positioned for long-term success.”
                                        </blockquote>
                                        <div class="flex flex-col items-center gap-4 lg:flex-row">
                                            <img src="assets/img/th-1/about-hero-user-blockquote-img.jpg" alt="about-hero-user-blockquote-img" width="60" height="60" class="mx-auto h-[60px] w-[60px] rounded-[50%] lg:mx-0" />
                                            <div>
                                                <span class="block font-semibold">Karen Lynn</span>
                                                <span class="text-sm text-opacity-80">CEO & Co-founder @ Company</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Section Wrapper -->
                            </div>
                            <!-- About Hero Content Block -->
                        </div>
                        <!-- About Hero Area -->
                    </div>
                    <!-- Section Container -->
                </div>
                <!-- Section Space -->
            </section>
            <!--...::: Service Hero Section End :::... -->

            <!--...::: Pricing Section Start :::... -->
            <section class="section-pricing">
                <div class="bg-ColorOffWhite">
                    <!-- Section Space -->
                    <div class="section-space">
                        <!-- Section Container -->
                        <div class="container-default">
                            <!-- Section Content Wrapper -->
                            <div class="jos mb-[60px] xl:mb-20">
                                <!-- Section Content Block -->
                                <div class="mx-auto max-w-[600px]">
                                    <h2 class="text-center">
                                        Choice the right pricing plan that suits your need
                                    </h2>
                                </div>
                                <!-- Section Content Block -->
                            </div>
                            <!-- Section Content Wrapper -->

                            <!-- Pricing List -->
                            <div class="grid gap-x-6 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
                                <!-- Pricing Item -->
                                <div class="jos" data-jos_animation="flip-left" data-jos_delay="0">
                                    <div class="hover-solid-shadow h-full">
                                        <div class="rounded-[10px] border-2 border-ColorBlack bg-white p-7 xl:p-10 h-full">
                                            <!-- Pricing Content Top -->
                                            <div class="text-center text-ColorBlack">
                                                <span class="text-xl font-bold">Free Plan</span>
                                                <div class="text-[28px] font-normal leading-[2.85]">
                                                    $<span class="text-[48px] font-bold leading-[1.3] xl:text-[58px]">00</span>/month
                                                </div>
                                                <span class="text-sm text-ColorBlack/70">No credit card required</span>
                                            </div>
                                            <!-- Pricing Content Top -->
                                            <!-- Horizontal Line Separator -->
                                            <div class="my-10 h-px w-full bg-ColorBlack/10"></div>
                                            <!-- Horizontal Line Separator -->
                                            <!-- Pricing Data list -->
                                            <ul class="flex flex-col gap-y-6 text-base font-semibold text-ColorBlack xl:px-[18px]">
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Unlimited chats & websites
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    60-day conversations history
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Basic widget customization
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Web, desktop & mobile apps
                                                </li>
                                                <li class="flex gap-x-3 text-ColorBlack/10">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Engage visitors via visitor list
                                                </li>
                                                <li class="flex gap-x-3 text-ColorBlack/10">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Engage with automatic messages
                                                </li>
                                            </ul>
                                            <!-- Pricing Data list -->
                                            <div class="mt-10 flex justify-center">
                                                <button class="btn is-white is-rounded is-large group w-full border-2">
                                                    Purchase now
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Pricing Item -->
                                <!-- Pricing Item -->
                                <div class="jos" data-jos_animation="flip-left" data-jos_delay="0">
                                    <div class="hover-solid-shadow h-full">
                                        <div class="rounded-[10px] border-2 border-ColorBlack bg-white p-7 xl:p-10 h-full">
                                            <!-- Pricing Content Top -->
                                            <div class="text-center text-ColorBlack">
                                                <span class="text-xl font-bold">Popular Plan</span>
                                                <div class="text-[28px] font-normal leading-[2.85]">
                                                    $<span class="text-[48px] font-bold leading-[1.3] xl:text-[58px]">199</span>/month
                                                </div>
                                                <span class="text-sm text-ColorBlack/70">No credit card required</span>
                                            </div>
                                            <!-- Pricing Content Top -->
                                            <!-- Horizontal Line Separator -->
                                            <div class="my-10 h-px w-full bg-ColorBlack/10"></div>
                                            <!-- Horizontal Line Separator -->
                                            <!-- Pricing Data list -->
                                            <ul class="flex flex-col gap-y-6 text-base font-semibold text-ColorBlack xl:px-[18px]">
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Live chat + email + FB Messenger
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    3-year conversations history
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Advanced widget customization
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    24/7 system monitoring facility
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Engage visitors via visitor list
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Engage with automatic messages
                                                </li>
                                            </ul>
                                            <!-- Pricing Data list -->
                                            <div class="mt-10 flex justify-center">
                                                <button class="btn is-blue is-rounded is-large group w-full border-2">
                                                    Purchase now
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Pricing Item -->
                                <!-- Pricing Item -->
                                <div class="jos" data-jos_animation="flip-left" data-jos_delay="0">
                                    <div class="hover-solid-shadow h-full">
                                        <div class="rounded-[10px] border-2 border-ColorBlack bg-white p-7 xl:p-10 h-full">
                                            <!-- Pricing Content Top -->
                                            <div class="text-center text-ColorBlack">
                                                <span class="text-xl font-bold">Standard Plan</span>
                                                <div class="text-[28px] font-normal leading-[2.85]">
                                                    $<span class="text-[48px] font-bold leading-[1.3] xl:text-[58px]">49</span>/month
                                                </div>
                                                <span class="text-sm text-ColorBlack/70">No credit card required</span>
                                            </div>
                                            <!-- Pricing Content Top -->
                                            <!-- Horizontal Line Separator -->
                                            <div class="my-10 h-px w-full bg-ColorBlack/10"></div>
                                            <!-- Horizontal Line Separator -->
                                            <!-- Pricing Data list -->
                                            <ul class="flex flex-col gap-y-6 text-base font-semibold text-ColorBlack xl:px-[18px]">
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Live chat + email + FB Messenger
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    3-year conversations history
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Advanced widget customization
                                                </li>
                                                <li class="flex gap-x-3">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    24/7 system monitoring facility
                                                </li>
                                                <li class="flex gap-x-3 text-ColorBlack/10">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Engage visitors via visitor list
                                                </li>
                                                <li class="flex gap-x-3 text-ColorBlack/10">
                                                    <span class="text-xl">
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    Engage with automatic messages
                                                </li>
                                            </ul>
                                            <!-- Pricing Data list -->
                                            <div class="mt-10 flex justify-center">
                                                <button class="btn is-white is-rounded is-large group w-full border-2">
                                                    Purchase now
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Pricing Item -->
                            </div>
                            <!-- Pricing List -->
                        </div>
                        <!-- Section Container -->
                    </div>
                    <!-- Section Space -->
                </div>
            </section>
            <!--...::: Pricing Section Start :::... -->

            <!--...::: FAQ Section Start :::... -->
            <section class="section-faq">
                <div class="relative z-10 overflow-hidden">
                    <!-- Section Space -->
                    <div class="section-space">
                        <!-- Section Container -->
                        <div class="container-default">
                            <!-- Section Content Wrapper -->
                            <div class="jos mb-[60px] xl:mb-20">
                                <!-- Section Content Block -->
                                <div class="mx-auto max-w-[625px]">
                                    <h2 class="text-center">
                                        Frequently asked questions about our digital agency
                                    </h2>
                                </div>
                                <!-- Section Content Block -->
                            </div>
                            <!-- Section Content Wrapper -->
                            <!-- FAQ Area -->
                            <div class="jos">
                                <!-- Accordion List -->
                                <ul class="mx-auto max-w-[1076px] rounded-[10px] border border-ColorBlack">
                                    <!-- Accordion Item -->
                                    <li class="accordion-item active overflow-hidden border-b border-ColorBlack p-[30px] last:border-b-0">
                                        <!-- Accordion Header -->
                                        <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                            <button class="flex-1 text-left">
                                                Q. What is a digital agency?
                                            </button>
                                            <div class="accordion-icon-1 relative flex h-5 w-5 items-center justify-center rounded-[50%] bg-ColorBlue">
                                                <span class="inline-block h-0.5 w-[10px] rounded-sm bg-white"></span>
                                                <span class="absolute inline-block h-[10px] w-0.5 rotate-0 rounded-sm bg-white"></span>
                                            </div>
                                        </div>
                                        <!-- Accordion Header -->
                                        <!-- Accordion Body -->
                                        <div class="accordion-body max-w-[826px] opacity-80">
                                            <p class="pt-5">
                                                A digital agency is a company that leverages digital
                                                channels to grow their clients’ brands online. ls and
                                                technologies such as web design, digital marketing,
                                                creative design and app development.
                                            </p>
                                        </div>
                                        <!-- Accordion Body -->
                                    </li>
                                    <!-- Accordion Item -->
                                    <!-- Accordion Item -->
                                    <li class="accordion-item overflow-hidden border-b border-ColorBlack p-[30px] last:border-b-0">
                                        <!-- Accordion Header -->
                                        <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                            <button class="flex-1 text-left">
                                                Q. What services does a digital agency provide?
                                            </button>
                                            <div class="accordion-icon-1 relative flex h-5 w-5 items-center justify-center rounded-[50%] bg-ColorBlue">
                                                <span class="inline-block h-0.5 w-[10px] rounded-sm bg-white"></span>
                                                <span class="absolute inline-block h-[10px] w-0.5 rotate-0 rounded-sm bg-white"></span>
                                            </div>
                                        </div>
                                        <!-- Accordion Header -->
                                        <!-- Accordion Body -->
                                        <div class="accordion-body max-w-[826px] opacity-80">
                                            <p class="pt-5">
                                                A digital agency is a company that leverages digital
                                                channels to grow their clients’ brands online. ls and
                                                technologies such as web design, digital marketing,
                                                creative design and app development.
                                            </p>
                                        </div>
                                        <!-- Accordion Body -->
                                    </li>
                                    <!-- Accordion Item -->
                                    <!-- Accordion Item -->
                                    <li class="accordion-item overflow-hidden border-b border-ColorBlack p-[30px] last:border-b-0">
                                        <!-- Accordion Header -->
                                        <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                            <button class="flex-1 text-left">
                                                Q. Hiring a digital agency vs hiring in-house: What is
                                                the difference?
                                            </button>
                                            <div class="accordion-icon-1 relative flex h-5 w-5 items-center justify-center rounded-[50%] bg-ColorBlue">
                                                <span class="inline-block h-0.5 w-[10px] rounded-sm bg-white"></span>
                                                <span class="absolute inline-block h-[10px] w-0.5 rotate-0 rounded-sm bg-white"></span>
                                            </div>
                                        </div>
                                        <!-- Accordion Header -->
                                        <!-- Accordion Body -->
                                        <div class="accordion-body max-w-[826px] opacity-80">
                                            <p class="pt-5">
                                                A digital agency is a company that leverages digital
                                                channels to grow their clients’ brands online. ls and
                                                technologies such as web design, digital marketing,
                                                creative design and app development.
                                            </p>
                                        </div>
                                        <!-- Accordion Body -->
                                    </li>
                                    <!-- Accordion Item -->
                                    <!-- Accordion Item -->
                                    <li class="accordion-item overflow-hidden border-b border-ColorBlack p-[30px] last:border-b-0">
                                        <!-- Accordion Header -->
                                        <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                            <button class="flex-1 text-left">
                                                Q. What questions should you ask when interviewing a
                                                digital agency?
                                            </button>
                                            <div class="accordion-icon-1 relative flex h-5 w-5 items-center justify-center rounded-[50%] bg-ColorBlue">
                                                <span class="inline-block h-0.5 w-[10px] rounded-sm bg-white"></span>
                                                <span class="absolute inline-block h-[10px] w-0.5 rotate-0 rounded-sm bg-white"></span>
                                            </div>
                                        </div>
                                        <!-- Accordion Header -->
                                        <!-- Accordion Body -->
                                        <div class="accordion-body max-w-[826px] opacity-80">
                                            <p class="pt-5">
                                                A digital agency is a company that leverages digital
                                                channels to grow their clients’ brands online. ls and
                                                technologies such as web design, digital marketing,
                                                creative design and app development.
                                            </p>
                                        </div>
                                        <!-- Accordion Body -->
                                    </li>
                                    <!-- Accordion Item -->
                                    <!-- Accordion Item -->
                                    <li class="accordion-item overflow-hidden border-b border-ColorBlack p-[30px] last:border-b-0">
                                        <!-- Accordion Header -->
                                        <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                            <button class="flex-1 text-left">
                                                Q. How do digital agencies charge for their services?
                                            </button>
                                            <div class="accordion-icon-1 relative flex h-5 w-5 items-center justify-center rounded-[50%] bg-ColorBlue">
                                                <span class="inline-block h-0.5 w-[10px] rounded-sm bg-white"></span>
                                                <span class="absolute inline-block h-[10px] w-0.5 rotate-0 rounded-sm bg-white"></span>
                                            </div>
                                        </div>
                                        <!-- Accordion Header -->
                                        <!-- Accordion Body -->
                                        <div class="accordion-body max-w-[826px] opacity-80">
                                            <p class="pt-5">
                                                A digital agency is a company that leverages digital
                                                channels to grow their clients’ brands online. ls and
                                                technologies such as web design, digital marketing,
                                                creative design and app development.
                                            </p>
                                        </div>
                                        <!-- Accordion Body -->
                                    </li>
                                    <!-- Accordion Item -->
                                </ul>
                                <!-- Accordion List -->

                                <div class="jos mt-[60px] flex justify-center xl:mt-20">
                                    <a href="contact.php" class="btn is-blue is-rounded btn-animation is-large group"><span>Still, have any questions? Contact us</span></a>
                                </div>
                            </div>
                            <!-- FAQ Area -->
                        </div>
                        <!-- Section Container -->
                    </div>
                    <!-- Section Space -->
                </div>
            </section>
            <!--...::: FAQ Section End :::... -->
        </main>

        <!--...::: Footer Section Start :::... -->
        <?php include "./partials/footer.php" ?>
        <!--...::: Footer Section End :::... -->
    </div>

    <!--Vendor js-->
    <?php include "./partials/script.php" ?>
</body>

</html>
