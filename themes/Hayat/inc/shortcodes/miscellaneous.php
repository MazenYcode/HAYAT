<?php
function shortcode_miscellaneous_section()
{
    ob_start();
    ?>
    <section id="miscellaneous" class="bg-gray-900 text-white text-center py-24">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-12">
                <?php
                $cards = [
                    [
                        'icon' => 'fas fa-users',
                        'delay' => 100,
                        'title' => 'المجتمع السوري',
                        'text' => 'الوطن السوري هو قلب ينبض بالحب والصمود، أرض غنية بالتاريخ والثقافة التي تمتد لآلاف السنين. يجسد السوريون أسمى معاني الوحدة والكرامة، حيث يتوزع على أرضه الغنية بالمدن العريقة والقرى الجميلة، التي تحمل في تفاصيلها قصصًا من العراقة والتنوع',
                    ],
                    [
                        'icon' => 'fas fa-clock',
                        'delay' => 400,
                        'title' => 'عطل و أعياد',
                        'text' => 'العطل والأعياد في مدينة حماة تحمل طابعًا خاصًا، حيث يحتفل الناس بمناسباتهم الدينية والوطنية بكل فرح وحب. تجمع العائلات في هذه الأوقات للتواصل والاحتفال، وتزدان الشوارع بالزينة والمظاهر التقليدية',
                    ],
                    [
                        'icon' => 'fas fa-microphone',
                        'delay' => 800,
                        'title' => 'بودكاست حياة',
                        'text' => 'يقدم هذا البودكاست لمحة عن الحياة الحقيقية لأهالي المدينة، وكيفية تعاملهم مع التغيرات الاجتماعية والاقتصادية، بالإضافة إلى استعراض قصص ملهمة عن صمودهم وتطلعاتهم نحو المستقبل',
                    ],
                ];

                foreach ($cards as $card): ?>
                    <div class="w-full md:w-1/3" data-aos="fade-up" data-aos-delay="<?php echo $card['delay']; ?>">
                        <i class="<?php echo $card['icon']; ?> text-red-500 text-5xl mb-4"></i>
                        <h3 class="text-4xl font-extrabold mb-2"><?php echo $card['title']; ?></h3>
                        <p class="text-gray-300 text-2xl text-right"><?php echo $card['text']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('miscellaneous_section', 'shortcode_miscellaneous_section');


?>