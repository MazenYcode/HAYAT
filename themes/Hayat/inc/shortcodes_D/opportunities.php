<?php
function shortcode_opportunities_section_d()
{
    $opportunities = [];

    for ($i = 1; $i <= 3; $i++) {
        $sector_title = get_post_meta(get_the_ID(), "opportunity_{$i}_sector_title", true);
        $para1 = get_post_meta(get_the_ID(), "opportunity_{$i}_paragraph_1", true);
        $para2 = get_post_meta(get_the_ID(), "opportunity_{$i}_paragraph_2", true);

        if ($sector_title || $para1 || $para2) {
            $opportunities[] = [
                'title' => $sector_title,
                'paragraphs' => [$para1, $para2],
            ];
        }
    }

    ob_start();
    ?>
    <section id="opportunities" dir="ltr" class="bg-gray-100 py-32">
        <div class="container mx-auto px-4">
            <div class="flex justify-center">
                <div class="w-full md:w-8/12 sm:w-10/12 text-center bounceIn">
                    <div class="section-title mb-8">
                        <h3 class="text-4xl font-extrabold mb-2" data-aos="fade-up" data-aos-delay="100">Stellenangebote
                        </h3>
                        <p class="text-gray-600 text-2xl text-left font-medium" data-aos="fade-up" data-aos-delay="400">
                            Ein Bereich zur Präsentation von Stellenangeboten innerhalb der Provinz, der den Menschen hilft,
                            leichter eine Arbeit zu finden.
                        </p>
                    </div>
                </div>
            </div>

            <div class="fadeInUp w-full md:w-10/12 sm:w-10/12 mx-auto" data-aos="fade-up" data-aos-delay="800">
                <div id="accordion" class="space-y-2">
                    <?php foreach ($opportunities as $item): ?>
                        <div class="border border-gray-300 rounded bg-gray-200">
                            <h4 class="p-3 cursor-pointer text-2xl font-medium text-gray-700 relative flex justify-between items-center"
                                onclick="toggleAccordion(this)">
                                <?php echo esc_html($item['title']); ?>
                                <span class="text-4xl transition-transform duration-300 transform rotate-45">+</span>
                            </h4>
                            <div class="hidden p-6 border-t border-gray-300">
                                <?php foreach ($item['paragraphs'] as $para): ?>
                                    <?php if ($para): ?>
                                        <p class="mb-4 text-gray-700 text-2xl font-medium"><?php echo esc_html($para); ?></p>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('opportunities_section_d', 'shortcode_opportunities_section_d');


?>