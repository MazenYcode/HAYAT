<?php get_header(); ?>
<?php
require_once get_template_directory() . '/navigation.php';
?>


<section class="">
    <?php
    if (have_posts()):
        while (have_posts()):
            the_post();
            the_content();
        endwhile;
    endif;
    ?>
</section>

<?php get_footer(); ?>