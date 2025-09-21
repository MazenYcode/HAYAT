<?php
function shortcode_miscellaneous_section_d()
{
    ob_start();
    ?>
    <section id="miscellaneous" dir="ltr" class="bg-gray-900 text-white text-center py-24">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-12">
                <div class="w-full md:w-1/3" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fas fa-users text-red-500 text-5xl mb-4"></i>
                    <h3 class="text-4xl font-extrabold mb-2">Die syrische Gesellschaft</h3>
                    <p class="text-gray-300 text-2xl text-left ">
                        Die syrische Heimat ist ein Herz, das mit Liebe und Standhaftigkeit schlägt – ein Land, reich an
                        Geschichte und Kultur, die sich über Jahrtausende erstreckt. Die Syrer verkörpern die höchsten Werte
                        von Einheit und Würde. Auf ihrem Boden verteilen sich ehrwürdige Städte und wunderschöne Dörfer, die
                        in ihren Details Geschichten von Tradition und Vielfalt erzählen.
                    </p>
                </div>
                <div class="w-full md:w-1/3" data-aos="fade-up" data-aos-delay="400">
                    <i class="fas fa-clock text-red-500 text-5xl mb-4"></i>
                    <h3 class="text-4xl font-extrabold mb-2"> Feiertage und Feste</h3>
                    <p class="text-gray-300 text-2xl text-left">
                        Feiertage und Feste in der Stadt Hama haben einen ganz besonderen Charakter. Die Menschen feiern
                        ihre religiösen und nationalen Anlässe mit Freude und Liebe. In dieser Zeit kommen Familien
                        zusammen, um Gemeinschaft zu erleben und zu feiern – die Straßen schmücken sich mit Dekorationen und
                        traditionellen Elementen.
                    </p>
                </div>
                <div class="w-full md:w-1/3" data-aos="fade-up" data-aos-delay="800">
                    <i class="fas fa-microphone text-red-500 text-5xl mb-4"></i>
                    <h3 class="text-4xl font-extrabold mb-2">Podcast Hayat</h3>
                    <p class="text-gray-300 text-2xl text-left">
                        Dieser Podcast bietet einen Einblick in das echte Leben der Stadtbewohner und zeigt, wie sie mit
                        sozialen und wirtschaftlichen Veränderungen umgehen. Zudem werden inspirierende Geschichten über
                        ihren Durchhaltewillen und ihre Hoffnungen für die Zukunft vorgestellt.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('miscellaneous_section_d', 'shortcode_miscellaneous_section_d');


?>