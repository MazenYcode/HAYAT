<?php
function shortcode_video_section()
{
    ob_start();
    ?>
    <section id="video" class="bg-fixed bg-white py-24">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-start gap-12">


                <div class="w-full md:w-1/2 ">
                    <h3 class="text-4xl font-extrabold  mb-4">مدينة النواعير</h3>
                    <h3 class="text-4xl font-medium mb-4">
                        تُعدّ نواعير مدينة حماة من أبرز المعالم التاريخية والحضارية في سوريا، وهي رموز مائية تراثية تميزت
                        بها المدينة منذ قرون طويلة.
                    </h3>
                    <p class="text-gray-700 text-2xl font-medium">
                        يعود تاريخ إنشاء أولى النواعير إلى العصر الروماني، لكن ازدهار استخدامها كان خلال العهدين الأيوبي
                        والمملوكي، حين بلغ عددها أكثر من 30 ناعورة. وتُصنع هذه النواعير يدويًا من خشب الجوز أو المشمش
                        المعروف بصلابته، وتبلغ بعض النواعير ارتفاعًا يصل إلى 20 مترًا، ما يجعلها من أكبر الآلات المائية
                        التقليدية في العالم.
                    </p>
                </div>


                <div class="w-full md:w-1/2">
                    <div class=" relative w-full h-0 overflow-hidden" style="padding-bottom: 56.25%;">
                        <video controls class="absolute top-0 left-0 w-full h-full">
                            <source src="<?php echo get_template_directory_uri() . '/videos/Hama.mp4' ?>" type="video/mp4">
                            متصفحك لا يدعم تشغيل الفيديو.
                        </video>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('video_section', 'shortcode_video_section');


?>