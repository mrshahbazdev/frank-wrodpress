<?php
/**
 * Modern Tailwind Theme Customizer
 *
 * @package Modern_Tailwind
 */

function modern_tailwind_customize_register($wp_customize)
{
    // =========================================================================
    // THEME LAYOUT STYLE (Master Layout Selector)
    // =========================================================================
    $wp_customize->add_section('simbra_theme_layout_section', array(
        'title' => __('🎨 Theme Layout Style', 'modern-tailwind'),
        'priority' => 15,
        'description' => __('Choose a complete theme layout. This changes header, footer, menu, and body styling together for a coordinated look. Select "Custom" to use individual component settings.', 'modern-tailwind'),
    ));

    // Theme Layout Selection
    $wp_customize->add_setting('simbra_theme_layout_style', array(
        'default' => 'layout-custom',
        'sanitize_callback' => 'modern_tailwind_sanitize_theme_layout',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('simbra_theme_layout_style', array(
        'label' => __('Select Theme Layout', 'modern-tailwind'),
        'description' => __('Complete theme presets that change the entire site design.', 'modern-tailwind'),
        'section' => 'simbra_theme_layout_section',
        'type' => 'select',
        'choices' => array(
            'layout-custom' => __('🔧 Custom - Use individual settings', 'modern-tailwind'),
            'layout-1' => __('🏢 Layout 1: Modern Corporate - Professional blue/gray', 'modern-tailwind'),
            'layout-2' => __('🎨 Layout 2: Creative Agency - Bold & colorful', 'modern-tailwind'),
            'layout-3' => __('⚪ Layout 3: Minimalist Clean - Black & white', 'modern-tailwind'),
            'layout-4' => __('📰 Layout 4: Bold Magazine - Editorial style', 'modern-tailwind'),
            'layout-5' => __('🚀 Layout 5: Tech Startup - Modern gradients', 'modern-tailwind'),
            'layout-6' => __('🎭 Layout 6: Elegant Portfolio - Sophisticated', 'modern-tailwind'),
            'layout-7' => __('🌙 Layout 7: Dark Professional - Night mode', 'modern-tailwind'),
            'layout-8' => __('🌈 Layout 8: Colorful Dynamic - Vibrant', 'modern-tailwind'),
            'layout-9' => __('💼 Layout 9: Classic Business - Traditional', 'modern-tailwind'),
            'layout-10' => __('👑 Layout 10: Premium Luxury - Gold/black', 'modern-tailwind'),
        ),
    ));

    // =========================================================================
    // GENERAL SETTINGS
    // =========================================================================
    $wp_customize->add_section('simbra_general_section', array(
        'title' => __('General Information', 'modern-tailwind'),
        'priority' => 30,
    ));

    // Logo
    $wp_customize->add_setting('simbra_logo_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'simbra_logo_url', array(
        'label' => __('Logo Image', 'modern-tailwind'),
        'section' => 'simbra_general_section',
        'settings' => 'simbra_logo_url',
    )));

    // Footer Logo
    $wp_customize->add_setting('simbra_footer_logo_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'simbra_footer_logo_url', array(
        'label' => __('Footer Logo (Optional)', 'modern-tailwind'),
        'section' => 'simbra_general_section',
        'settings' => 'simbra_footer_logo_url',
    )));

    // Company Name
    $wp_customize->add_setting('simbra_company_name', array('default' => get_bloginfo('name'), 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('simbra_company_name', array(
        'label' => __('Company Name', 'modern-tailwind'),
        'section' => 'simbra_general_section',
        'type' => 'text',
    ));

    // Phone
    $wp_customize->add_setting('simbra_phone', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('simbra_phone', array(
        'label' => __('Phone Number', 'modern-tailwind'),
        'section' => 'simbra_general_section',
        'type' => 'text',
    ));

    // Address
    $wp_customize->add_setting('simbra_address', array('default' => '', 'sanitize_callback' => 'sanitize_textarea_field'));
    $wp_customize->add_control('simbra_address', array(
        'label' => __('Address', 'modern-tailwind'),
        'section' => 'simbra_general_section',
        'type' => 'textarea',
    ));

    // Opening Hours
    $wp_customize->add_setting('simbra_opening_hours', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('simbra_opening_hours', array(
        'label' => __('Opening Hours', 'modern-tailwind'),
        'section' => 'simbra_general_section',
        'type' => 'text',
    ));

    // SEO Desc
    $wp_customize->add_setting('simbra_seo_desc', array('default' => '', 'sanitize_callback' => 'sanitize_textarea_field'));
    $wp_customize->add_control('simbra_seo_desc', array(
        'label' => __('SEO Description', 'modern-tailwind'),
        'section' => 'simbra_general_section',
        'type' => 'textarea',
    ));


    // =========================================================================
    // HERO SECTION
    // =========================================================================
    $wp_customize->add_section('simbra_hero_section', array(
        'title' => __('Front Page: Hero', 'modern-tailwind'),
        'priority' => 31,
    ));

    $wp_customize->add_setting('simbra_hero_bg', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'simbra_hero_bg', array(
        'label' => __('Hero Background Image', 'modern-tailwind'),
        'section' => 'simbra_hero_section',
        'settings' => 'simbra_hero_bg',
    )));

    $wp_customize->add_setting('simbra_hero_title', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('simbra_hero_title', array(
        'label' => __('Main Title', 'modern-tailwind'),
        'section' => 'simbra_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('simbra_hero_tagline', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('simbra_hero_tagline', array(
        'label' => __('Tagline (Small Top)', 'modern-tailwind'),
        'section' => 'simbra_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('simbra_hero_subtitle', array('default' => '', 'sanitize_callback' => 'sanitize_textarea_field'));
    $wp_customize->add_control('simbra_hero_subtitle', array(
        'label' => __('Subtitle', 'modern-tailwind'),
        'section' => 'simbra_hero_section',
        'type' => 'textarea',
    ));


    // =========================================================================
    // CONTACT PAGE SETTINGS
    // =========================================================================
    $wp_customize->add_section('simbra_page_contact_section', array(
        'title' => __('Contact Page', 'modern-tailwind'),
        'priority' => 40,
    ));

    $wp_customize->add_setting('simbra_page_contact_hero_title', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('simbra_page_contact_hero_title', array(
        'label' => __('Hero Title', 'modern-tailwind'),
        'section' => 'simbra_page_contact_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('simbra_page_contact_hero_text', array('default' => '', 'sanitize_callback' => 'sanitize_textarea_field'));
    $wp_customize->add_control('simbra_page_contact_hero_text', array(
        'label' => __('Hero Text', 'modern-tailwind'),
        'section' => 'simbra_page_contact_section',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('simbra_page_contact_map_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw')); // Usually map src is a URL
    $wp_customize->add_control('simbra_page_contact_map_url', array(
        'label' => __('Google Maps Embed URL', 'modern-tailwind'),
        'description' => __('Paste the src URL from the Google Maps iframe code.', 'modern-tailwind'),
        'section' => 'simbra_page_contact_section',
        'type' => 'textarea',
    ));

    // =========================================================================
    // THEME STYLES (COLORS & TYPOGRAPHY)
    // =========================================================================
    $wp_customize->add_section('simbra_styles_section', array(
        'title' => __('Theme Styles (Colors & Fonts)', 'modern-tailwind'),
        'priority' => 20,
        'description' => __('Customize the look and feel of your site. These changes apply globally.', 'modern-tailwind'),
    ));

    // Primary Color
    $wp_customize->add_setting('simbra_primary_color', array('default' => '#e60000', 'sanitize_callback' => 'sanitize_hex_color', 'transport' => 'postMessage'));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'simbra_primary_color', array(
        'label' => __('Primary Color', 'modern-tailwind'),
        'description' => __('Used for buttons, links, and accents.', 'modern-tailwind'),
        'section' => 'simbra_styles_section',
        'settings' => 'simbra_primary_color',
    )));

    // Secondary Color
    $wp_customize->add_setting('simbra_secondary_color', array('default' => '#020617', 'sanitize_callback' => 'sanitize_hex_color', 'transport' => 'refresh'));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'simbra_secondary_color', array(
        'label' => __('Secondary Color', 'modern-tailwind'),
        'description' => __('Used for headings and dark backgrounds.', 'modern-tailwind'),
        'section' => 'simbra_styles_section',
        'settings' => 'simbra_secondary_color',
    )));

    // Body Background Color
    $wp_customize->add_setting('simbra_body_bg_color', array('default' => '#f8fafc', 'sanitize_callback' => 'sanitize_hex_color', 'transport' => 'refresh'));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'simbra_body_bg_color', array(
        'label' => __('Body Background Color', 'modern-tailwind'),
        'section' => 'simbra_styles_section',
        'settings' => 'simbra_body_bg_color',
    )));

    // =========================================================================
    // NAVIGATION SETTINGS
    // =========================================================================
    $wp_customize->add_section('simbra_navigation_section', array(
        'title' => __('Navigation Settings', 'modern-tailwind'),
        'priority' => 25,
        'description' => __('Choose your preferred navigation menu style.', 'modern-tailwind'),
    ));

    // Menu Style Selection
    $wp_customize->add_setting('simbra_menu_style', array(
        'default' => 'style-1',
        'sanitize_callback' => 'modern_tailwind_sanitize_menu_style',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('simbra_menu_style', array(
        'label' => __('Menu Style', 'modern-tailwind'),
        'description' => __('Select the navigation menu design that best fits your site.', 'modern-tailwind'),
        'section' => 'simbra_navigation_section',
        'type' => 'select',
        'choices' => array(
            'style-1' => __('Style 1: Classic Horizontal - Traditional clean design', 'modern-tailwind'),
            'style-2' => __('Style 2: Modern Underline - Animated bottom border', 'modern-tailwind'),
            'style-3' => __('Style 3: Centered Minimal - Center-aligned buttons', 'modern-tailwind'),
            'style-4' => __('Style 4: Bold Uppercase - Strong typography', 'modern-tailwind'),
            'style-5' => __('Style 5: Gradient Background - Vibrant color fills', 'modern-tailwind'),
            'style-6' => __('Style 6: Border Highlight - Top border emphasis', 'modern-tailwind'),
            'style-7' => __('Style 7: Separated Items - Divider lines', 'modern-tailwind'),
            'style-8' => __('Style 8: Floating Pills - Rounded button style', 'modern-tailwind'),
            'style-9' => __('Style 9: Double Line - Dual underline effect', 'modern-tailwind'),
            'style-10' => __('Style 10: Shadow Depth - 3D shadow hover', 'modern-tailwind'),
        ),
    ));

    // =========================================================================
    // THEME LAYOUT
    // =========================================================================
    $wp_customize->add_section('simbra_layout_section', array(
        'title' => __('Theme Layout', 'modern-tailwind'),
        'priority' => 26,
        'description' => __('Choose your preferred page layout style.', 'modern-tailwind'),
    ));

    // Layout Style Selection
    $wp_customize->add_setting('simbra_layout_style', array(
        'default' => 'layout-4',
        'sanitize_callback' => 'modern_tailwind_sanitize_layout_style',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('simbra_layout_style', array(
        'label' => __('Page Layout', 'modern-tailwind'),
        'description' => __('Select the layout structure for your pages.', 'modern-tailwind'),
        'section' => 'simbra_layout_section',
        'type' => 'select',
        'choices' => array(
            'layout-1' => __('Layout 1: Full Width Stretch - Edge to edge', 'modern-tailwind'),
            'layout-2' => __('Layout 2: Boxed with Right Sidebar - Container + sidebar', 'modern-tailwind'),
            'layout-3' => __('Layout 3: Left Sidebar - Sidebar on left', 'modern-tailwind'),
            'layout-4' => __('Layout 4: Right Sidebar (Default) - Classic blog', 'modern-tailwind'),
            'layout-5' => __('Layout 5: No Sidebar Full Width - Clean & focused', 'modern-tailwind'),
            'layout-6' => __('Layout 6: Centered Narrow - Reading optimized', 'modern-tailwind'),
            'layout-7' => __('Layout 7: Grid Layout - Multi-column cards', 'modern-tailwind'),
            'layout-8' => __('Layout 8: Magazine Style - Featured + grid', 'modern-tailwind'),
            'layout-9' => __('Layout 9: Card Masonry - Pinterest style', 'modern-tailwind'),
            'layout-10' => __('Layout 10: Split Screen - 50/50 modern', 'modern-tailwind'),
        ),
    ));

    // Container Width
    $wp_customize->add_setting('simbra_container_width', array('default' => '1280', 'sanitize_callback' => 'absint', 'transport' => 'refresh'));
    $wp_customize->add_control('simbra_container_width', array(
        'label' => __('Max Container Width (px)', 'modern-tailwind'),
        'section' => 'simbra_styles_section',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 1024,
            'max' => 1920,
            'step' => 10,
        ),
    ));

    // =========================================================================
    // FOOTER STYLE
    // =========================================================================
    $wp_customize->add_section('simbra_footer_section', array(
        'title' => __('Footer Style', 'modern-tailwind'),
        'priority' => 27,
        'description' => __('Choose your preferred footer design.', 'modern-tailwind'),
    ));

    // Footer Style Selection
    $wp_customize->add_setting('simbra_footer_style', array(
        'default' => 'footer-1',
        'sanitize_callback' => 'modern_tailwind_sanitize_footer_style',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('simbra_footer_style', array(
        'label' => __('Footer Design', 'modern-tailwind'),
        'description' => __('Select the footer style for your site.', 'modern-tailwind'),
        'section' => 'simbra_footer_section',
        'type' => 'select',
        'choices' => array(
            'footer-1' => __('Footer 1: Classic 3-Column - Traditional widget layout', 'modern-tailwind'),
            'footer-2' => __('Footer 2: Modern Centered - Clean & minimal', 'modern-tailwind'),
            'footer-3' => __('Footer 3: Minimal Single Line - Ultra simple', 'modern-tailwind'),
            'footer-4' => __('Footer 4: Full-Width Dark - Professional corporate', 'modern-tailwind'),
            'footer-5' => __('Footer 5: Newsletter Focus - Lead generation', 'modern-tailwind'),
            'footer-6' => __('Footer 6: Social Media Emphasis - Social first', 'modern-tailwind'),
            'footer-7' => __('Footer 7: Multi-Column Links - Sitemap style', 'modern-tailwind'),
            'footer-8' => __('Footer 8: App-Style - Modern interface', 'modern-tailwind'),
            'footer-9' => __('Footer 9: Split Design - 50/50 layout', 'modern-tailwind'),
            'footer-10' => __('Footer 10: Mega Footer - Comprehensive', 'modern-tailwind'),
        ),
    ));

    // =========================================================================
    // BLOG PAGE STYLE
    // =========================================================================
    $wp_customize->add_section('simbra_blog_section', array(
        'title' => __('Blog Page Style', 'modern-tailwind'),
        'priority' => 28,
        'description' => __('Choose your blog archive layout style.', 'modern-tailwind'),
    ));

    // Blog Style Selection
    $wp_customize->add_setting('simbra_blog_style', array(
        'default' => 'blog-1',
        'sanitize_callback' => 'modern_tailwind_sanitize_blog_style',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('simbra_blog_style', array(
        'label' => __('Blog Layout', 'modern-tailwind'),
        'description' => __('Select the layout for blog and archive pages.', 'modern-tailwind'),
        'section' => 'simbra_blog_section',
        'type' => 'select',
        'choices' => array(
            'blog-1' => __('Style 1: Classic List with Sidebar - Traditional', 'modern-tailwind'),
            'blog-2' => __('Style 2: Modern Grid Cards - 2-3 columns', 'modern-tailwind'),
            'blog-3' => __('Style 3: Masonry Layout - Pinterest style', 'modern-tailwind'),
            'blog-4' => __('Style 4: Magazine Style - Featured + grid', 'modern-tailwind'),
            'blog-5' => __('Style 5: Full-Width Featured - Large images', 'modern-tailwind'),
            'blog-6' => __('Style 6: Minimal Timeline - Chronological', 'modern-tailwind'),
            'blog-7' => __('Style 7: Compact List - Dense layout', 'modern-tailwind'),
            'blog-8' => __('Style 8: Large Image Focus - Visual first', 'modern-tailwind'),
            'blog-9' => __('Style 9: Card Overlay - Text on images', 'modern-tailwind'),
            'blog-10' => __('Style 10: Split Screen - 50/50 layout', 'modern-tailwind'),
        ),
    ));

    // =========================================================================
    // SINGLE POST STYLE
    // =========================================================================
    $wp_customize->add_section('simbra_single_post_section', array(
        'title' => __('Single Post Style', 'modern-tailwind'),
        'priority' => 29,
        'description' => __('Choose the layout for individual blog posts.', 'modern-tailwind'),
    ));

    // Single Post Style Selection
    $wp_customize->add_setting('simbra_single_post_style', array(
        'default' => 'single-1',
        'sanitize_callback' => 'modern_tailwind_sanitize_single_post_style',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('simbra_single_post_style', array(
        'label' => __('Post Layout', 'modern-tailwind'),
        'description' => __('Select the layout for single post pages.', 'modern-tailwind'),
        'section' => 'simbra_single_post_section',
        'type' => 'select',
        'choices' => array(
            'single-1' => __('Style 1: Classic with Sidebar - Traditional', 'modern-tailwind'),
            'single-2' => __('Style 2: Modern Full-Width - Clean & spacious', 'modern-tailwind'),
            'single-3' => __('Style 3: Minimal Centered - Reading optimized', 'modern-tailwind'),
            'single-4' => __('Style 4: Magazine Article - Professional', 'modern-tailwind'),
            'single-5' => __('Style 5: Wide Featured Image - Hero style', 'modern-tailwind'),
            'single-6' => __('Style 6: Split Content/TOC - Long-form', 'modern-tailwind'),
            'single-7' => __('Style 7: Boxed Card Style - Modern card', 'modern-tailwind'),
            'single-8' => __('Style 8: Immersive Hero - Full-screen', 'modern-tailwind'),
            'single-9' => __('Style 9: Dark Reading Mode - Eye-friendly', 'modern-tailwind'),
            'single-10' => __('Style 10: Grid Sidebar Right - Structured', 'modern-tailwind'),
        ),
    ));

    // Post Accent Color
    $wp_customize->add_setting('simbra_post_accent_color', array(
        'default' => '#3b82f6',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'simbra_post_accent_color', array(
        'label' => __('Accent Color', 'modern-tailwind'),
        'description' => __('Main accent color for links, buttons, and highlights.', 'modern-tailwind'),
        'section' => 'simbra_single_post_section',
    )));

    // Post Background Color
    $wp_customize->add_setting('simbra_post_bg_color', array(
        'default' => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'simbra_post_bg_color', array(
        'label' => __('Background Color', 'modern-tailwind'),
        'description' => __('Article background color.', 'modern-tailwind'),
        'section' => 'simbra_single_post_section',
    )));

    // Post Text Color
    $wp_customize->add_setting('simbra_post_text_color', array(
        'default' => '#1e293b',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'simbra_post_text_color', array(
        'label' => __('Text Color', 'modern-tailwind'),
        'description' => __('Main text color for content.', 'modern-tailwind'),
        'section' => 'simbra_single_post_section',
    )));

}
add_action('customize_register', 'modern_tailwind_customize_register');

/**
 * Sanitize menu style selection
 */
function modern_tailwind_sanitize_menu_style($input)
{
    $valid = array('style-1', 'style-2', 'style-3', 'style-4', 'style-5', 'style-6', 'style-7', 'style-8', 'style-9', 'style-10');
    return (in_array($input, $valid)) ? $input : 'style-1';
}

/**
 * Sanitize layout style selection
 */
function modern_tailwind_sanitize_layout_style($input)
{
    $valid = array('layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-7', 'layout-8', 'layout-9', 'layout-10');
    return (in_array($input, $valid)) ? $input : 'layout-4';
}

/**
 * Sanitize footer style selection
 */
function modern_tailwind_sanitize_footer_style($input)
{
    $valid = array('footer-1', 'footer-2', 'footer-3', 'footer-4', 'footer-5', 'footer-6', 'footer-7', 'footer-8', 'footer-9', 'footer-10');
    return (in_array($input, $valid)) ? $input : 'footer-1';
}

/**
 * Sanitize blog style selection
 */
function modern_tailwind_sanitize_blog_style($input)
{
    $valid = array('blog-1', 'blog-2', 'blog-3', 'blog-4', 'blog-5', 'blog-6', 'blog-7', 'blog-8', 'blog-9', 'blog-10');
    return (in_array($input, $valid)) ? $input : 'blog-1';
}

/**
 * Sanitize single post style selection
 */
function modern_tailwind_sanitize_single_post_style($input)
{
    $valid = array('single-1', 'single-2', 'single-3', 'single-4', 'single-5', 'single-6', 'single-7', 'single-8', 'single-9', 'single-10');
    return (in_array($input, $valid)) ? $input : 'single-1';
}

/**
 * Sanitize theme layout selection
 */
function modern_tailwind_sanitize_theme_layout($input)
{
    $valid = array('layout-custom', 'layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-7', 'layout-8', 'layout-9', 'layout-10');
    return (in_array($input, $valid)) ? $input : 'layout-custom';
}

/**
 * Output Customizer CSS
 */
function modern_tailwind_customizer_css()
{
    $primary = get_theme_mod('simbra_primary_color', '#e60000');
    $secondary = get_theme_mod('simbra_secondary_color', '#020617');
    $bg_color = get_theme_mod('simbra_body_bg_color', '#f8fafc');
    $container = get_theme_mod('simbra_container_width', '1280');

    ?>
            <style type="text/css">
                :root {
                    --color-primary:
                        <?php echo esc_attr($primary); ?>
                    ;
                    --color-secondary:
                        <?php echo esc_attr($secondary); ?>
                    ;
                    --color-bg:
                        <?php echo esc_attr($bg_color); ?>
                    ;
                    --container-width:
                        <?php echo esc_attr($container); ?>
                        px;
                }

                body {
                    background-color: var(--color-bg);
                }

                /* ==================================================================
                   COMPLETE THEME LAYOUTS - Master Layout Styling
                   ================================================================== */
                <?php
                $theme_layout = get_theme_mod('simbra_theme_layout_style', 'layout-custom');

                if ($theme_layout !== 'layout-custom'):
                    ?>
                
                        /* Layout 1: Modern Corporate - Professional blue/gray */
                        <?php if ($theme_layout === 'layout-1'): ?>
                                body.theme-layout-1 {
                                    background: linear-gradient(to bottom, #f8fafc 0%, #e2e8f0 100%);
                                }
                                body.theme-layout-1 header {
                                    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                                    box-shadow: 0 4px 20px rgba(30, 64, 175, 0.3);
                                }
                                body.theme-layout-1 header .site-title a,
                                body.theme-layout-1 header nav a {
                                    color: #ffffff !important;
                                }
                                body.theme-layout-1 header nav a:hover {
                                    color: #dbeafe !important;
                                }
                                body.theme-layout-1 footer {
                                    background: #1e293b;
                                    color: #cbd5e1;
                                }
                                body.theme-layout-1 .button, body.theme-layout-1 button {
                                    background: #3b82f6;
                                    color: white;
                                }
                        <?php endif; ?>

                        /* Layout 2: Creative Agency - Bold & colorful */
                        <?php if ($theme_layout === 'layout-2'): ?>
                                body.theme-layout-2 {
                                    background: #ffffff;
                                }
                                body.theme-layout-2 header {
                                    background: linear-gradient(90deg, #f59e0b 0%, #ef4444 50%, #8b5cf6 100%);
                                    padding: 2rem 0;
                                }
                                body.theme-layout-2 header .site-title {
                                    font-size: 2.5rem;
                                    font-weight: 900;
                                    color: white;
                                }
                                body.theme-layout-2 header nav a {
                                    color: white !important;
                                    font-weight: 700;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                }
                                body.theme-layout-2 footer {
                                    background: linear-gradient(135deg, #7c3aed 0%, #c026d3 100%);
                                    color: white;
                                }
                        <?php endif; ?>

                        /* Layout 3: Minimalist Clean - Black & white */
                        <?php if ($theme_layout === 'layout-3'): ?>
                                body.theme-layout-3 {
                                    background: #ffffff;
                                }
                                body.theme-layout-3 header {
                                    background: white;
                                    border-bottom: 1px solid #000;
                                    padding: 1rem 0;
                                }
                                body.theme-layout-3 header .site-title a {
                                    color: #000;
                                    font-weight: 300;
                                    font-size: 1.5rem;
                                    letter-spacing: 0.2em;
                                }
                                body.theme-layout-3 header nav a {
                                    color: #000 !important;
                                    font-weight: 300;
                                    text-transform: uppercase;
                                    font-size: 0.875rem;
                                    letter-spacing: 0.1em;
                                }
                                body.theme-layout-3 footer {
                                    background: #000;
                                    color: #fff;
                                    padding: 3rem 0;
                                }
                        <?php endif; ?>

                        /* Layout 4: Bold Magazine - Editorial style */
                        <?php if ($theme_layout === 'layout-4'): ?>
                                body.theme-layout-4 {
                                    background: #fef3c7;
                                }
                                body.theme-layout-4 header {
                                    background: #000;
                                    border-top: 6px solid #dc2626;
                                    border-bottom: 6px solid #dc2626;
                                    padding: 2rem 0;
                                }
                                body.theme-layout-4 header .site-title {
                                    font-family: 'Georgia', serif;
                                    font-size: 3rem;
                                    font-weight: 900;
                                    color: white;
                                    text-transform: uppercase;
                                    letter-spacing: -0.02em;
                                }
                                body.theme-layout-4 header nav a {
                                    color: white !important;
                                    font-family: 'Georgia', serif;
                                    font-weight: 700;
                                    font-size: 1.125rem;
                                }
                                body.theme-layout-4 footer {
                                    background: #000;
                                    border-top: 4px solid #dc2626;
                                    color: white;
                                }
                        <?php endif; ?>

                        /* Layout 5: Tech Startup - Modern gradients */
                        <?php if ($theme_layout === 'layout-5'): ?>
                                body.theme-layout-5 {
                                    background: radial-gradient(circle at top right, #ddd6fe 0%, #fae8ff 50%, #fef3c7 100%);
                                }
                                body.theme-layout-5 header {
                                    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
                                    box-shadow: 0 10px 40px rgba(99, 102, 241, 0.4);
                                    border-radius: 0 0 2rem 2rem;
                                    margin: 0 2rem;
                                }
                                body.theme-layout-5 header .site-title,
                                body.theme-layout-5 header nav a {
                                    color: white !important;
                                }
                                body.theme-layout-5 header nav a:hover {
                                    background: rgba(255,255,255,0.2);
                                    padding: 0.5rem 1rem;
                                    border-radius: 0.5rem;
                                }
                                body.theme-layout-5 footer {
                                    background: linear-gradient(135deg, #1e1b4b 0%, #4c1d95 100%);
                                    color: white;
                                    border-radius: 2rem 2rem 0 0;
                                    margin: 0 2rem;
                                }
                        <?php endif; ?>

                        /* Layout 6: Elegant Portfolio - Sophisticated */
                        <?php if ($theme_layout === 'layout-6'): ?>
                                body.theme-layout-6 {
                                    background: #f5f5f0;
                                }
                                body.theme-layout-6 header {
                                    background: #2c2c2c;
                                    padding: 3rem 0;
                                    text-align: center;
                                }
                                body.theme-layout-6 header .site-title {
                                    font-family: 'Georgia', serif;
                                    font-size: 2.5rem;
                                    color: #d4af37;
                                    font-weight: 400;
                                    font-style: italic;
                                }
                                body.theme-layout-6 header nav {
                                    margin-top: 1.5rem;
                                }
                                body.theme-layout-6 header nav a {
                                    color: #d4af37 !important;
                                    font-family: 'Georgia', serif;
                                    font-size: 0.95rem;
                                    margin: 0 1.5rem;
                                }
                                body.theme-layout-6 footer {
                                    background: #2c2c2c;
                                    color: #d4af37;
                                    text-align: center;
                                }
                        <?php endif; ?>

                        /* Layout 7: Dark Professional - Night mode */
                        <?php if ($theme_layout === 'layout-7'): ?>
                                body.theme-layout-7 {
                                    background: #0a0e1a;
                                    color: #e2e8f0;
                                }
                                body.theme-layout-7 header {
                                    background: linear-gradient(135deg, #1a1f2e 0%, #14182a 100%);
                                    border-bottom: 2px solid #3b82f6;
                                    box-shadow: 0 0 30px rgba(59, 130, 246, 0.3);
                                }
                                body.theme-layout-7 header .site-title,
                                body.theme-layout-7 header nav a {
                                    color: #60a5fa !important;
                                }
                                body.theme-layout-7 header nav a:hover {
                                    color: #93c5fd !important;
                                    text-shadow: 0 0 10px rgba(96, 165, 250, 0.5);
                                }
                                body.theme-layout-7 footer {
                                    background: linear-gradient(135deg, #14182a 0%, #0a0e1a 100%);
                                    border-top: 2px solid #3b82f6;
                                    color: #e2e8f0;
                                }
                                body.theme-layout-7 article, 
                                body.theme-layout-7 .card {
                                    background: #1a1f2e !important;
                                    color: #e2e8f0;
                                }
                        <?php endif; ?>

                        /* Layout 8: Colorful Dynamic - Vibrant */
                        <?php if ($theme_layout === 'layout-8'): ?>
                                body.theme-layout-8 {
                                    background: linear-gradient(45deg, #EDF6FF 0%, #FFE5F1 25%, #FFF7E6 50%, #E5FFEE 75%, #F0E5FF 100%);
                                    background-size: 400% 400%;
                                    animation: gradientShift 15s ease infinite;
                                }
                                @keyframes gradientShift {
                                    0%, 100% { background-position: 0% 50%; }
                                    50% { background-position: 100% 50%; }
                                }
                                body.theme-layout-8 header {
                                    background: linear-gradient(90deg, #ec4899 0%, #8b5cf6 25%, #3b82f6 50%, #10b981 75%, #f59e0b 100%);
                                    background-size: 200% 100%;
                                    animation: rainbow 10s linear infinite;
                                }
                                @keyframes rainbow {
                                    0% { background-position: 0% 50%; }
                                    100% { background-position: 200% 50%; }
                                }
                                body.theme-layout-8 header .site-title,
                                body.theme-layout-8 header nav a {
                                    color: white !important;
                                    font-weight: 800;
                                    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
                                }
                                body.theme-layout-8 footer {
                                    background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
                                    color: white;
                                }
                        <?php endif; ?>

                        /* Layout 9: Classic Business - Traditional */
                        <?php if ($theme_layout === 'layout-9'): ?>
                                body.theme-layout-9 {
                                    background: #ffffff;
                                }
                                body.theme-layout-9 header {
                                    background: #003366;
                                    border-bottom: 3px solid #b8860b;
                                    padding: 1.5rem 0;
                                }
                                body.theme-layout-9 header .site-title {
                                    font-family: 'Times New Roman', serif;
                                    font-size: 2rem;
                                    color: white;
                                    font-weight: 700;
                                }
                                body.theme-layout-9 header nav a {
                                    color: white !important;
                                    font-family: 'Arial', sans-serif;
                                    font-weight: 600;
                                }
                                body.theme-layout-9 header nav a:hover {
                                    color: #b8860b !important;
                                }
                                body.theme-layout-9 footer {
                                    background: #003366;
                                    border-top: 3px solid #b8860b;
                                    color: white;
                                }
                        <?php endif; ?>

                        /* Layout 10: Premium Luxury - Gold/black */
                        <?php if ($theme_layout === 'layout-10'): ?>
                                body.theme-layout-10 {
                                    background: #1a1a1a;
                                    color: #d4af37;
                                }
                                body.theme-layout-10 header {
                                    background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
                                    border-top: 4px solid #d4af37;
                                    border-bottom: 4px solid #d4af37;
                                    box-shadow: 0 0 40px rgba(212, 175, 55, 0.3);
                                    padding: 2rem 0;
                                }
                                body.theme-layout-10 header .site-title {
                                    font-family: 'Georgia', serif;
                                    font-size: 2.5rem;
                                    color: #d4af37;
                                    font-weight: 700;
                                    text-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
                                }
                                body.theme-layout-10 header nav a {
                                    color: #d4af37 !important;
                                    font-weight: 600;
                                    text-transform: uppercase;
                                    letter-spacing: 0.1em;
                                }
                                body.theme-layout-10 header nav a:hover {
                                    color: #ffd700 !important;
                                    text-shadow: 0 0 10px rgba(212, 175, 55, 0.8);
                                }
                                body.theme-layout-10 footer {
                                    background: linear-gradient(135deg, #1a1a1a 0%, #000 100%);
                                    border-top: 4px solid #d4af37;
                                    color: #d4af37;
                                }
                                body.theme-layout-10 article,
                                body.theme-layout-10 .card {
                                    background: #2a2a2a !important;
                                    color: #e5e5e5;
                                    border: 1px solid #d4af37;
                                }
                        <?php endif; ?>

                <?php endif; // end theme layout check ?>


                /* Tailwind Overrides */
                .text-primary,
                .text-simbra-red,
                .text-primary-600,
                .prose a {
                    color: var(--color-primary) !important;
                }

                .bg-primary,
                .bg-simbra-red,
                .bg-primary-600 {
                    background-color: var(--color-primary) !important;
                }

                .border-primary,
                .border-simbra-red {
                    border-color: var(--color-primary) !important;
                }

                .text-secondary,
                .text-simbra-navy,
                .text-slate-900 {
                    color: var(--color-secondary) !important;
                }

                .bg-secondary,
                .bg-simbra-navy {
                    background-color: var(--color-secondary) !important;
                }

                .container {
                    max-width: var(--container-width) !important;
                }

                /* Layout Styles */
                <?php
                $layout = get_theme_mod('simbra_layout_style', 'layout-4');

                // Layout 1: Full Width Stretch
                if ($layout === 'layout-1'): ?>
                            .theme-layout-1 .container {
                                max-width: 100% !important;
                                padding: 0 !important;
                            }

                            .theme-layout-1 .site-main {
                                max-width: 100% !important;
                                padding: 2rem !important;
                            }

                <?php endif;

                // Layout 5: No Sidebar Full Width
                if ($layout === 'layout-5'): ?>
                            .theme-layout-5 .sidebar {
                                display: none !important;
                            }

                            .theme-layout-5 .site-main {
                                width: 100% !important;
                                max-width: 1200px;
                                margin: 0 auto;
                            }

                <?php endif;

                // Layout 6: Centered Narrow
                if ($layout === 'layout-6'): ?>
                            .theme-layout-6 .sidebar {
                                display: none !important;
                            }

                            .theme-layout-6 .site-main {
                                max-width: 700px !importsnt;
                                margin: 0 auto !important;
                            }

                <?php endif; ?>

                /* Footer Styles */
                <?php
                $footer = get_theme_mod('simbra_footer_style', 'footer-1');

                // Footer 2: Modern Centered
                if ($footer === 'footer-2'): ?>
                            .footer-footer-2 .site-footer {
                                text-align: center;
                            }

                            .footer-footer-2 .site-footer .grid {
                                grid-template-columns: 1fr !important;
                                gap: 2rem;
                            }

                            .footer-footer-2 .footer-col {
                                max-width: 600px;
                                margin: 0 auto;
                            }

                <?php endif;

                // Footer 3: Minimal Single Line
                if ($footer === 'footer-3'): ?>
                            .footer-footer-3 .site-footer {
                                padding: 2rem 0 !important;
                            }

                            .footer-footer-3 .site-footer .grid {
                                display: none !important;
                            }

                            .footer-footer-3 .border-t {
                                margin-top: 0 !important;
                                padding-top: 0 !important;
                            }

                <?php endif;

                // Footer 4: Full-Width Dark
                if ($footer === 'footer-4'): ?>
                            .footer-footer-4 .site-footer .grid {
                                grid-template-columns: repeat(4, 1fr) !important;
                            }

                            .footer-footer-4 .site-footer {
                                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
                            }

                <?php endif;

                // Footer 5: Newsletter Focus
                if ($footer === 'footer-5'): ?>
                            .footer-footer-5 .site-footer .grid {
                                grid-template-columns: 2fr 1fr 1fr !important;
                            }

                            .footer-footer-5 .footer-col:first-child {
                                border-right: 1px solid rgba(255, 255, 255, 0.1);
                                padding-right: 2rem;
                            }

                <?php endif;

                // Footer 6: Social Media Emphasis
                if ($footer === 'footer-6'): ?>
                            .footer-footer-6 .site-footer {
                                text-align: center;
                            }

                            .footer-footer-6 .site-footer .grid {
                                grid-template-columns: 1fr !important;
                            }

                <?php endif;

                // Footer 10: Mega Footer
                if ($footer === 'footer-10'): ?>
                            .footer-footer-10 .site-footer .grid {
                                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) !important;
                                gap: 3rem;
                            }

                <?php endif; ?>

                /* Blog Page Styles */
                <?php
                $blog = get_theme_mod('simbra_blog_style', 'blog-1');

                // Blog 2: Modern Grid Cards
                if ($blog === 'blog-2'): ?>
                            .blog-blog-2 .site-main {
                                display: grid;
                                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                                gap: 2rem;
                            }

                            .blog-blog-2 article {
                                background: #fff;
                                border-radius: 0.5rem;
                                overflow: hidden;
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                                transition: transform 0.3s;
                            }

                            .blog-blog-2 article:hover {
                                transform: translateY(-4px);
                                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                            }

                <?php endif;

                // Blog 3: Masonry Layout
                if ($blog === 'blog-3'): ?>
                            .blog-blog-3 .site-main {
                                column-count: 3;
                                column-gap: 2rem;
                            }

                            .blog-blog-3 article {
                                break-inside: avoid;
                                margin-bottom: 2rem;
                                background: #fff;
                                border-radius: 0.5rem;
                                overflow: hidden;
                            }

                            @media (max-width: 1024px) {
                                .blog-blog-3 .site-main {
                                    column-count: 2;
                                }
                            }

                            @media (max-width: 640px) {
                                .blog-blog-3 .site-main {
                                    column-count: 1;
                                }
                            }

                <?php endif;

                // Blog 4: Magazine Style
                if ($blog === 'blog-4'): ?>
                            .blog-blog-4 article:first-child {
                                grid-column: 1 / -1;
                                display: grid;
                                grid-template-columns: 1fr 1fr;
                                gap: 2rem;
                                margin-bottom: 3rem;
                            }

                            .blog-blog-4 .site-main {
                                display: grid;
                                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                                gap: 1.5rem;
                            }

                <?php endif;

                // Blog 5: Full-Width Featured
                if ($blog === 'blog-5'): ?>
                            .blog-blog-5 .site-main {
                                max-width: 100% !important;
                            }

                            .blog-blog-5 article {
                                margin-bottom: 4rem;
                            }

                            .blog-blog-5 .post-thumbnail img {
                                width: 100%;
                                height: 400px;
                                object-fit: cover;
                            }

                <?php endif;

                // Blog 6: Minimal Timeline
                if ($blog === 'blog-6'): ?>
                            .blog-blog-6 .site-main {
                                position: relative;
                                padding-left: 3rem;
                            }

                            .blog-blog-6 .site-main::before {
                                content: '';
                                position: absolute;
                                left: 0;
                                top: 0;
                                bottom: 0;
                                width: 2px;
                                background: #e5e7eb;
                            }

                            .blog-blog-6 article {
                                position: relative;
                                padding-left: 2rem;
                                margin-bottom: 3rem;
                            }

                            .blog-blog-6 article::before {
                                content: '';
                                position: absolute;
                                left: -3.5rem;
                                top: 0;
                                width: 12px;
                                height: 12px;
                                border-radius: 50%;
                                background: #e60000;
                                border: 2px solid #fff;
                            }

                <?php endif;

                // Blog 7: Compact List
                if ($blog === 'blog-7'): ?>
                            .blog-blog-7 article {
                                display: grid;
                                grid-template-columns: 100px 1fr;
                                gap: 1rem;
                                padding: 1rem 0;
                                border-bottom: 1px solid #e5e7eb;
                            }

                            .blog-blog-7 .post-thumbnail img {
                                width: 100px;
                                height: 80px;
                                object-fit: cover;
                                border-radius: 0.375rem;
                            }

                <?php endif;

                // Blog 8: Large Image Focus
                if ($blog === 'blog-8'): ?>
                            .blog-blog-8 article {
                                margin-bottom: 4rem;
                            }

                            .blog-blog-8 .post-thumbnail img {
                                width: 100%;
                                height: 600px;
                                object-fit: cover;
                                border-radius: 0.75rem;
                            }

                            .blog-blog-8 .entry-content {
                                margin-top: 2rem;
                            }

                <?php endif;

                // Blog 9: Card Overlay
                if ($blog === 'blog-9'): ?>
                            .blog-blog-9 .site-main {
                                display: grid;
                                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                                gap: 1.5rem;
                            }

                            .blog-blog-9 article {
                                position: relative;
                                height: 400px;
                                border-radius: 0.75rem;
                                overflow: hidden;
                            }

                            .blog-blog-9 .post-thumbnail img {
                                width: 100%;
                                height: 100%;
                                object-fit: cover;
                            }

                            .blog-blog-9 .entry-header {
                                position: absolute;
                                bottom: 0;
                                left: 0;
                                right: 0;
                                padding: 2rem;
                                background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
                                color: #fff;
                            }

                <?php endif;

                // Blog 10: Split Screen
                if ($blog === 'blog-10'): ?>
                            .blog-blog-10 article {
                                display: grid;
                                grid-template-columns: 1fr 1fr;
                                gap: 3rem;
                                align-items: center;
                                margin-bottom: 4rem;
                            }

                            direction: rtl;
                            }

                            .blog-blog-10 article:nth-child(even)>* {
                                direction: ltr;
                            }

                <?php endif; ?>


                /* Single Post Styles - Ultra Modern & Vibrant */
                <?php
                $single = get_theme_mod('simbra_single_post_style', 'single-1');
                $accent_color = get_theme_mod('simbra_post_accent_color', '#3b82f6');
                $bg_color = get_theme_mod('simbra_post_bg_color', '#ffffff');
                $text_color = get_theme_mod('simbra_post_text_color', '#1e293b');

                // Single 1: Modern Vibrant (Colorful gradient)
                if ($single === 'single-1'): ?>
                            .single-post-single-1 article {
                                background: linear-gradient(135deg,
                                        <?php echo esc_attr($accent_color); ?>
                                        0%,
                                        <?php echo esc_attr($bg_color); ?>
                                        100%) !important;
                                border: none !important;
                                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15) !important;
                            }

                            .single-post-single-1 article h1 {
                                font-size: 3.5rem !important;
                                font-weight: 800 !important;
                                background: linear-gradient(45deg, #fff, rgba(255, 255, 255, 0.7));
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;
                                text-shadow: 2px 4px 8px rgba(0, 0, 0, 0.3);
                            }

                            .single-post-single-1 .prose {
                                color: rgba(255, 255, 255, 0.95) !important;
                            }

                            .single-post-single-1 .prose a {
                                color: #fff !important;
                                text-decoration: underline;
                            }

                <?php endif;

                // Single 2: Minimal Clean (Simple elegance)
                if ($single === 'single-2'): ?>
                            .single-post-single-2 article {
                                background:
                                    <?php echo esc_attr($bg_color); ?>
                                    !important;
                                border: 2px solid
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                border-radius: 20px !important;
                            }

                            .single-post-single-2 article h1 {
                                font-size: 3rem !important;
                                font-weight: 700 !important;
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                border-bottom: 4px solid
                                    <?php echo esc_attr($accent_color); ?>
                                ;
                                padding-bottom: 1rem;
                            }

                            .single-post-single-2 .prose {
                                color:
                                    <?php echo esc_attr($text_color); ?>
                                    !important;
                                font-size: 1.125rem;
                            }

                            .single-post-single-2 .prose a {
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                font-weight: 600;
                            }

                <?php endif;

                // Single 3: Bold Magazine (Eye-catching)
                if ($single === 'single-3'): ?>
                            .single-post-single-3 {
                                background: linear-gradient(180deg,
                                        <?php echo esc_attr($accent_color); ?>
                                        15 0%, transparent 100%);
                            }

                            .single-post-single-3 article {
                                background:
                                    <?php echo esc_attr($bg_color); ?>
                                    !important;
                                border-left: 8px solid
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                box-shadow: 10px 10px 0
                                    <?php echo esc_attr($accent_color); ?>
                                    20 !important;
                            }

                            .single-post-single-3 article h1 {
                                font-size: 3.5rem !important;
                                font-weight: 900 !important;
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                text-transform: uppercase;
                                letter-spacing: -0.03em;
                            }

                            .single-post-single-3 .prose {
                                color:
                                    <?php echo esc_attr($text_color); ?>
                                    !important;
                                column-count: 2;
                                column-gap: 3rem;
                            }

                            @media (max-width: 768px) {
                                .single-post-single-3 .prose {
                                    column-count: 1;
                                }
                            }

                <?php endif;

                // Single 4: Wide Modern (Spacious with vibrant accents)
                if ($single === 'single-4'): ?>
                            .single-post-single-4>div {
                                max-width: 100% !important;
                                background:
                                    <?php echo esc_attr($accent_color); ?>
                                    08;
                            }

                            .single-post-single-4 article {
                                max-width: 1200px !important;
                                margin: 0 auto;
                                background:
                                    <?php echo esc_attr($bg_color); ?>
                                    !important;
                                border-radius: 24px !important;
                                border-top: 6px solid
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1) !important;
                            }

                            .single-post-single-4 article h1 {
                                font-size: 4rem !important;
                                font-weight: 800 !important;
                                background: linear-gradient(135deg,
                                        <?php echo esc_attr($accent_color); ?>
                                        ,
                                        <?php echo esc_attr($text_color); ?>
                                    );
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;
                            }

                            .single-post-single-4 .aspect-video {
                                height: 600px;
                                border-radius: 16px;
                                overflow: hidden;
                            }

                <?php endif;

                // Single 5: Split Screen (Unique modern layout)
                if ($single === 'single-5'): ?>
                            .single-post-single-5 article {
                                display: grid;
                                grid-template-columns: 50% 50%;
                                gap: 0;
                                max-width: 1600px !important;
                                overflow: hidden;
                            }

                            .single-post-single-5 .aspect-video {
                                grid-column: 1;
                                grid-row: 1 / 99;
                                height: 100%;
                                position: sticky;
                                top: 0;
                                filter: brightness(0.9) saturate(1.2);
                            }

                            .single-post-single-5 article>div:last-child {
                                grid-column: 2;
                                padding: 4rem !important;
                                background:
                                    <?php echo esc_attr($bg_color); ?>
                                    !important;
                            }

                            .single-post-single-5 article h1 {
                                font-size: 3rem !important;
                                font-weight: 800 !important;
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                margin-bottom: 2rem;
                            }

                            @media (max-width: 1024px) {
                                .single-post-single-5 article {
                                    grid-template-columns: 1fr;
                                }

                                .single-post-single-5 .aspect-video {
                                    position: relative;
                                    height: 400px;
                                }
                            }

                <?php endif;

                // Single 6: Premium Card (Elevated with glow)
                if ($single === 'single-6'): ?>
                            .single-post-single-6 {
                                background: radial-gradient(circle at top right,
                                        <?php echo esc_attr($accent_color); ?>
                                        20, transparent 70%),
                                    radial-gradient(circle at bottom left,
                                        <?php echo esc_attr($accent_color); ?>
                                        15, transparent 70%);
                            }

                            .single-post-single-6>div {
                                padding: 4rem 2rem !important;
                            }

                            .single-post-single-6 article {
                                box-shadow: 0 20px 80px
                                    <?php echo esc_attr($accent_color); ?>
                                    30,
                                    0 0 0 1px
                                    <?php echo esc_attr($accent_color); ?>
                                    20 !important;
                                max-width: 1100px !important;
                                border-radius: 32px !important;
                                background:
                                    <?php echo esc_attr($bg_color); ?>
                                    !important;
                                position: relative;
                                overflow: hidden;
                            }

                            .single-post-single-6 article::before {
                                content: '';
                                position: absolute;
                                top: 0;
                                left: 0;
                                right: 0;
                                height: 6px;
                                background: linear-gradient(90deg,
                                        <?php echo esc_attr($accent_color); ?>
                                        , transparent);
                            }

                            .single-post-single-6 article h1 {
                                font-size: 3.2rem !important;
                                font-weight: 800 !important;
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                            }

                <?php endif;

                // Single 7: Dark Elegant (Modern dark with vibrant accents)
                if ($single === 'single-7'): ?>
                            .single-post-single-7 {
                                background: #0a0e1a;
                            }

                            .single-post-single-7 article {
                                background: linear-gradient(135deg, #1a1f2e 0%, #14182a 100%) !important;
                                border: 1px solid
                                    <?php echo esc_attr($accent_color); ?>
                                    40 !important;
                                box-shadow: 0 0 60px
                                    <?php echo esc_attr($accent_color); ?>
                                    30 !important;
                            }

                            .single-post-single-7 article h1 {
                                font-size: 3.5rem !important;
                                font-weight: 800 !important;
                                background: linear-gradient(135deg, #fff,
                                        <?php echo esc_attr($accent_color); ?>
                                    );
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;
                            }

                            .single-post-single-7 .prose {
                                color: #e2e8f0 !important;
                            }

                            .single-post-single-7 .prose a {
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                font-weight: 600;
                            }

                            .single-post-single-7 .prose strong {
                                color: #fff !important;
                            }

                <?php endif;

                // Single 8: Hero Impact (Dramatic with overlay)
                if ($single === 'single-8'): ?>
                            .single-post-single-8 article {
                                border-radius: 0 !important;
                            }

                            .single-post-single-8 .aspect-video {
                                aspect-ratio: auto !important;
                                height: 75vh;
                                position: relative;
                                filter: saturate(1.3) brightness(0.9);
                            }

                            .single-post-single-8 .aspect-video::after {
                                content: '';
                                position: absolute;
                                inset: 0;
                                background: linear-gradient(to bottom,
                                        transparent 0%,
                                        <?php echo esc_attr($accent_color); ?>
                                        90 100%);
                            }

                            .single-post-single-8 article h1 {
                                font-size: 5rem !important;
                                font-weight: 900 !important;
                                line-height: 1 !important;
                                color: #fff !important;
                                text-shadow: 4px 4px 20px rgba(0, 0, 0, 0.8);
                                letter-spacing: -0.03em;
                            }

                <?php endif;

                // Single 9: Focus Reader (Comfortable with accent highlights)
                if ($single === 'single-9'): ?>
                            .single-post-single-9>div {
                                max-width: 800px !important;
                                margin: 0 auto;
                            }

                            .single-post-single-9 article {
                                box-shadow: none !important;
                                border-left: 6px solid
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                border-radius: 0 !important;
                                padding-left: 3rem !important;
                                background:
                                    <?php echo esc_attr($bg_color); ?>
                                    !important;
                                position: relative;
                            }

                            .single-post-single-9 article::before {
                                content: '';
                                position: absolute;
                                left: -6px;
                                top: 0;
                                width: 6px;
                                height: 100px;
                                background:
                                    <?php echo esc_attr($accent_color); ?>
                                ;
                                box-shadow: 0 0 20px
                                    <?php echo esc_attr($accent_color); ?>
                                ;
                            }

                            .single-post-single-9 article h1 {
                                font-size: 2.5rem !important;
                                font-weight: 700 !important;
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                            }

                            .single-post-single-9 .prose {
                                font-size: 1.2rem;
                                line-height: 2;
                                color:
                                    <?php echo esc_attr($text_color); ?>
                                    !important;
                            }

                            .single-post-single-9 .prose a {
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                                border-bottom: 2px solid
                                    <?php echo esc_attr($accent_color); ?>
                                    40;
                                text-decoration: none;
                            }

                <?php endif;

                // Single 10: Grid Pro (Professional with modern touches)
                if ($single === 'single-10'): ?>
                            .single-post-single-10 article {
                                max-width: 1300px !important;
                                position: relative;
                                background: linear-gradient(to right,
                                        <?php echo esc_attr($bg_color); ?>
                                        0%,
                                        <?php echo esc_attr($bg_color); ?>
                                        65%,
                                        <?php echo esc_attr($accent_color); ?>
                                        08 65%,
                                        <?php echo esc_attr($accent_color); ?>
                                        08 100%) !important;
                                padding-right: 400px !important;
                                border-top: 4px solid
                                    <?php echo esc_attr($accent_color); ?>
                                    !important;
                            }

                            .single-post-single-10 article::after {
                                content: 'TABLE OF CONTENTS';
                                position: absolute;
                                right: 40px;
                                top: 120px;
                                font-size: 0.7rem;
                                font-weight: 800;
                                color:
                                    <?php echo esc_attr($accent_color); ?>
                                ;
                                letter-spacing: 0.15em;
                            }

                            .single-post-single-10 article::before {
                                content: '';
                                position: absolute;
                                right: 0;
                                top: 0;
                                width: 380px;
                                height: 100%;
                                border-left: 2px dashed
                                    <?php echo esc_attr($accent_color); ?>
                                    30;
                            }

                            .single-post-single-10 article h1 {
                                font-size: 3.2rem !important;
                                font-weight: 800 !important;
                                color:
                                    <?php echo esc_attr($text_color); ?>
                                    !important;
                            }

                            @media (max-width: 1024px) {
                                .single-post-single-10 article {
                                    background:
                                        <?php echo esc_attr($bg_color); ?>
                                        !important;
                                    padding-right: 2rem !important;
                                }

                                .single-post-single-10 article::after,
                                .single-post-single-10 article::before {
                                    display: none;
                                }
                            }

                <?php endif; ?>
                <?php
                $single = get_theme_mod('simbra_single_post_style', 'single-1');

                // Single 1: Clean Modern (Default - Simple & Professional)
                if ($single === 'single-1'): ?>
                            .single-post-single-1 article {
                                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08) !important;
                            }

                            .single-post-single-1 article h1 {
                                font-size: 2.75rem !important;
                                line-height: 1.2 !important;
                                color: #1e293b !important;
                                font-weight: 700 !important;
                            }

                <?php endif;

                // Single 2: Elegant Minimal (Typography Focus)
                if ($single === 'single-2'): ?>
                            .single-post-single-2>div {
                                max-width: 900px !important;
                                margin: 0 auto;
                            }

                            .single-post-single-2 article {
                                background: #ffffff !important;
                                box-shadow: none !important;
                                border: none !important;
                                border-radius: 0 !important;
                            }

                            .single-post-single-2 .aspect-video {
                                display: none;
                            }

                            .single-post-single-2 article h1 {
                                font-size: 3rem !important;
                                font-weight: 300 !important;
                                letter-spacing: -0.02em;
                                color: #0f172a !important;
                                border-bottom: 1px solid #e2e8f0;
                                padding-bottom: 1.5rem;
                                margin-bottom: 2rem !important;
                            }

                            .single-post-single-2 .prose {
                                font-size: 1.125rem;
                                line-height: 1.8;
                                color: #334155;
                            }

                <?php endif;

                // Single 3: Magazine Style (2-Column Layout)
                if ($single === 'single-3'): ?>
                            .single-post-single-3 article {
                                background: #fdfcfb !important;
                                border: 1px solid #d1d5db !important;
                            }

                            .single-post-single-3 article h1 {
                                font-family: Georgia, serif !important;
                                font-size: 2.5rem !important;
                                line-height: 1.3 !important;
                                color: #18181b !important;
                                border-bottom: 2px solid #9ca3af;
                                padding-bottom: 1rem;
                            }

                            .single-post-single-3 .prose {
                                column-count: 2;
                                column-gap: 2.5rem;
                                column-rule: 1px solid #e5e7eb;
                                font-size: 1rem;
                                line-height: 1.7;
                            }

                            @media (max-width: 768px) {
                                .single-post-single-3 .prose {
                                    column-count: 1;
                                }
                            }

                <?php endif;

                // Single 4: Wide Spacious (Full-Width Design)
                if ($single === 'single-4'): ?>
                            .single-post-single-4>div {
                                max-width: 100% !important;
                                background: #f8fafc;
                            }

                            .single-post-single-4 article {
                                max-width: 1200px !important;
                                margin: 0 auto;
                                background: white !important;
                                border-radius: 0.5rem !important;
                            }

                            .single-post-single-4 article h1 {
                                font-size: 3.5rem !important;
                                font-weight: 700 !important;
                                color: #0f172a !important;
                            }

                            .single-post-single-4 .aspect-video {
                                height: 500px;
                                aspect-ratio: auto !important;
                            }

                <?php endif;

                // Single 5: Side Split (Image + Content)
                if ($single === 'single-5'): ?>
                            .single-post-single-5 article {
                                display: grid;
                                grid-template-columns: 45% 55%;
                                gap: 0;
                                max-width: 1400px !important;
                            }

                            .single-post-single-5 .aspect-video {
                                grid-column: 1;
                                grid-row: 1 / 99;
                                aspect-ratio: auto !important;
                                height: 100%;
                                position: sticky;
                                top: 0;
                            }

                            .single-post-single-5 article>div:last-child {
                                grid-column: 2;
                                padding: 3rem 3rem 3rem 2rem !important;
                            }

                            .single-post-single-5 article h1 {
                                text-align: left !important;
                                font-size: 2.5rem !important;
                            }

                            @media (max-width: 1024px) {
                                .single-post-single-5 article {
                                    grid-template-columns: 1fr;
                                }

                                .single-post-single-5 .aspect-video {
                                    position: relative;
                                    height: 400px;
                                }
                            }

                <?php endif;

                // Single 6: Premium Box (Elevated Card)
                if ($single === 'single-6'): ?>
                            .single-post-single-6 {
                                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                            }

                            .single-post-single-6>div {
                                padding-top: 3rem !important;
                                padding-bottom: 3rem !important;
                            }

                            .single-post-single-6 article {
                                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12) !important;
                                max-width: 1000px !important;
                            }

                            .single-post-single-6 article h1 {
                                color: #1e40af !important;
                            }

                <?php endif;

                // Single 7: Dark Theme (Night Reading)
                if ($single === 'single-7'): ?>
                            .single-post-single-7 {
                                background: #0f172a;
                            }

                            .single-post-single-7 article {
                                background: #1e293b !important;
                                border-color: #334155 !important;
                            }

                            .single-post-single-7 article h1 {
                                color: #f1f5f9 !important;
                            }

                            .single-post-single-7 .prose {
                                color: #cbd5e1 !important;
                            }

                            .single-post-single-7 .prose h2,
                            .single-post-single-7 .prose h3,
                            .single-post-single-7 .prose strong {
                                color: #e2e8f0 !important;
                            }

                            .single-post-single-7 .prose a {
                                color: #60a5fa !important;
                            }

                <?php endif;

                // Single 8: Hero Featured (Large Image Focus)
                if ($single === 'single-8'): ?>
                            .single-post-single-8 article {
                                border-radius: 0 !important;
                            }

                            .single-post-single-8 .aspect-video {
                                aspect-ratio: auto !important;
                                height: 65vh;
                                position: relative;
                            }

                            .single-post-single-8 .aspect-video::after {
                                content: '';
                                position: absolute;
                                bottom: 0;
                                left: 0;
                                right: 0;
                                height: 200px;
                                background: linear-gradient(transparent, rgba(0, 0, 0, 0.6));
                            }

                            .single-post-single-8 article h1 {
                                font-size: 4rem !important;
                                line-height: 1.1 !important;
                                font-weight: 800 !important;
                            }

                <?php endif;

                // Single 9: Focused Reader (Narrow Comfortable Width)
                if ($single === 'single-9'): ?>
                            .single-post-single-9>div {
                                max-width: 750px !important;
                                margin: 0 auto;
                            }

                            .single-post-single-9 article {
                                box-shadow: none !important;
                                border-left: 4px solid #3b82f6 !important;
                                border-radius: 0 !important;
                                padding-left: 2rem !important;
                            }

                            .single-post-single-9 article h1 {
                                font-size: 2.25rem !important;
                                color: #1e40af !important;
                            }

                            .single-post-single-9 .prose {
                                font-size: 1.125rem;
                                line-height: 1.9;
                            }

                <?php endif;

                // Single 10: Sidebar Grid (Visual TOC)
                if ($single === 'single-10'): ?>
                            .single-post-single-10 article {
                                max-width: 1200px !important;
                                position: relative;
                                background: linear-gradient(to right, #ffffff 68%, #f8fafc 68%) !important;
                                padding-right: 350px !important;
                            }

                            .single-post-single-10 article::after {
                                content: 'TABLE OF CONTENTS';
                                position: absolute;
                                right: 30px;
                                top: 100px;
                                font-size: 0.75rem;
                                font-weight: 700;
                                color: #64748b;
                                letter-spacing: 0.1em;
                            }

                            .single-post-single-10 article h1 {
                                color: #0f172a !important;
                            }

                            @media (max-width: 1024px) {
                                .single-post-single-10 article {
                                    background: white !important;
                                    padding-right: 2rem !important;
                                }

                                .single-post-single-10 article::after {
                                    display: none;
                                }
                            }

                <?php endif; ?>
                <?php
                $single = get_theme_mod('simbra_single_post_style', 'single-1');

                // Single 1: Classic with Sidebar (Default with enhanced styling)
                if ($single === 'single-1'): ?>
                            .single-post-single-1 article {
                                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                color: white;
                            }

                            .single-post-single-1 article h1 {
                                color: white !important;
                                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
                            }

                            .single-post-single-1 .prose {
                                color: rgba(255, 255, 255, 0.95);
                            }

                <?php endif;

                // Single 2: Modern Full-Width
                if ($single === 'single-2'): ?>
                            .single-post-single-2>div {
                                max-width: 100% !important;
                            }

                            .single-post-single-2 article {
                                max-width: 1200px !important;
                                margin: 0 auto;
                                background: #f8fafc;
                                border: 2px solid #e2e8f0;
                            }

                            .single-post-single-2 article h1 {
                                font-size: 3.5rem !important;
                                background: linear-gradient(to right, #3b82f6, #8b5cf6);
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;
                            }

                            .single-post-single-2 .aspect-video {
                                border-radius: 0 !important;
                            }

                <?php endif;

                // Single 3: Minimal Centered
                if ($single === 'single-3'): ?>
                            .single-post-single-3>div {
                                max-width: 800px !important;
                            }

                            .single-post-single-3 article {
                                background: white;
                                box-shadow: none !important;
                                border: none !important;
                                border-radius: 0 !important;
                            }

                            .single-post-single-3 .aspect-video {
                                display: none;
                            }

                            .single-post-single-3 article h1 {
                                font-size: 2.5rem !important;
                                font-weight: 300 !important;
                                text-align: left !important;
                                border-bottom: 3px solid #000;
                                padding-bottom: 1rem;
                            }

                            .single-post-single-3 .prose {
                                font-size: 1.125rem;
                                line-height: 2;
                                font-family: Georgia, serif;
                            }

                <?php endif;

                // Single 4: Magazine Article (2 Column)
                if ($single === 'single-4'): ?>
                            .single-post-single-4 article {
                                background: #fff9f0;
                                border: 3px double #d97706;
                            }

                            .single-post-single-4 article h1 {
                                font-family: 'Times New Roman', serif !important;
                                color: #92400e !important;
                                border-bottom: 4px double #d97706;
                                padding-bottom: 1rem;
                            }

                            .single-post-single-4 .prose {
                                column-count: 2;
                                column-gap: 3rem;
                                column-rule: 1px solid #d97706;
                            }

                            @media (max-width: 768px) {
                                .single-post-single-4 .prose {
                                    column-count: 1;
                                }
                            }

                <?php endif;

                // Single 5: Wide Featured Image
                if ($single === 'single-5'): ?>
                            .single-post-single-5 article {
                                border-radius: 0 !important;
                            }

                            .single-post-single-5 .aspect-video {
                                aspect-ratio: auto !important;
                                height: 70vh;
                                margin: -3rem -3rem 2rem -3rem;
                            }

                            .single-post-single-5 .aspect-video img {
                                border-radius: 0 !important;
                            }

                            .single-post-single-5 article h1 {
                                font-size: 4rem !important;
                                line-height: 1.1 !important;
                            }

                <?php endif;

                // Single 6: Split Content/TOC (Side by Side)
                if ($single === 'single-6'): ?>
                            .single-post-single-6 article {
                                display: grid;
                                grid-template-columns: 1fr 1fr;
                                gap: 0;
                            }

                            .single-post-single-6 .aspect-video {
                                grid-column: 1;
                                grid-row: 1 / 3;
                                aspect-ratio: auto !important;
                                height: 100%;
                            }

                            .single-post-single-6 article>div:last-child {
                                grid-column: 2;
                                padding: 3rem !important;
                            }

                            .single-post-single-6 article h1 {
                                text-align: left !important;
                            }

                <?php endif;

                // Single 7: Boxed Card Style
                if ($single === 'single-7'): ?>
                            .single-post-single-7 {
                                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            }

                            .single-post-single-7>div {
                                padding-top: 4rem !important;
                                padding-bottom: 4rem !important;
                            }

                            .single-post-single-7 article {
                                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
                                transform: scale(0.95);
                            }

                            .single-post-single-7 article h1 {
                                color: #667eea !important;
                            }

                <?php endif;

                // Single 8: Immersive Hero
                if ($single === 'single-8'): ?>
                            .single-post-single-8 article {
                                background: transparent !important;
                                box-shadow: none !important;
                                border: none !important;
                            }

                            .single-post-single-8 .aspect-video {
                                position: fixed;
                                top: 0;
                                left: 0;
                                right: 0;
                                height: 100vh;
                                aspect-ratio: auto !important;
                                z-index: -1;
                            }

                            .single-post-single-8 .aspect-video::after {
                                content: '';
                                position: absolute;
                                inset: 0;
                                background: rgba(0, 0, 0, 0.4);
                            }

                            .single-post-single-8 article h1 {
                                color: white !important;
                                font-size: 5rem !important;
                                text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.8);
                                margin-top: 40vh;
                            }

                            .single-post-single-8 article>div:last-child {
                                background: white;
                                margin-top: 60vh;
                                position: relative;
                                z-index: 1;
                            }

                <?php endif;

                // Single 9: Dark Reading Mode
                if ($single === 'single-9'): ?>
                            .single-post-single-9 {
                                background: #0f172a;
                            }

                            .single-post-single-9 article {
                                background: #1e293b !important;
                                border-color: #334155 !important;
                            }

                            .single-post-single-9 article h1 {
                                color: #f1f5f9 !important;
                            }

                            .single-post-single-9 .prose {
                                color: #cbd5e1 !important;
                            }

                            .single-post-single-9 .prose h1,
                            .single-post-single-9 .prose h2,
                            .single-post-single-9 .prose h3 {
                                color: #f1f5f9 !important;
                            }

                            .single-post-single-9 .prose a {
                                color: #60a5fa !important;
                            }

                <?php endif;

                // Single 10: Grid Sidebar Right (with visible sidebar effect)
                if ($single === 'single-10'): ?>
                            .single-post-single-10 article {
                                background: linear-gradient(to right, #ffffff 70%, #f8fafc 70%);
                                position: relative;
                            }

                            .single-post-single-10 article::after {
                                content: 'Related Content';
                                position: absolute;
                                right: 2rem;
                                top: 2rem;
                                font-size: 0.875rem;
                                font-weight: 600;
                                color: #64748b;
                                text-transform: uppercase;
                                letter-spacing: 0.05em;
                            }

                            .single-post-single-10 article h1 {
                                color: #0f172a !important;
                            }

                <?php endif; ?>
            </style>
            <?php
}
add_action('wp_head', 'modern_tailwind_customizer_css');
