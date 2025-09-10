<!doctype html>
<html lang="en">

<?php
    $css = '<link rel="stylesheet" href="assets/fonts/webfonts/plus-jakarta-sans/stylesheet.css" />';
?>
<?php include "./partials/head.php" ?>

<body>
    <div class="page-wrapper relative z-[1] bg-white">
        <!--...::: Header Start :::... -->
        <?php include "./partials/header.php" ?>
        <!--...::: Header End :::... -->

        <main class="main-wrapper relative overflow-hidden">
            <!--...::: Breadcrumb Section Start :::... -->
            <?php
                $title='FAQs';
                $subTitle='FAQ';
            ?>
            <?php include "./partials/breadcrumb.php" ?>
            <!--...::: Breadcrumb Section End :::... -->

            <!--...::: FAQ Section Start :::... -->
            <div class="section-faq">
                <div class="relative z-10 overflow-hidden">
                    <!-- Section Space -->
                    <div class="section-space">
                        <!-- Section Container -->
                        <div class="container-default">
                            <!-- FAQ Area -->
                            <div class="grid gap-[30px] md:grid-cols-[minmax(0,0.5fr)_1fr] lg:grid-cols-[minmax(0,0.4fr)_1fr] xxl:grid-cols-[minmax(0,0.33fr)_1fr]">
                                <div>
                                    <!-- Career Tab Button Block-->
                                    <div class="flex flex-row flex-wrap justify-center gap-3 text-ColorBlack md:flex-col md:justify-start md:gap-6">
                                        <button class="active tab-button tab-text text-left text-2xl font-semibold leading-[1.4] -tracking-[1px] xl:text-3xl" data-tab="general-question">
                                            General Question
                                        </button>
                                        <button class="tab-button tab-text text-left text-2xl font-semibold leading-[1.4] -tracking-[1px] xl:text-3xl" data-tab="account-support">
                                            Account & Support
                                        </button>
                                        <button class="tab-button tab-text text-left text-2xl font-semibold leading-[1.4] -tracking-[1px] xl:text-3xl" data-tab="purchasing-online">
                                            Purchasing Online
                                        </button>
                                        <button class="tab-button tab-text text-left text-2xl font-semibold leading-[1.4] -tracking-[1px] xl:text-3xl" data-tab="technical-methods">
                                            Technical Methods
                                        </button>
                                    </div>
                                    <!-- Career Tab Button Block-->
                                </div>
                                <!-- FAQ Block -->
                                <div>
                                    <!-- Accordion List -->
                                    <ul class="tab-content grid gap-[34px]" id="general-question">
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow active">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Hiring a digital agency vs hiring in-house:
                                                        What is the difference?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Do I have a promotional or discount code?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                    </ul>
                                    <!-- Accordion List -->
                                    <!-- Accordion List -->
                                    <ul class="tab-content grid hidden gap-[34px]" id="account-support">
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow active">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Do I have a promotional or discount code?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Hiring a digital agency vs hiring in-house:
                                                        What is the difference?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                    </ul>
                                    <!-- Accordion List -->
                                    <!-- Accordion List -->
                                    <ul class="tab-content grid hidden gap-[34px]" id="purchasing-online">
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow active">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Hiring a digital agency vs hiring in-house:
                                                        What is the difference?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Do I have a promotional or discount code?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                    </ul>
                                    <!-- Accordion List -->
                                    <!-- Accordion List -->
                                    <ul class="tab-content grid hidden gap-[34px]" id="technical-methods">
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow active">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Do I have a promotional or discount code?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. What kind of support do I get from any plan?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                        <!-- Accordion Item -->
                                        <li class="accordion-item accordion-solid-shadow">
                                            <div class="overflow-hidden rounded-[10px] border-2 border-ColorBlack bg-white p-[30px]">
                                                <!-- Accordion Header -->
                                                <div class="accordion-header flex justify-between gap-6 text-xl font-semibold text-ColorBlack">
                                                    <button class="flex-1 text-left">
                                                        Q. Hiring a digital agency vs hiring in-house:
                                                        What is the difference?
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
                                                        A digital agency is a company that leverages
                                                        digital channels to grow their clients’ brands
                                                        online. ls and technologies such as web design,
                                                        digital marketing, creative design and app
                                                        development.
                                                    </p>
                                                </div>
                                                <!-- Accordion Body -->
                                            </div>
                                        </li>
                                        <!-- Accordion Item -->
                                    </ul>
                                    <!-- Accordion List -->
                                </div>
                                <!-- FAQ Block -->
                            </div>
                            <!-- FAQ Area -->
                        </div>
                        <!-- Section Container -->
                    </div>
                    <!-- Section Space -->
                </div>
            </div>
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
