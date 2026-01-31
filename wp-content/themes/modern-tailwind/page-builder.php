<?php
/**
 * Template Name: Simbra Page Builder
 *
 * @package Modern_Tailwind
 */

get_header();

$sections = get_post_meta(get_the_ID(), '_simbra_sections', true);

if (!empty($sections) && is_array($sections)) {
    echo '<main class="site-main flex-grow">';

    foreach ($sections as $section) {

        switch ($section) {
            case 'hero':
                $args = [
                    'hero_bg' => get_post_meta(get_the_ID(), 'simbra_build_hero_bg', true),
                    'hero_title' => get_post_meta(get_the_ID(), 'simbra_build_hero_title', true),
                    'hero_tagline' => get_post_meta(get_the_ID(), 'simbra_build_hero_tagline', true),
                    'hero_subtitle' => get_post_meta(get_the_ID(), 'simbra_build_hero_subtitle', true),
                ];
                get_template_part('template-parts/section', 'hero', $args);
                break;

            case 'services':
                // Currently services doesn't have per-page overrides in builder logic, but valid to include
                get_template_part('template-parts/section', 'services');
                break;

            case 'about':
                $args = [
                    'about_title' => get_post_meta(get_the_ID(), 'simbra_build_about_title', true),
                    'about_text' => get_post_meta(get_the_ID(), 'simbra_build_about_text', true),
                    'about_img' => get_post_meta(get_the_ID(), 'simbra_build_about_img', true),
                ];
                get_template_part('template-parts/section', 'about', $args);
                break;

            case 'process':
                get_template_part('template-parts/section', 'process');
                break;

            case 'cta':
                $args = [
                    'cta_title' => get_post_meta(get_the_ID(), 'simbra_build_cta_title', true),
                    'cta_text' => get_post_meta(get_the_ID(), 'simbra_build_cta_text', true),
                    'cta_btn_text' => get_post_meta(get_the_ID(), 'simbra_build_cta_btn', true),
                ];
                get_template_part('template-parts/section', 'cta', $args);
                break;
        }
    }

    echo '</main>';
} else {
    // Fallback if no sections selected
    echo '<div class="container mx-auto py-20 px-4 text-center">';
    echo '<h1 class="text-3xl font-bold mb-4">' . get_the_title() . '</h1>';
    echo '<div class="prose mx-auto">';
    the_content();
    echo '</div></div>';
}

get_footer();
