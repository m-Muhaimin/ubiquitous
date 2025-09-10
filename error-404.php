<!doctype html>
<html lang="en">

<?php
    $css = '<link rel="stylesheet" href="assets/fonts/webfonts/plus-jakarta-sans/stylesheet.css" />';
    $script = 'false';
?>
<?php include "./partials/head.php" ?>

<body>
    <div class="page-wrapper relative z-[1] bg-white">
        <!--...::: Header Start :::... -->
        <?php include "./partials/header.php" ?>
        <!--...::: Header End :::... -->

        <main class="main-wrapper relative overflow-hidden">
            <!--...::: 404 Section Start :::... -->
            <section class="section-404">
                <!-- Section Space -->
                <div class="section-space">
                    <!-- Section Container -->
                    <div class="container-default">
                        <div class=""></div>
                        <div class="mt-10 flex flex-col items-center justify-center text-center lg:mt-[60px] xl:mt-[90px]">
                            <img src="assets/img/th-1/404-img.svg" alt="404-img" width="532" height="550" class="mb-[30px]" />
                            <h2 class="mb-[15px]">Page not found</h2>
                            <p class="mb-10 max-w-[374px] text-ColorBlack/80">
                                The requested URL you are looking for doesn’t exist on this
                                server.
                            </p>
                            <a href="index.php" class="btn is-blue is-rounded btn-animation is-large group"><span>Back To Homepage</span></a>
                        </div>
                    </div>
                    <!-- Section Container -->
                </div>
                <!-- Section Space -->
            </section>
            <!--...::: 404 Section End :::... -->
        </main>

        <!--...::: Footer Section Start :::... -->
        <?php include "./partials/footer.php" ?>
        <!--...::: Footer Section End :::... -->
    </div>

    <!--Vendor js-->
    <?php include "./partials/script.php" ?>
</body>

</html>
