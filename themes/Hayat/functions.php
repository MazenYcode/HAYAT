<?php

include_once(get_template_directory() . '/config.php');

include_once(INC . '/wp_enqueue/enqueue_css_js.php');

include_once(INC . '/shortcodes/intro.php');
include_once(INC . '/shortcodes/article.php');
include_once(INC . '/shortcodes/miscellaneous.php');
include_once(INC . '/shortcodes/video.php');
include_once(INC . '/shortcodes/services.php');
include_once(INC . '/shortcodes/complaints.php');
include_once(INC . '/shortcodes/opportunities.php');
include_once(INC . '/shortcodes/advertisements.php');
include_once(INC . '/shortcodes/events.php');
include_once(INC . '/shortcodes/contact.php');
include_once(INC . '/shortcodes/footer.php');


include_once(INC . '/shortcodes_D/intro.php');
include_once(INC . '/shortcodes_D/article.php');
include_once(INC . '/shortcodes_D/miscellaneous.php');
include_once(INC . '/shortcodes_D/video.php');
include_once(INC . '/shortcodes_D/services.php');
include_once(INC . '/shortcodes_D/complaints.php');
include_once(INC . '/shortcodes_D/opportunities.php');
include_once(INC . '/shortcodes_D/advertisements.php');
include_once(INC . '/shortcodes_D/events.php');
include_once(INC . '/shortcodes_D/contact.php');






function hayat_register_menus()
{
    register_nav_menus([
        'hayat_main_menu' => __('القائمة العربية', 'hayat'),
        'hayat_main_menu_d' => __('القائمة الألمانية', 'hayat_d'),

    ]);
}
add_action('after_setup_theme', 'hayat_register_menus');






?>