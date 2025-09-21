<?php
function shortcode_complaints_section()
{
    ob_start();
    ?>
    <section id="complaints" class="bg-white py-16">
        <div class="container mx-auto px-4">

            <div class="mb-12 text-center">
                <h2 class="text-4xl font-extrabold mb-4" data-aos="fade-up" data-aos-delay="100">شكاوى</h2>
                <p class="text-gray-600 text-2xl text-right font-medium  mx-auto" data-aos="fade-up" data-aos-delay="400">
                    قسم الشكاوى على الموقع يتيح للمواطنين تقديم ملاحظاتهم ومشاكلهم المتعلقة بالحياة العامة في المدينة،
                    من خلال عدة فروع تشمل الخدمات العامة، المرور، الصحة، التعليم، البنية التحتية، الأمن، والبيئة. يهدف
                    القسم إلى تحسين جودة الحياة وتسهيل التواصل بين المواطنين والجهات المختصة لمعالجة القضايا بشكل سريع
                    وفعّال
                </p>
            </div>


            <div class="max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="800">

                <ul class="flex space-x-6 space-x-reverse border-b mb-6 justify-center" role="tablist" id="complaintsTabs">
                    <li role="presentation">
                        <button id="tab-fday"
                            class="tab-btn text-gray-800 text-2xl font-bold hover:text-red-500 border-b-2 border-red-500 pb-2 focus:outline-none"
                            data-tab-target="#fday" role="tab" aria-controls="fday" aria-selected="true"
                            tabindex="0">خدمات</button>
                    </li>
                    <li role="presentation">
                        <button id="tab-sday"
                            class="tab-btn text-gray-600 text-2xl font-bold hover:text-red-500 font-semibold border-b-2 border-transparent pb-2 focus:outline-none"
                            data-tab-target="#sday" role="tab" aria-controls="sday" aria-selected="false" tabindex="-1">
                            المرور</button>
                    </li>
                    <li role="presentation">

                        <button id="tab-tday"
                            class="tab-btn text-gray-600 text-2xl font-bold hover:text-red-500 font-semibold border-b-2 border-transparent pb-2 focus:outline-none"
                            data-tab-target="#tday" role="tab" aria-controls="tday" aria-selected="false"
                            tabindex="-1">الصحة</button>
                    </li>
                </ul>


                <div id="complaintsTabsContent" class="relative transition-all duration-300 min-h-[400px]">
                    <!-- First Day -->
                    <div id="fday"
                        class="tab-content  inset-0 opacity-100 pointer-events-auto transition-opacity duration-300"
                        role="tabpanel" aria-labelledby="tab-fday">
                        <div class="flex space-x-6 space-x-reverse items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/power-outage.webp' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock"></i> من الساعة 08.00 حتى 10.00</span>
                                    <span><i class="fa fa-map-marker"></i> الغرفة رقم 5</span>
                                </h3>
                                <h3 class="text-2xl font-bold mt-4">انقطاع الكهرباء</h3>
                                <p class="mt-2 text-gray-700 text-lg font-medium max-w-xl">power-outage@example.com |
                                    0505050404</p>
                            </div>
                        </div>
                        <div class="flex space-x-6 space-x-reverse items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/water-supply.webp' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock"></i> من الساعة 08.00 حتى 10.00</span>
                                    <span><i class="fa fa-map-marker"></i> الغرفة رقم 5</span>
                                </h3>
                                <h3 class="text-2xl font-bold mt-4">نقص المياه و مشاكل الإمداد المائي</h3>
                                <p class="mt-2 text-gray-700 text-lg font-medium max-w-xl">power-outage@example.com |
                                    0505050404</p>
                            </div>
                        </div>
                    </div>

                    <!-- Second Day -->
                    <div id="sday"
                        class="tab-content absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-300"
                        role="tabpanel" aria-labelledby="tab-sday">
                        <div class="flex space-x-6 space-x-reverse items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/moror.webp' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock-o"></i> من الساعة 08.00 حتى 10.00</span>
                                    <span><i class="fa fa-map-marker"></i> الغرفة رقم 6 </span>
                                </h3>
                                <h3 class="text-lg font-semibold mt-4">حركة المرور و ازدحام الطرق</h3>
                                <p class="mt-2 text-gray-700 max-w-xl">example@example.com | 0505050404</p>
                            </div>
                        </div>

                    </div>

                    <!-- Third Day -->
                    <div id="tday"
                        class="tab-content absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-300"
                        role="tabpanel" aria-labelledby="tab-tday">
                        <div class="flex space-x-6 space-x-reverse items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/mustshfa.webp' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock-o"></i> من الساعة 08.00 حتى 10.00</span>
                                    <span><i class="fa fa-map-marker"></i>الغرفة رقم 8</span>
                                </h3>
                                <h3 class="text-lg font-semibold mt-4">مشكلة في المستشفيات و المراكز الصحية</h3>
                                <p class="mt-2 text-gray-700 max-w-xl">example@example.com | 0505050404</p>
                            </div>
                        </div>

                        <div class="flex space-x-6 space-x-reverse items-start mb-12">
                            <div
                                class="w-24 h-24 overflow-hidden rounded-xl border border-gray-300 shadow-sm flex-shrink-0">
                                <img src="<?php echo get_template_directory_uri() . '/images/taaleem.webp' ?>"
                                    alt="complaints" class="w-full h-full object-cover" loading="lazy" />
                            </div>
                            <div>
                                <h3 class="text-gray-500 text-xs mb-1">
                                    <span class="pr-3"><i class="fa fa-clock-o"></i> من الساعة 08.00 حتى 10.00</span>
                                    <span><i class="fa fa-map-marker"></i>الغرفة رقم 8</span>
                                </h3>
                                <h3 class="text-lg font-semibold mt-4">مشاكل في المدارس و تراجع مستوى التعليم</h3>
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
add_shortcode('complaints_section', 'shortcode_complaints_section');


?>