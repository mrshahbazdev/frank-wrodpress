<?php
/**
 * Template Name: Full Width (Elementor)
 * Description: A full-width template for Elementor.
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<div class="w-full">
    <?php
    while (have_posts()):
        the_post();
        ?>
        <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php the_content(); ?>
        </div>
        <?php
    endwhile;
    ?>
</div>

<?php
get_footer();
