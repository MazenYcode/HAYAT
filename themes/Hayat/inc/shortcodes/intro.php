<?php
function shortcode_intro_section()
{
    ob_start();

    $target_post = get_page_by_path('hayat_d');
    $target_url = $target_post ? get_permalink($target_post->ID) : '#';

    ?>

    <section id="intro" data-lang="ar"
        class="intro-section relative w-screen h-screen bg-center bg-cover bg-fixed text-white flex items-center justify-center text-center"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/intro4-bg.webp');">

        <div class="container mx-auto px-4">
            <div class="flex justify-center mb-8" data-aos="fade-up" data-aos-delay="400">
                <a href="#" id="large-logo">
                    <img id="logo-img" src="<?php echo get_template_directory_uri() . '/images/hayat.logo.8png.png'; ?>"
                        alt="شعار الموقع الكبير"
                        class="w-24 sm:w-28 md:w-32 lg:w-40 xl:w-48 block transition-all duration-700 ease-in-out mx-auto">
                </a>
            </div>
            <div class="w-full">
                <div id="dateDisplay" class="text-2xl font-medium mb-4" data-aos="fade-up" data-aos-delay="800">

                </div>
                <h1 class="text-5xl font-bold mb-8">أهلا بكم في محافظة حماة السورية</h1>

                <div class="flex items-center justify-center space-x-2 space-x-reverse ">
                    <a href="<?php echo esc_url($target_url); ?>"
                        class="px-8 py-3 border-2 border-white text-white text-xl font-semibold hover:bg-white hover:text-gray-800 transition">
                        Deutsch
                    </a>
                    <a href="#register" id="register-btn"
                        class="px-8 py-3 bg-red-800 text-white text-xl font-semibold  hover:bg-red-500 transition">
                        عربي
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('intro_section', 'shortcode_intro_section');
