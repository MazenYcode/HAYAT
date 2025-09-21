<?php
function shortcode_complaints_section_d()
{
    ob_start();
    ?>
    <section id="complaints" class="bg-white py-16" dir="ltr">
        <div class="container mx-auto px-4">

            <div class="mb-12 text-center">
                <h2 class="text-4xl font-extrabold mb-4" data-aos="fade-up" data-aos-delay="100">Beschwerdestelle </h2>
                <p class="text-gray-600 text-2xl text-left font-medium  mx-auto" data-aos="fade-up" data-aos-delay="400">
                    Die Beschwerdestelle auf der Website ermöglicht es den Bürgerinnen und Bürgern, ihre Anmerkungen und
                    Probleme im Zusammenhang mit dem öffentlichen Leben in der Stadt zu melden.
                    Dabei umfasst sie verschiedene Bereiche wie öffentliche Dienstleistungen, Verkehr, Gesundheit, Bildung,
                    Infrastruktur, Sicherheit und Umwelt.
                    Ziel der Beschwerdestelle ist es, die Lebensqualität zu verbessern und die Kommunikation zwischen den
                    Bürgern und den zuständigen Stellen zu erleichtern, um Probleme schnell und effektiv zu lösen.


                </p>
            </div>
            <div class="max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="800">
                <ul class="flex space-x-6 border-b mb-6 justify-center" role="tablist" id="complaintsTabs">
                    <li role="presentation">
                        <button id="tab-fday"
                            class="tab-btn text-gray-800 text-2xl font-bold hover:text-red-500 border-b-2 border-red-500 pb-2 focus:outline-none"
                            data-tab-target="#fday" role="tab" aria-controls="fday" aria-selected="true"
                            tabindex="0">Öffentliche Dienstleistungen</button>
                    </li>
                    <li role="presentation">
                        <button id="tab-sday"
                            class="tab-btn text-gray-600 text-2xl font-bold hover:text-red-500 font-semibold border-b-2 border-transparent pb-2 focus:outline-none"
                            data-tab-target="#sday" role="tab" aria-controls="sday" aria-selected="false" tabindex="-1">
                            Verkehr </button>
                    </li>
                    <li role="presentation">
                        <button id="tab-tday"
                            class="tab-btn text-gray-600 text-2xl font-bold hover:text-red-500 font-semibold border-b-2 border-transparent pb-2 focus:outline-none"
                            data-tab-target="#tday" role="tab" aria-controls="tday" aria-selected="false"
                            tabindex="-1">Bildung und Gesundheit</button>
                    </li>
                </ul>
                <div id="complaintsTabsContent" class="relative transition-all duration-300 min-h-[400px]">
                    <!-- First Day -->
                    <div id="fday"
                        class="tab-content  inset-0 opacity-100 pointer-events-auto transition-opacity duration-300"
                        role="tabpanel" aria-labelledby="tab-fday">
                        <div class="flex space-x-6 items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/power-outage.jpg' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock"></i> Von 08:00 bis 10:00 Uhr</span>
                                    <span><i class="fa fa-map-marker"></i> Zimmer 5</span>
                                </h3>
                                <h3 class="text-2xl font-bold mt-4">Stromausfall</h3>
                                <p class="mt-2 text-gray-700 text-lg font-medium max-w-xl">power-outage@example.com |
                                    0505050404</p>
                            </div>
                        </div>
                        <div class="flex space-x-6 items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/water-supply.jpg' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock"></i> Von 08:00 bis 10:00 Uhr</span>
                                    <span><i class="fa fa-map-marker"></i> Zimmer 55</span>
                                </h3>
                                <h3 class="text-2xl font-bold mt-4">Wassermangel und Probleme mit der Wasserversorgung</h3>
                                <p class="mt-2 text-gray-700 text-lg font-medium max-w-xl">power-outage@example.com |
                                    0505050404</p>
                            </div>
                        </div>
                    </div>
                    <!-- Second Day -->
                    <div id="sday"
                        class="tab-content absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-300"
                        role="tabpanel" aria-labelledby="tab-sday">
                        <div class="flex space-x-6 items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/moror.jpg' ?>" alt="complaints"
                                    class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock-o"></i> Von 08:00 bis 10:00 Uhr</span>
                                    <span><i class="fa fa-map-marker"></i> Zimmer 56 </span>
                                </h3>
                                <h3 class="text-lg font-semibold mt-4">Verkehr und Straßenverkehrsstaus</h3>
                                <p class="mt-2 text-gray-700 max-w-xl">example@example.com | 0505050404</p>
                            </div>
                        </div>
                    </div>
                    <!-- Third Day -->
                    <div id="tday"
                        class="tab-content absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-300"
                        role="tabpanel" aria-labelledby="tab-tday">
                        <div class="flex space-x-6 items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/mustshfa.jpg' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock-o"></i> Von 08:00 bis 10:00 Uhr</span>
                                    <span><i class="fa fa-map-marker"></i>Zimmer 58</span>
                                </h3>
                                <h3 class="text-lg font-semibold mt-4">Problem in Krankenhäusern und Gesundheitszentren</h3>
                                <p class="mt-2 text-gray-700 max-w-xl">example@example.com | 0505050404</p>
                            </div>
                        </div>

                        <div class="flex space-x-6 items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/taaleem.jpg' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock-o"></i> Von 08:00 bis 10:00 Uhr</span>
                                    <span><i class="fa fa-map-marker"></i>Zimmer 58</span>
                                </h3>
                                <h3 class="text-lg font-semibold mt-4">Probleme in Schulen und Rückgang des Bildungsniveaus
                                </h3>
                                <p class="mt-2 text-gray-700 max-w-xl">example@example.com | 0505050404</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('complaints_section_d', 'shortcode_complaints_section_d');


?>