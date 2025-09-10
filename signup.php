<!doctype html>
<html lang="en">

<?php
    $css = '<link rel="stylesheet" href="assets/fonts/webfonts/plus-jakarta-sans/stylesheet.css" />';
    $script = 'false';
?>
<?php include "./partials/head.php" ?>
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } $errors = $_SESSION['auth_errors'] ?? []; $old = $_SESSION['auth_old'] ?? []; unset($_SESSION['auth_errors'], $_SESSION['auth_old']); ?>

<body>
    <div class="page-wrapper relative z-[1] bg-ColorOffWhite">
        <main class="main-wrapper relative overflow-hidden">
            <!--...::: Sign-in Section Start :::... -->
            <section class="section-signin">
                <!-- Section Space -->
                <div class="section-space">
                    <!-- Section Container -->
                    <div class="container-default">
                        <div class="mx-auto max-w-[636px]">
                            <div class="flex flex-col items-center justify-center text-center">
                                <!-- Logo -->
                                <a href="index.php" class="mb-[60px] lg:mb-20 xl:mb-[100px]">
                                    <img src="assets/img/logo-blue-dark.png" alt="logo-blue-dark" width="109" height="24" />
                                </a>
                                <!-- Logo -->

                                <!-- Section Wrapper -->
                                <div>
                                    <!-- Section Block -->
                                    <div>
                                        <!-- Section Title -->
                                        <h2 class="mb-[15px]">Create an account</h2>
                                        <!-- Section Title -->
                                        <p class="text-ColorBlack/80">
                                            Enter the information below to create your account
                                        </p>
                                    </div>
                                    <!-- Section Block -->
                                </div>
                                <!-- Section Wrapper -->
                            </div>

                            <!-- Sign-in Form Block -->
                            <div class="jos xm:p-10 mt-10 rounded-[10px] border-2 border-ColorBlack bg-white p-[30px] lg:mt-[60px]">
                                <form action="/auth/register_action.php" method="post">
                                    <!-- From Group List -->
                                    <div class="flex flex-col gap-6">
                                        <!-- Form Group Item-->
                                        <div>
                                            <label for="name" class="mb-[10px] block text-left font-semibold text-ColorBlack">Enter your full name</label>
                                            <input type="text" name="name" id="name" placeholder="Enter your email" value="<?php echo htmlspecialchars($old['name'] ?? '') ?>" class="w-full rounded-[50px] border border-ColorBlack/50 px-[30px] py-[15px] outline-none transition-all duration-300 placeholder:text-ColorBlack/50 focus:border-ColorBlue" required />
                                        </div>
                                        <!-- Form Group Item-->
                                        <!-- Form Group Item-->
                                        <div>
                                            <label for="email" class="mb-[10px] block text-left font-semibold text-ColorBlack">Email address*</label>
                                            <input type="email" name="email" id="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($old['email'] ?? '') ?>" class="w-full rounded-[50px] border border-ColorBlack/50 px-[30px] py-[15px] outline-none transition-all duration-300 placeholder:text-ColorBlack/50 focus:border-ColorBlue" required />
                                        </div>
                                        <!-- Form Group Item-->
                                        <!-- Form Group Item-->
                                        <div>
                                            <label for="password" class="mb-[10px] block text-left font-semibold text-ColorBlack">Password*</label>
                                            <input type="password" name="password" id="password" placeholder="**********" class="w-full rounded-[50px] border border-ColorBlack/50 px-[30px] py-[15px] outline-none transition-all duration-300 placeholder:text-ColorBlack/50 focus:border-ColorBlue" required />
                                        </div>
                                        <!-- Form Group Item-->

                                        <!-- Form Group Item-->
                                        <div class="flex flex-wrap items-center justify-between text-base text-ColorBlack/80">
                                            <label for="check" class="flex items-center gap-2">
                                                <input type="checkbox" name="check" id="check" class="h-5 w-5 rounded-[10px] border border-ColorBlack accent-ColorBlue" />
                                                <span>I agree to the Terms and Conditions of
                                                    Privacy</span>
                                            </label>
                                        </div>
                                        <!-- Form Group Item-->
                                    </div>
                                    <!-- From Group List -->
                                    <?php if (!empty($errors)) { echo '<div class=\"mt-4 text-left text-red-600\">' . implode('<br>', array_map('htmlspecialchars', $errors)) . '</div>'; } ?>
                                    <button type="submit" class="btn is-blue is-rounded is-large mt-8 w-full">
                                        Create Account
                                    </button>
                                </form>

                                <p class="mt-[15px] text-center text-base text-ColorBlack/80">
                                    Already have an account?
                                    <a href="login.php" class="font-semibold text-ColorBlue/80 hover:text-ColorBlue">Sign in now</a>
                                </p>
                            </div>
                            <!-- Sign-in Form Block -->
                        </div>
                    </div>
                    <!-- Section Container -->
                </div>
                <!-- Section Space -->
            </section>
            <!--...::: Sign-in Section End :::... -->
        </main>
    </div>

    <?php include "./partials/script.php" ?>

</body>

</html>
