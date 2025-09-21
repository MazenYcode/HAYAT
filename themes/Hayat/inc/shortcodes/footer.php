<?php
function shortcode_footer_section()
{
    ob_start();
    ?>
    <footer class="bg-gray-900 text-gray-300 py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center">
                <a href="#" class=" inset-0 m-auto w-max h-max z-50 " data-aos="fade-up" data-aos-delay="100"> <img
                        id="logo-img" src="<?php echo get_template_directory_uri() . '/images/hayat.logo.8png.png' ?>"
                        alt="شعار الموقع الكبير" class="w-20 block transition-all duration-700 ease-in-out">
                </a>
                <p class="text-center mb-4 text-sm" data-aos="fade-up" data-aos-delay="400">
                    &copy; 2025 Hayat | Design by
                    <a href=" https://mazenaldebeat.com/" target="_blank" rel="nofollow"
                        class="text-blue-400 hover:text-blue-600 underline transition">
                        Mazen Aldebeat
                    </a>
                </p>
                <ul class=" flex space-x-6 space-x-reverse" data-aos="fade-up" data-aos-delay="800">
                    <li>
                        <a href="#" aria-label="Facebook" class="text-gray-300 hover:text-blue-600 transition text-xl">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="Twitter" class="text-gray-300 hover:text-blue-400 transition text-xl">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="Dribbble" class="text-gray-300 hover:text-pink-500 transition text-xl">
                            <i class="fab fa-dribbble"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="Behance" class="text-gray-300 hover:text-blue-700 transition text-xl">
                            <i class="fab fa-behance"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" aria-label="Google Plus" class="text-gray-300 hover:text-red-600 transition text-xl">
                            <i class="fab fa-google-plus-g"></i>
                        </a>
                    </li>
                </ul>

            </div>
        </div>
    </footer>
    <?php
    return ob_get_clean();
}
add_shortcode('footer_section', 'shortcode_footer_section');


?>