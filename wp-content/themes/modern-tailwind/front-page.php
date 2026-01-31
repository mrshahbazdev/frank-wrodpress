<?php
/**
 * The template for displaying the front page
 *
 * @package Modern_Tailwind
 */

get_header();
?>

<!-- Master Wrapper -->
<div class="simbra-home-layout font-sans text-slate-800">
    <main id="primary" class="site-main">

        <!-- HERO SECTION -->
        <?php get_template_part('template-parts/section', 'hero'); ?>

        <!-- TRUST BAR -->
        <?php get_template_part('template-parts/section', 'trust-bar'); ?>

        <!-- SERVICES GRID -->
        <?php get_template_part('template-parts/section', 'services'); ?>

        <!-- ABOUT SECTION -->
        <?php get_template_part('template-parts/section', 'about'); ?>

        <!-- PROCESS SECTION -->
        <?php get_template_part('template-parts/section', 'process'); ?>

        <!-- TESTIMONIALS SECTION -->
        <?php get_template_part('template-parts/section', 'testimonials'); ?>

        <!-- CALL TO ACTION -->
        <?php get_template_part('template-parts/section', 'cta'); ?>

    </main>
</div>
<?php
get_footer();
