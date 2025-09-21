<?php

$is_german = is_page('hayat_d');
$is_arabic = is_page('hayat');


if ($is_german || $is_arabic):

    $menu_location = $is_german ? 'hayat_main_menu_d' : 'hayat_main_menu';
    $dir_attr = $is_german ? 'ltr' : 'rtl';
    $text_align = $is_german ? 'text-left' : 'text-right';
    $site_title = $is_german ? 'Hama' : 'حماة';
    ?>

    <nav id="navbar" dir="<?php echo $dir_attr; ?>"
        class="fixed top-0 left-0 w-full text-white z-50 bg-transparent transition-colors duration-500 <?php echo $text_align; ?>">

        <div class="container mx-auto px-4 py-6 flex items-center justify-between">


            <a id="small-logo" href="#" class="opacity-0 pointer-events-none text-4xl font-extrabold">
                <?php echo $site_title; ?>
            </a>


            <button id="nav-toggle" class="lg:hidden opacity-0 focus:outline-none text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>


            <div id="nav-menu"
                class="hidden lg:flex text-xl font-bold opacity-0 pointer-events-none transition-all duration-500 <?php echo $is_german ? 'space-x-6' : 'space-x-6 space-x-reverse'; ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => $menu_location,
                    'menu_class' => 'flex ' . ($is_german ? 'space-x-6' : 'space-x-6 space-x-reverse'),
                    'container' => false,
                    'walker' => new Hayat_Walker_Nav_Menu(),
                ]);
                ?>
            </div>


            <div id="mobile-menu"
                class="lg:hidden hidden absolute top-full left-0 w-full bg-black bg-opacity-90 text-white mobile-link">
                <?php
                wp_nav_menu([
                    'theme_location' => $menu_location,
                    'menu_class' => 'flex flex-col space-y-2 text-xl items-center justify-between font-bold',
                    'container' => false,
                    'walker' => new Hayat_Walker_Nav_Menu(),
                ]);
                ?>
            </div>
        </div>
    </nav>
<?php endif; ?>




<?php
class Hayat_Walker_Nav_Menu extends Walker_Nav_Menu
{
    function start_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '<ul class="sub-menu">';
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $classes = implode(' ', (array) $item->classes);
        $output .= '<li class="' . esc_attr($classes) . '">';
        $output .= '<a href="' . esc_attr($item->url) . '" class="hover:text-red-500">' . esc_html($item->title) . '</a>';
    }

    function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $output .= '</li>';
    }

    function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '</ul>';
    }
}
?>