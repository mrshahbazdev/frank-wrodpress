<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Simbra_Hero_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_hero';
    }

    public function get_title()
    {
        return esc_html__('Simbra Hero (StoryBrand)', 'simbra-addons');
    }

    public function get_icon()
    {
        return 'eicon-t-letter';
    }

    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'simbra-addons'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'problem_text',
            [
                'label' => esc_html__('The Problem (Headline)', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Confused about Fire Protection Laws?', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'solution_text',
            [
                'label' => esc_html__('The Solution (Subhead)', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('We handle everything from extinguishers to RWA so you stay compliant.', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'cta_text',
            [
                'label' => esc_html__('CTA Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Get Free Inspection', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'cta_link',
            [
                'label' => esc_html__('CTA Link', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'simbra-addons'),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $bg_image = \Simbra_Asset_Manager::get_image_url('hero-bg.png');
        ?>

        <div class="simbra-hero-container"
            style="background: linear-gradient(rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9)), url('<?php echo esc_url($bg_image); ?>'); background-size: cover; background-position: center;">
            <div class="simbra-hero-content">
                <h1 class="simbra-headline">
                    <?php echo $settings['problem_text']; ?>
                </h1>
                <p class="simbra-subhead">
                    <?php echo $settings['solution_text']; ?>
                </p>
                <a href="<?php echo $settings['cta_link']['url']; ?>" class="simbra-cta-btn">
                    <?php echo $settings['cta_text']; ?>
                </a>
            </div>
        </div>

        <?php
    }
}
