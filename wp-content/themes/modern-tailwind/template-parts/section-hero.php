<?php
/**
 * Template part for displaying the Hero Section
 *
 * @package Modern_Tailwind
 */

// Defaults
$hero_bg_default = get_template_directory_uri() . '/assets/images/hero-bg.png';
$hero_title_default = 'Zertifizierter Brandschutz';
$hero_tagline_default = 'Vorbeugender Brandschutz für Immobilienverantwortliche: modern-digital-rechtssicher';
$hero_text_default = 'Ihr Partner für DIN 14675 zertifizierte Brandmeldeanlagen, Rauchabzug und kompetente Sicherheitsberatung in Deutschland.';

// Merge Args (from Page Builder) with Theme Options (Global)
$hero_bg = isset($args['hero_bg']) && $args['hero_bg'] ? $args['hero_bg'] : simbra_get_theme_option('simbra_hero_bg', $hero_bg_default);
$hero_main_title = isset($args['hero_title']) && $args['hero_title'] ? $args['hero_title'] : simbra_get_theme_option('simbra_hero_title', $hero_title_default);
$hero_tagline = isset($args['hero_tagline']) && $args['hero_tagline'] ? $args['hero_tagline'] : simbra_get_theme_option('simbra_hero_tagline', $hero_tagline_default);
$hero_sub_text = isset($args['hero_subtitle']) && $args['hero_subtitle'] ? $args['hero_subtitle'] : simbra_get_theme_option('simbra_hero_subtitle', $hero_text_default);
?>

<section class="simbra-hero relative overflow-hidden h-screen max-h-[800px] flex items-center"
    style="background: linear-gradient(rgba(2,6,23,0.85), rgba(2,6,23,0.9)), url('<?php echo esc_url($hero_bg); ?>') center/cover fixed;">
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1
            class="text-4xl md:text-6xl font-extrabold mb-6 text-white leading-tight drop-shadow-lg break-words hyphens-auto">
            <?php echo esc_html($hero_main_title); ?> <br>
            <span class="text-simbra-red">Simbra Brandschutz</span>
        </h1>
        <p class="text-xl md:text-3xl text-white font-medium mb-6 max-w-4xl mx-auto drop-shadow-md">
            <?php echo esc_html($hero_tagline); ?>
        </p>
        <p class="text-lg md:text-2xl text-gray-200 mb-10 max-w-3xl mx-auto leading-relaxed font-light">
            <?php echo esc_html($hero_sub_text); ?>
        </p>
        <div class="flex flex-col md:flex-row gap-6 justify-center items-center">
            <a href="<?php echo home_url('/contact'); ?>" class="bg-simbra-red text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white
            hover:text-simbra-red transition duration-300 shadow-xl">
                Angebot anfordern
            </a>
            <a href="<?php echo home_url('/services'); ?>"
                class="px-10 py-4 rounded-full border-2 border-white text-white font-bold hover:bg-white hover:text-simbra-navy transition duration-300 text-lg">
                Dienstleistungen
            </a>
        </div>
    </div>

    <!-- Bottom Curve -->
    <div class="absolute bottom-0 left-0 w-full h-20 bg-surface rounded-t-[50%] scale-x-110"></div>
</section>