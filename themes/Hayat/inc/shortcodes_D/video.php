<?php
function shortcode_video_section_d()
{
    ob_start();
    ?>
    <section id="video" dir="ltr" class="bg-fixed bg-white py-24">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-start gap-12">


                <div class="w-full md:w-1/2 ">
                    <h3 class="text-4xl font-extrabold  mb-4">Die Stadt von Nawa'ir</h3>
                    <h3 class="text-4xl font-medium mb-4">
                        Die Noria von Hama gilt als eines der bedeutendsten historischen und kulturellen Wahrzeichen
                        Syriens. Sie sind traditionelle Wassermühlen, die die Stadt seit vielen Jahrhunderten prägen.
                    </h3>
                    <p class="text-gray-700 text-2xl font-medium">
                        Die Geschichte der ersten Noria geht auf die römische Ära zurück, aber ihre Blütezeit war während
                        der ayyubidischen und mamlukischen Zeit, als ihre Zahl auf über 30 Noria anstieg. Diese Norias
                        werden handgefertigt aus Walnuss- oder Aprikosenholz, das für seine Festigkeit bekannt ist. Einige
                        Norias erreichen eine Höhe von bis zu 20 Metern, was sie zu den größten traditionellen
                        Wassermaschinen der Welt macht.
                    </p>
                </div>


                <div class="w-full md:w-1/2">
                    <div class=" relative w-full h-0 overflow-hidden" style="padding-bottom: 56.25%;">
                        <video controls class="absolute top-0 left-0 w-full h-full">
                            <source src="<?php echo get_template_directory_uri() . '/videos/Hama.mp4' ?>" type="video/mp4">
                            Ihr Browser unterstützt die Videowiedergabe nicht.
                        </video>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('video_section_d', 'shortcode_video_section_d');


?>