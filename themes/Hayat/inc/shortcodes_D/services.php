<?php
function shortcode_services_section_d()
{
    $slides = [];

    for ($i = 1; $i <= 6; $i++) {
        $title = get_post_meta(get_the_ID(), "hama_service_{$i}_title", true);
        $desc = get_post_meta(get_the_ID(), "hama_service_{$i}_description", true);
        $img = get_post_meta(get_the_ID(), "hama_service_{$i}_image", true);

        if ($title || $desc || $img) {
            $slides[] = [
                'title' => $title,
                'desc' => $desc,
                'img' => $img,
            ];
        }
    }

    ob_start();
    ?>
    <section id="services" dir="ltr" class="bg-gray-100 py-24">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h3 class="text-4xl font-extrabold mb-2" data-aos="fade-up" data-aos-delay="100">Dienstleistungen in Hama
                </h3>
                <p class="text-gray-600 text-2xl font-medium text-left" data-aos="fade-up" data-aos-delay="400">Diese
                    Dienstleistungen
                    sind ein Teil des täglichen Lebens in der Provinz Hama und können den Nutzern über die Website auf eine
                    Weise präsentiert werden, die ihnen den Zugang erleichtert und ihnen hilft, die Details besser zu
                    verstehen.
                </p>
            </div>
            <div class="swiper services-swiper" data-aos="fade-up" data-aos-delay="800">
                <div class="swiper-wrapper">
                    <?php foreach ($slides as $slide): ?>
                        <div class="swiper-slide">
                            <div class="bg-white p-6 shadow-md rounded-md text-center">
                                <?php if ($slide['img']): ?>
                                    <img src="<?php echo esc_url($slide['img']); ?>" alt="" class="w-full h-auto" loading="lazy" />
                                <?php endif; ?>
                                <?php if ($slide['title']): ?>
                                    <h3 class="text-2xl font-bold mt-4"><?php echo esc_html($slide['title']); ?></h3>
                                <?php endif; ?>
                                <?php if ($slide['desc']): ?>
                                    <p class="text-gray-500 text-sm"><?php echo esc_html($slide['desc']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination mt-6"></div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('services_section_d', 'shortcode_services_section_d');




?>