<?php
/**
 * Plugin Name: Simbra Elementor Addons
 * Description: Custom Elementor Widgets and Features for Simbra Fire Protection.
 * Version: 1.0.0
 * Author: Mr Shahbaz
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

final class Simbra_Elementor_Addons
{

    const VERSION = '1.0.0';

    public function __construct()
    {
        // Include Admin & Core
        require_once(__DIR__ . '/admin/settings.php');
        require_once(__DIR__ . '/includes/seo-manager.php');
        require_once(__DIR__ . '/includes/asset-manager.php');

        add_action('elementor/widgets/register', array($this, 'register_widgets'));
        add_action('elementor/elements/categories_registered', array($this, 'add_elementor_category'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_footer', array($this, 'render_sticky_call_button'));
    }

    public function enqueue_admin_scripts()
    {
        if (isset($_GET['page']) && $_GET['page'] === 'simbra-settings') {
            wp_enqueue_media();
            wp_enqueue_script('simbra-admin-js', plugin_dir_url(__FILE__) . 'admin/admin.js', array('jquery'), self::VERSION, true);
        }
    }

    public function enqueue_styles()
    {
        wp_enqueue_style('simbra-addons', plugin_dir_url(__FILE__) . 'assets/css/simbra.css', array(), self::VERSION);
    }

    public function register_widgets($widgets_manager)
    {
        // Main Widgets
        require_once(__DIR__ . '/widgets/hero-widget.php');
        require_once(__DIR__ . '/widgets/services-widget.php');
        require_once(__DIR__ . '/widgets/trust-widget.php');
        require_once(__DIR__ . '/widgets/header-widget.php');
        require_once(__DIR__ . '/widgets/faq-widget.php');
        require_once(__DIR__ . '/widgets/process-widget.php');
        require_once(__DIR__ . '/widgets/about-widget.php');
        require_once(__DIR__ . '/widgets/cta-widget.php');
        require_once(__DIR__ . '/widgets/footer-widget.php');
        require_once(__DIR__ . '/widgets/testimonials-widget.php');

        // Extended Packs
        require_once(__DIR__ . '/widgets/extended/widget-pack-1.php');
        require_once(__DIR__ . '/widgets/extended/widget-pack-2.php');
        require_once(__DIR__ . '/widgets/extended/widget-pack-3.php');
        require_once(__DIR__ . '/widgets/extended/widget-pack-4.php');

        // Register Main
        $widgets_manager->register(new \Simbra_Hero_Widget());
        $widgets_manager->register(new \Simbra_Services_Widget());
        $widgets_manager->register(new \Simbra_Trust_Widget());
        $widgets_manager->register(new \Simbra_Header_Widget());
        $widgets_manager->register(new \Simbra_FAQ_Widget());
        $widgets_manager->register(new \Simbra_Process_Widget());
        $widgets_manager->register(new \Simbra_About_Widget());
        $widgets_manager->register(new \Simbra_CTA_Widget());
        $widgets_manager->register(new \Simbra_Footer_Widget());
        $widgets_manager->register(new \Simbra_Testimonials_Widget());

        // Register Extended (Pack 1)
        $widgets_manager->register(new \Simbra_Emergency_Stripe());
        $widgets_manager->register(new \Simbra_Flip_Card());
        $widgets_manager->register(new \Simbra_Pricing_Table());
        $widgets_manager->register(new \Simbra_Lead_Form());
        $widgets_manager->register(new \Simbra_Brochure());

        // Register Extended (Pack 2)
        $widgets_manager->register(new \Simbra_Team_Member());
        // $widgets_manager->register(new \Simbra_Testimonials()); // Replaced by Simbra_Testimonials_Widget
        $widgets_manager->register(new \Simbra_Stats());
        $widgets_manager->register(new \Simbra_Partners());
        $widgets_manager->register(new \Simbra_Jobs());

        // Register Extended (Pack 3)
        $widgets_manager->register(new \Simbra_Before_After());
        $widgets_manager->register(new \Simbra_Timeline());
        $widgets_manager->register(new \Simbra_Checklist());
        $widgets_manager->register(new \Simbra_Info_Box());
        $widgets_manager->register(new \Simbra_Hotspots());

        // Register Extended (Pack 4)
        $widgets_manager->register(new \Simbra_Map());
        $widgets_manager->register(new \Simbra_Alert());
        $widgets_manager->register(new \Simbra_Legal_Text());
        $widgets_manager->register(new \Simbra_Blog_Grid());
        $widgets_manager->register(new \Simbra_Video_Popup());
    }

    public function add_elementor_category($elements_manager)
    {
        $elements_manager->add_category(
            'simbra-extended',
            [
                'title' => esc_html__('Simbra Extended', 'simbra-addons'),
                'icon' => 'fa fa-plug',
            ]
        );
    }

    public function render_sticky_call_button()
    {
        // Only show on mobile (CSS handles visibility, but logic is here)
        ?>
        <a href="tel:0123456789" id="simbra-sticky-call" class="simbra-pulse">
            <span class="dashicons dashicons-phone"></span>
            <span>Call for Inspection</span>
        </a>
        <?php
    }
}

// Instantiate Plugin
new Simbra_Elementor_Addons();
