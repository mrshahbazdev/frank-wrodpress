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
        return esc_html__('Simbra Master Header', 'simbra-addons');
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

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $logo = get_option('simbra_logo_url');
        $phone = get_option('simbra_phone');
        $company = get_option('simbra_company_name', 'Simbra');
        ?>
        <div class="simbra-header-wrapper">
            <div class="simbra-brand">
                <?php if ($logo): ?>
                    <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($company); ?>" class="simbra-logo-img">
                <?php else: ?>
                    <h2>
                        <?php echo esc_html($company); ?>
                    </h2>
                <?php endif; ?>
            </div>

            <nav class="simbra-nav">
                <?php
                if (!empty($settings['menu_slug'])) {
                    wp_nav_menu(['menu' => $settings['menu_slug'], 'container' => false, 'menu_class' => 'simbra-menu']);
                }
                ?>
            </nav>

            <div class="simbra-header-action">
                <?php if ($phone): ?>
                    <a href="tel:<?php echo esc_attr($phone); ?>" class="simbra-cta-btn small">
                        Call:
                        <?php echo esc_html($phone); ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="simbra-mobile-toggle" onclick="document.querySelector('.simbra-nav').classList.toggle('active')">
                ☰
            </div>
        </div>
        <?php
    }
}
