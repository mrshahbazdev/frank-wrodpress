<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_Header_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_header';
    }
    public function get_title()
    {
        return esc_html__('Simbra Header', 'simbra-addons');
    }
    public function get_icon()
    {
        return 'eicon-header';
    }
    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'content_section',
            ['label' => esc_html__('Content', 'simbra-addons'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]
        );

        // Logo
        $this->add_control(
            'logo',
            [
                'label' => esc_html__('Logo', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        // Menu Select
        $menus = wp_get_nav_menus();
        $menu_options = [];
        foreach ($menus as $menu) {
            $menu_options[$menu->slug] = $menu->name;
        }

        $this->add_control(
            'menu_slug',
            [
                'label' => esc_html__('Select Menu', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $menu_options,
            ]
        );

        // Menu Style
        $this->add_control(
            'menu_style',
            [
                'label' => esc_html__('Menu Style', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'style-1' => 'Classic Horizontal',
                    'style-2' => 'Modern Underline',
                    'style-3' => 'Centered Minimal',
                    'style-4' => 'Bold Uppercase',
                    'style-5' => 'Gradient Background',
                    'style-6' => 'Border Highlight',
                    'style-7' => 'Separated Items',
                    'style-8' => 'Floating Pills',
                    'style-9' => 'Double Line',
                    'style-10' => 'Shadow Depth',
                ],
                'default' => 'style-1',
            ]
        );

        // Phone
        $this->add_control(
            'phone',
            [
                'label' => esc_html__('Phone Number', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '0123-456-789',
            ]
        );

        // CTA
        $this->add_control(
            'cta_text',
            [
                'label' => esc_html__('CTA Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Offer',
            ]
        );
        $this->add_control(
            'cta_link',
            [
                'label' => esc_html__('CTA Link', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '/contact'],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $menu_style = $settings['menu_style'];
        $unique_id = $this->get_id(); // Use unique ID to scope styles if needed, though ID selectors are used
        ?>

        <!-- Scoped Styles for Menu -->
        <style>
            <?php if ($menu_style === 'style-1'): ?>
                /* Style 1: Classic Horizontal */
                .simbra-menu-<?php echo $unique_id; ?> {
                    display: flex !important;
                    flex-direction: row !important;
                    align-items: center !important;
                    gap: 2rem !important;
                    list-style: none !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                .simbra-menu-<?php echo $unique_id; ?> > li {
                    display: inline-flex !important;
                    align-items: center !important;
                    height: 100% !important;
                    position: relative !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    padding-bottom: 0.5rem !important;
                }

                .simbra-menu-<?php echo $unique_id; ?> > li > a {
                    display: inline-flex !important;
                    align-items: center !important;
                    white-space: nowrap !important;
                    padding: 0.5rem 0.75rem !important;
                    font-size: 0.95rem !important;
                    font-weight: 500 !important;
                    color: #374151 !important;
                    transition: color 0.2s ease !important;
                }

                .simbra-menu-<?php echo $unique_id; ?> > li > a:hover,
                .simbra-menu-<?php echo $unique_id; ?> > li.current-menu-item > a {
                    color: #e60000 !important;
                }

            <?php elseif ($menu_style === 'style-2'): ?>
                /* Style 2: Modern Underline Effect */
                .simbra-menu-<?php echo $unique_id; ?> { display: flex !important; flex-direction: row !important; align-items: center !important; gap: 2.5rem !important; list-style: none !important; margin: 0 !important; padding: 0 !important; }
                .simbra-menu-<?php echo $unique_id; ?> > li { display: inline-flex !important; align-items: center !important; height: 100% !important; position: relative !important; margin: 0 !important; padding: 0 !important; padding-bottom: 0.5rem !important; }
                .simbra-menu-<?php echo $unique_id; ?> > li > a { display: inline-flex !important; align-items: center !important; white-space: nowrap !important; padding: 0.5rem 0 !important; font-size: 0.95rem !important; font-weight: 500 !important; color: #374151 !important; position: relative !important; transition: color 0.3s ease !important; }
                .simbra-menu-<?php echo $unique_id; ?> > li > a::after { content: '' !important; position: absolute !important; bottom: 0 !important; left: 0 !important; width: 0 !important; height: 2px !important; background-color: #e60000 !important; transition: width 0.3s ease !important; }
                .simbra-menu-<?php echo $unique_id; ?> > li > a:hover::after, .simbra-menu-<?php echo $unique_id; ?> > li.current-menu-item > a::after { width: 100% !important; }
                .simbra-menu-<?php echo $unique_id; ?> > li > a:hover, .simbra-menu-<?php echo $unique_id; ?> > li.current-menu-item > a { color: #e60000 !important; }

            <?php else: ?>
                /* Fallback Basic */
                .simbra-menu-<?php echo $unique_id; ?> { display: flex; gap: 1rem; list-style: none; }
                .simbra-menu-<?php echo $unique_id; ?> a { text-decoration: none; color: inherit; font-weight: 500; }
                .simbra-menu-<?php echo $unique_id; ?> a:hover { color: #e60000; }
            <?php endif; ?>
        </style>

        <header class="site-header sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
            <div class="container mx-auto px-4 h-auto py-4 flex items-center justify-between">
                <!-- Logo -->
                <div class="logo flex-shrink-0">
                    <a href="<?php echo home_url(); ?>" class="flex flex-row items-center gap-3 group text-left">
                        <img src="<?php echo esc_url($settings['logo']['url']); ?>" alt="Logo" class="h-14 w-auto object-contain group-hover:opacity-90 transition">
                    </a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center space-x-8">
                    <?php
                    if (!empty($settings['menu_slug'])) {
                        wp_nav_menu([
                            'menu' => $settings['menu_slug'],
                            'menu_class' => 'simbra-menu-' . $unique_id,
                            'container' => false,
                        ]);
                    }
                    ?>
                </nav>

                <!-- CTA / Phone -->
                <div class="hidden md:flex items-center space-x-6">
                    <?php if ($settings['phone']): ?>
                        <a href="tel:<?php echo esc_attr($settings['phone']); ?>"
                            class="text-slate-700 font-bold hidden lg:flex items-center gap-2 hover:text-primary transition">
                            <span class="dashicons dashicons-phone"></span> <?php echo esc_html($settings['phone']); ?>
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo esc_url($settings['cta_link']['url']); ?>"
                        class="bg-simbra-red text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-red-500/30 hover:shadow-red-500/50 hover:-translate-y-0.5 transition-all duration-200">
                        <?php echo esc_html($settings['cta_text']); ?>
                    </a>
                </div>

                 <!-- Mobile Menu Button (Simplified for Widget) -->
                 <button class="md:hidden text-gray-800 focus:outline-none p-2 relative z-50">
                    ☰
                </button>
            </div>
        </header>
        <?php
    }
}
