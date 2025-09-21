<?php
function shortcode_article_section_d()
{
    ob_start();
    ?>
    <section id="article" dir="ltr" class="bg-fixed bg-white py-28">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-12">


                <div class="w-full md:w-1/2 animate-fadeInUp delay-[600ms]">
                    <h2 class="text-4xl font-extrabold mb-4">
                        Die Stadt Hama ist das Herz der syrischen Geschichte und die Quelle der Zivilisationen.
                    </h2>
                    <p class="text-gray-700 text-2xl font-medium mb-4">
                        Hama gilt als eine der ältesten Städte Syriens und der Welt, mit Wurzeln, die Tausende von Jahren
                        zurückreichen.
                        Die Stadt liegt im Herzen Syriens am Ufer des Orontes und gilt als eines der wichtigsten kulturellen
                        und zivilisatorischen Zentren in der Geschichte der Region.
                    <p class="text-gray-700 text-2xl font-medium">
                        Diese Stadt, mit ihrer langen und komplexen Geschichte, ist bekannt für ihre antiken Ruinen und ihre
                        atemberaubende Natur.
                        Hama wurde in der Antike gegründet und war die Heimat vieler Zivilisationen, darunter die Amoriter,
                        Aramäer, Griechen und Römer.
                        Dank ihrer strategischen Lage, die Nord und Süd sowie Ost und West miteinander verband, war die
                        Stadt ein bedeutendes Handelszentrum.
                        Zahlreiche historische Stätten erzählen die Geschichte der Stadt seit der Antike – darunter die
                        berühmte Zitadelle von Hama aus der islamischen Epoche, die sich durch ihre erhöhte Lage mit Blick
                        auf die Stadt auszeichnet.
                    </p>
                </div>


                <div class="w-full md:w-1/2 animate-fadeInUp delay-[900ms]">
                    <img src="<?php echo get_template_directory_uri() . '/images/hama_Ar.jpg' ?>" alt="Article"
                        class="w-full relative pb-8" loading="lazy" />
                </div>

            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('article_section_d', 'shortcode_article_section_d');


?>