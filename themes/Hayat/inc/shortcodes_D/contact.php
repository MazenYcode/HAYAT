<?php
function shortcode_contact_section_d()
{
    ob_start();
    ?>
    <section id="contact" dir="ltr" class="bg-fixed bg-center bg-cover bg-gray-900 bg-blend-overlay py-24 mt-24">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-between">


                <div class="md:w-5/12 sm:w-6/12 text-white pt-12 pr-8">
                    <div class="contact_des">
                        <h3 class="text-4xl font-extrabold mb-4" data-aos="fade-up" data-aos-delay="100">Teile uns deine
                            Meinung mit</h3>
                        <p class="mb-4 text-2xl font-medium" data-aos="fade-up" data-aos-delay="400">
                            Wir bei "Hayat" legen stets großen Wert darauf, unseren Besuchern die bestmögliche Erfahrung zu
                            bieten. Deshalb freuen wir uns sehr über Ihre wertvollen Meinungen und Anregungen.




                        </p>
                        <p class="mb-4 text-1xl font-medium" data-aos="fade-up" data-aos-delay="800">
                            In diesem Bereich können Sie uns Ihre Eindrücke zu unseren Dienstleistungen mitteilen oder
                            Vorschläge machen, die uns bei der Verbesserung helfen

                        </p>
                        <p class="mb-6 text-1xl font-medium" data-aos="fade-up" data-aos-delay="1200">
                            Wir laden Sie ein, Ihre Fotos zu teilen, die das tägliche Leben in unserer Stadt widerspiegeln –
                            sei es Alltagsszenen oder Momente, die die kulturelle Schönheit und soziale Vielfalt zeigen.
                            Jedes Bild erzählt eine Geschichte aus dem Herzen der Stadt und fängt die Details des Lebens
                            ein, das wir alle gemeinsam erleben.


                        </p>
                        <label for="image_url_contact" id="upload-label-de"
                            class="upload-label bg-red-500 hover:bg-white text-white hover:text-gray-900 text-xl font-semibold rounded-full px-8 py-3 cursor-pointer transition-colors duration-300 ease-in-out inline-block"
                            data-aos="fade-up" data-aos-delay="1600">
                            Bild hochladen
                        </label>



                    </div>
                </div>

                <div class="w-full md:w-5/12 bg-white/90 backdrop-blur-md p-10 rounded-xl shadow-xl">
                    <div class="contact_detail">
                        <div class="section-title mb-8 text-center">
                            <h3 class="text-4xl font-extrabold mb-4 text-white " data-aos="fade-up" data-aos-delay="100">
                                Kontaktieren Sie uns</h3>
                            <p class="text-gray-500 mt-2 text-2xl font-medium" data-aos="fade-up" data-aos-delay="400">Bitte
                                füllen Sie alle Pflichtfelder aus.
                            </p>
                        </div>
                        <form method="post" enctype="multipart/form-data" class="space-y-5" data-aos="fade-up"
                            data-aos-delay="800">
                            <?php wp_nonce_field('contact_form_d', 'contact_nonce_d'); ?>
                            <div>
                                <label for="name" class="block text-lg font-medium text-gray-600 mb-1">Name</label>
                                <input type="text" name="name_contact" id="name" placeholder="Name"
                                    class="w-full text-lg px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition" />
                            </div>
                            <div>
                                <label for="email" class="block text-lg text-gray-600 mb-1">E-Mail

                                </label>
                                <input type="email" name="email_contact" id="email" placeholder="you@example.com"
                                    class="w-full text-lg px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition" />
                            </div>
                            <div>
                                <label for="message" class="block text-lg text-gray-600 mb-1">Vorgeschlagene Meinung</label>
                                <textarea name="message" id="message" rows="5" placeholder="Wäre es möglich..."
                                    class="w-full text-lg px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition resize-none"></textarea>
                            </div>
                            <div class="form_group_img">

                                <input name="image_url_contact" type="file" class="form-control" id="image_url_contact"
                                    accept="image/*">

                            </div>
                            <div>
                                <button type="submit " name="submit" value="de"
                                    class="w-full text-lg bg-red-500 hover:bg-white text-white hover:text-gray-900 text-xl  font-semibold rounded-full px-8 py-3 cursor-pointer transition-colors duration-300 ease-in-out">
                                    Senden
                                </button>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('contact_form_d', 'shortcode_contact_section_d');




function handle_custom_contact_section()
{

    if (isset($_POST['submit']) && isset($_POST['contact_nonce']) && wp_verify_nonce($_POST['contact_nonce'], 'contact_form')) {


        if (isset($_POST['name_contact'], $_POST['email_contact'], $_POST['message']) && !empty($_POST['name_contact']) && !empty($_POST['email_contact']) && !empty($_POST['message'])) {
            global $wpdb;

            $name_contact = sanitize_text_field($_POST['name_contact']);
            $email_contact = sanitize_email($_POST['email_contact']);
            $message = sanitize_text_field($_POST['message']);


            if (!is_email($email_contact)) {
                $error_message = 'البريد الإلكتروني المدخل غير صالح.';
            }


            if (!empty($_FILES['image_url_contact']['name'])) {
                $upload_dir = wp_upload_dir();


                $custom_upload_dir = $upload_dir['basedir'] . '/صور المشاركين';

                if (!file_exists($custom_upload_dir)) {
                    wp_mkdir_p($custom_upload_dir);
                }

                $_FILES['image_url_contact']['name'] = sanitize_file_name($_FILES['image_url_contact']['name']);
                $uploaded_file = $_FILES['image_url_contact'];


                $upload_file_path = $custom_upload_dir . '/' . basename($uploaded_file['name']);



                $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
                if (in_array($uploaded_file['type'], $allowed_types)) {



                    require_once(ABSPATH . 'wp-admin/includes/image.php');
                    require_once(ABSPATH . 'wp-admin/includes/file.php');
                    require_once(ABSPATH . 'wp-admin/includes/media.php');


                    if (isset($_FILES['image_url_contact']) && $_FILES['image_url_contact']['error'] === UPLOAD_ERR_OK) {

                        $attachment_id = media_handle_upload('image_url_contact', 0);


                        if (is_wp_error($attachment_id)) {
                            $error_message = 'فشل تحميل الصورة: ' . $attachment_id->get_error_message();
                            error_log('Error uploading image: ' . $attachment_id->get_error_message());
                        } else {

                            $uploaded_file_url = wp_get_attachment_url($attachment_id);
                        }

                    }


                }

            }


            if (!isset($error_message)) {

                $table_name = $wpdb->prefix . 'user_contact';
                $result = $wpdb->insert(
                    $table_name,
                    array(
                        'name_contact' => $name_contact,
                        'email_contact' => $email_contact,
                        'message' => $message,
                        'image_url_contact' => isset($uploaded_file_url) ? $uploaded_file_url : '',
                    )
                );



                if ($result) {



                    $to = get_option('admin_email');
                    $subject = 'مشاركة جديدة من نموذج الاتصال';
                    $body = "الاسم: $name_contact\n";
                    $body .= "البريد الإلكتروني: $email_contact\n";
                    $body .= "الرسالة:\n$message\n";

                    if (isset($uploaded_file_url) && !empty($uploaded_file_url)) {
                        $body .= "رابط الصورة: $uploaded_file_url\n";
                    }

                    $headers = array('Content-Type: text/plain; charset=UTF-8');

                    wp_mail($to, $subject, $body, $headers);





                    wp_redirect(add_query_arg('contact', 'success', home_url('/hayat')));
                    exit;

                } else {

                    echo '<script type="text/javascript">
                        alert("فشلت عملية الربط، يرجى المحاولة لاحقاً.");
                    </script>';
                }
            } else {

                echo '<script type="text/javascript">
                    alert("' . $error_message . '");
                </script>';
            }
        } else {

            echo '<script type="text/javascript">
                alert("يرجى ملء جميع الحقول.");
            </script>';
        }
    }
}


add_action('init', 'handle_custom_contact_section');





function show_contact_success_message_ar()
{
    if (isset($_GET['contact']) && $_GET['contact'] === 'success') {
        if (strpos($_SERVER['REQUEST_URI'], '/hayat') !== false) {
            echo '<div class="contact-success-banner" style="background-color: #2daa9e; color: white; text-align: center; padding: 10px; font-size: 18px; position: fixed; top: 0; right: 0; width: 100%; z-index: 9999; transition: opacity 1s ease;" id="success-banner-ar">
                تم إرسال رسالتك بنجاح. شكرًا لتواصلك معنا
            </div>';
            echo '<script>
                setTimeout(function() {
                    var banner = document.getElementById("success-banner-ar");
                    if (banner) {
                        banner.style.opacity = "0";
                        setTimeout(function() {
                            banner.remove();
                        }, 1000);
                    }
                }, 3000);
            </script>';
        }
    }
}
add_action('wp_footer', 'show_contact_success_message_ar');





?>