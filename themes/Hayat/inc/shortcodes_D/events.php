<?php
function shortcode_events_section_d()
{
    ob_start();
    ?>
    <section id="events" dir="ltr" class="parallax-section  mt-24">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap">


                <div class="w-full" data-aos="fade-down">
                    <div class="section-title text-center mb-6">
                        <h3 class="text-4xl font-extrabold" data-aos="fade-up" data-aos-delay="100">Veranstaltungen</h3>
                        <p class="mt-2 text-2xl text-left text-gray-700 font-medium" data-aos="fade-up"
                            data-aos-delay="400">Dazu
                            gehören kulturelle Veranstaltungen, Sportereignisse, Musikkonzerte, Konferenzen, Workshops und
                            andere Aktivitäten, die Menschen anziehen.

                        </p>
                    </div>
                </div>
                <div class="w-1/2 sm:w-1/2 md:w-1/4 p-2" data-aos="fade-up" data-aos-delay="800">
                    <img src="<?php echo get_template_directory_uri() . '/images/event-img1.jpg' ?>" alt="events"
                        class="w-full mt-4 object-contain" loading="lazy" />
                </div>
                <div class="w-1/2 sm:w-1/2 md:w-1/4 p-2" data-aos="fade-up" data-aos-delay="900">
                    <img src="<?php echo get_template_directory_uri() . '/images/event-img2.jpg' ?>" alt="events"
                        class="w-full mt-4 object-contain" loading="lazy" />
                </div>
                <div class="w-1/2 sm:w-1/2 md:w-1/4 p-2" data-aos="fade-up" data-aos-delay="1000">
                    <img src="<?php echo get_template_directory_uri() . '/images/event-img3.jpg' ?>" alt="events"
                        class="w-full mt-4 object-contain" loading="lazy" />
                </div>
                <div class="w-1/2 sm:w-1/2 md:w-1/4 p-2" data-aos="fade-up" data-aos-delay="1100">
                    <img src="<?php echo get_template_directory_uri() . '/images/event-img4.jpg' ?>" alt="events"
                        class="w-full mt-4 object-contain" loading="lazy" />
                </div>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('events_section_d', 'shortcode_events_section_d');


?>