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
                $title='Careers';
                $subTitle='Careers';
            ?>
            <?php include "./partials/breadcrumb.php" ?>
            <!--...::: Breadcrumb Section End :::... -->

            <!--...::: Careers Section Start :::... -->
            <div class="section-careers">
                <!-- Section Space -->
                <div class="section-space">
                    <!-- Section Container -->
                    <div class="container-default">
                        <img src="assets/img/th-1/careers-hero-image.jpg" alt="careers-hero-image" width="1296" height="600" class="mb-[60px] h-auto w-full rounded-[10px] lg:mb-20" />

                        <!-- Section Content Wrapper -->
                        <div class="jos mb-[60px] flex flex-wrap justify-center gap-10 text-center lg:mb-20 xl:justify-between xl:text-left">
                            <!-- Section Content Block -->
                            <div>
                                <h2>Curently open positions</h2>
                            </div>
                            <!-- Section Content Block -->

                            <!-- Career Tab Button Block-->
                            <div class="flex flex-wrap justify-center gap-4">
                                <button class="tab-button btn tab-btn-blue is-rounded active h-[50px]" data-tab="all">
                                    All
                                </button>
                                <button class="tab-button btn tab-btn-blue is-rounded h-[50px]" data-tab="design">
                                    Design
                                </button>
                                <button class="tab-button btn tab-btn-blue is-rounded h-[50px]" data-tab="development">
                                    Development
                                </button>
                                <button class="tab-button btn tab-btn-blue is-rounded h-[50px]" data-tab="business">
                                    Business
                                </button>
                            </div>
                            <!-- Career Tab Button Block-->
                        </div>
                        <!-- Section Content Wrapper -->

                        <!-- Career List -->
                        <div class="tab-content grid gap-6 md:grid-cols-2" id="all">
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        UI/UX and product designer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            London, UK
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $25k-$40k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0.3">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Junior content writer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Remote
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            United State
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $10k-$35k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0.6">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Junior video editor
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            California
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $35k-$45k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0.9">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Graphic designer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            New York
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $45k-$60k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="1.2">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Backend developer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Remote
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            United State
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $15k-$35k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="1.5">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Marketing manager
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            London, UK
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $45k-$60k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                        </div>
                        <!-- Career List -->
                        <!-- Career List -->
                        <div class="tab-content grid hidden gap-6 md:grid-cols-2" id="design">
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        UI/UX and product designer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            London, UK
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $25k-$40k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0.6">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Junior video editor
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            California
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $35k-$45k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0.9">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Graphic designer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            New York
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $45k-$60k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                        </div>
                        <!-- Career List -->
                        <!-- Career List -->
                        <div class="tab-content grid hidden gap-6 md:grid-cols-2" id="development">
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="1.2">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Backend developer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Remote
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            United State
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $15k-$35k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                        </div>
                        <!-- Career List -->
                        <!-- Career List -->
                        <div class="tab-content grid hidden gap-6 md:grid-cols-2" id="business">
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="0.3">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Junior content writer
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Remote
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            United State
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $10k-$35k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                            <!-- Career Item -->
                            <div class="jos" data-jos_delay="1.5">
                                <div class="group rounded-[10px] border border-[#E6E6E6] bg-white p-[30px] transition-all duration-300 hover:border-ColorOffWhite hover:bg-ColorOffWhite md:p-10">
                                    <div class="mb-[15px] text-xl font-semibold tracking-tighter text-ColorBlack md:text-2xl">
                                        Marketing manager
                                    </div>
                                    <p class="mb-0 text-ColorBlack/80">
                                        Specify the job position you are applying for & Introduce
                                        yourself and highlight your skills and qualifications.
                                        Tailor your resume
                                    </p>
                                    <div class="my-5 flex flex-wrap gap-x-6 gap-y-3 text-ColorBlack md:my-[30px]">
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-clock"></i></span>
                                            Full Time
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-sharp fa-solid fa-location-dot"></i></span>
                                            London, UK
                                        </div>
                                        <div class="flex gap-1">
                                            <span><i class="fa-solid fa-money-bills-simple"></i></span>
                                            $45k-$60k
                                        </div>
                                    </div>
                                    <a href="career-details.php" class="inline-flex items-center gap-x-2 text-base font-bold text-ColorBlack group-hover:text-ColorBlue">Apply now
                                        <span class="transition-all duration-300 ease-in-out group-hover:translate-x-2">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Career Item -->
                        </div>
                        <!-- Career List -->

                        <div class="jos mt-10 flex justify-center lg:mt-20">
                            <a href="contact.php" class="btn is-blue is-rounded btn-animation is-large group"><span>Can’t find your role? Contact us</span></a>
                        </div>
                    </div>
                    <!-- Section Container -->
                </div>
                <!-- Section Space -->
            </div>
            <!--...::: Careers Section End :::... -->

            <!--...::: Brand Section Start :::... -->
            <div class="section-brand">
                <div class="jos">
                    <!-- Section Space -->
                    <div class="section-space-bottom">
                        <!-- Section Container -->
                        <div class="container-default">
                            <div class="mx-auto mb-10 max-w-[80%] text-center text-xl font-semibold leading-[1.4] opacity-70 md:mb-16 lg:mb-20 lg:max-w-2xl">
                                From start-ups to Fortune 500, we partner with brands of all
                                sizes
                            </div>
                            <!-- Brand Slider -->
                            <div class="swiper brand-slider">
                                <!-- Additional required wrapper -->
                                <div class="swiper-wrapper">
                                    <!-- Slides -->
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-1.png" alt="brand-1" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-2.png" alt="brand-2" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-3.png" alt="brand-3" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-4.png" alt="brand-4" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-5.png" alt="brand-5" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-1.png" alt="brand-1" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-2.png" alt="brand-2" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-3.png" alt="brand-3" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-4.png" alt="brand-4" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/th-1/brand-5.png" alt="brand-5" width="186" height="46" class="h-auto w-fit" />
                                    </div>
                                </div>
                            </div>
                            <!-- Brand Slider -->
                        </div>
                        <!-- Section Container -->
                    </div>
                    <!-- Section Space -->
                </div>
            </div>
            <!--...::: Brand Section End :::... -->
        </main>

        <!--...::: Footer Section Start :::... -->
        <?php include "./partials/footer.php" ?>
        <!--...::: Footer Section End :::... -->
    </div>

    <!--Vendor js-->
    <?php include "./partials/script.php" ?>
</body>

</html>
