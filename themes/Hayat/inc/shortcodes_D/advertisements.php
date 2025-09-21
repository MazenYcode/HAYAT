<?php
function shortcode_advertisements_section_d()
{
    ob_start();


    $ads = [
        [
            'title' => 'Anzeigen',
            'description' => 'Hier werben, hier werben...',
            'company' => 'Firmenname',
            'location' => 'Standort und Tätigkeit der Firma',
            'details' => 'Ist es möglich, ist es möglich...',
            'phone' => 'Tel: 010-010-010',
        ],

        [
            'title' => 'Anzeigen',
            'description' => 'Hier werben, hier werben...',
            'company' => 'Firmenname',
            'location' => 'Standort und Tätigkeit der Firma',
            'details' => 'Ist es möglich, ist es möglich...',
            'phone' => 'Tel: 010-010-010',
        ],
        [
            'title' => 'Anzeigen',
            'description' => 'Hier werben, hier werben...',
            'company' => 'Firmenname',
            'location' => 'Standort und Tätigkeit der Firma',
            'details' => 'Ist es möglich, ist es möglich...',
            'phone' => 'Tel: 010-010-010',
        ],
        [
            'title' => 'Anzeigen',
            'description' => 'Hier werben, hier werben...',
            'company' => 'Firmenname',
            'location' => 'Standort und Tätigkeit der Firma',
            'details' => 'Ist es möglich, ist es möglich...',
            'phone' => 'Tel: 010-010-010',
        ],
    ];
    ?>

    <section id="advertisements" dir="ltr" class="relative bg-gray-900 pt-28 pb-28 overflow-hidden">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="container relative z-10 mx-auto px-4">
            <div class="swiper advertisements-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($ads as $ad): ?>
                        <div class="swiper-slide w-full max-w-md">
                            <div class="backdrop-blur-md bg-white/10 border border-white/20 rounded-lg p-8 shadow-lg">
                                <h2 class="text-white text-4xl font-semibold"><?php echo esc_html($ad['title']); ?></h2>
                                <p class="text-white pt-3 pb-4"><?php echo esc_html($ad['description']); ?></p>
                                <h3 class="text-white text-lg font-semibold"><?php echo esc_html($ad['company']); ?></h3>
                                <h3 class="text-white text-lg font-semibold"><?php echo esc_html($ad['location']); ?></h3>
                                <h3 class="text-white text-lg font-semibold"><?php echo esc_html($ad['details']); ?></h3>
                                <h3 class="text-white text-lg font-semibold"><?php echo esc_html($ad['phone']); ?></h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="slider swiper-button-next red-500"></div>
                <div class="slider swiper-button-prev text-white"></div>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('advertisements_section_d', 'shortcode_advertisements_section_d');
?>