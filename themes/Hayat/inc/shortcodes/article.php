<?php
function shortcode_article_section()
{
    ob_start();
    ?>
    <section id="article" class="bg-fixed bg-white py-28">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-12">

                <!-- النص -->
                <div class="w-full md:w-1/2 animate-fadeInUp delay-[600ms]">
                    <h2 class="text-4xl font-extrabold mb-4">
                        مدينة حماة قلب التاريخ السوري ونبع الحضارات
                    </h2>
                    <p class="text-gray-700 text-2xl font-medium mb-4">

                        تعتبر مدينة حماة واحدة من أقدم المدن السورية والعالمية، حيث تمتد جذورها عبر آلاف السنين.
                        تقع حماة في قلب سوريا على ضفاف نهر العاصي، وتعتبر من أهم المراكز الحضارية والثقافية في تاريخ
                        المنطقة

                    <p class="text-gray-700 text-2xl font-medium">

                        هذه المدينة، التي لها تاريخ طويل ومعقد، تشتهر بآثارها العريقة وطبيعتها الخلابة
                        تأسست حماة في العصور القديمة، وقد كانت موطنًا للعديد من الحضارات مثل العموريين، والآراميين،
                        واليونانيين، والرومان.
                        كانت المدينة مركزًا تجاريًا مهمًا بسبب موقعها الاستراتيجي، الذي ربط بين الشمال والجنوب والشرق
                        والغرب. وتوجد العديد من المعالم التاريخية التي تروي قصة المدينة منذ العصور القديمة،
                        مثل قلعة حماة الشهيرة التي تعود للعصور الإسلامية، والتي تتميز بموقعها المرتفع والمشرف على
                        المدينة.
                    </p>
                </div>

                <!-- الصورة -->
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
add_shortcode('article_section', 'shortcode_article_section');


?>