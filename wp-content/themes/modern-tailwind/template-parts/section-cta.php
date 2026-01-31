<?php
/**
 * Template part for displaying the CTA Section
 *
 * @package Modern_Tailwind
 */

$cta_title = isset($args['cta_title']) && $args['cta_title'] ? $args['cta_title'] : simbra_get_theme_option('simbra_cta_title', 'Bereit, Ihr Unternehmen zu sichern?');
$cta_text = isset($args['cta_text']) && $args['cta_text'] ? $args['cta_text'] : simbra_get_theme_option('simbra_cta_text', 'Schließen Sie sich 500+ deutschen Unternehmen an, die Simbra Brandschutz vertrauen.');
$cta_btn = isset($args['cta_btn_text']) && $args['cta_btn_text'] ? $args['cta_btn_text'] : simbra_get_theme_option('simbra_cta_btn', 'Kostenloses Audit buchen');
?>

<section class="py-24 bg-simbra-navy text-white text-center">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-5xl font-bold mb-6">
            <?php echo esc_html($cta_title); ?>
        </h2>
        <p class="text-gray-300 mb-10 text-lg max-w-2xl mx-auto">
            <?php echo esc_html($cta_text); ?>
        </p>
        <a href="<?php echo home_url('/contact'); ?>"
            class="inline-block bg-simbra-red text-white px-12 py-4 rounded-full font-bold text-xl hover:bg-white hover:text-simbra-navy transition shadow-2xl">
            <?php echo esc_html($cta_btn); ?>
        </a>
    </div>
</section>