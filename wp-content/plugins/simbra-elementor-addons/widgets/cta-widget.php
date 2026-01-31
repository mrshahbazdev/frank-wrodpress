<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_CTA_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_cta';
    }

    public function get_title()
    {
        return esc_html__('Simbra CTA', 'simbra-addons');
    }

    public function get_icon()
    {
        return 'eicon-call-to-action';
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

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Bereit, Ihr Unternehmen zu sichern?',
            ]
        );

        $this->add_control(
            'text',
            [
                'label' => esc_html__('Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Schließen Sie sich 500+ deutschen Unternehmen an, die Simbra Brandschutz vertrauen.',
            ]
        );

        $this->add_control(
            'btn_text',
            [
                'label' => esc_html__('Button Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Kostenloses Audit buchen',
            ]
        );

        $this->add_control(
            'btn_link',
            [
                'label' => esc_html__('Button Link', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://your-link.com',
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
        ?>
        <section class="py-24 bg-simbra-navy text-white text-center">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl md:text-5xl font-bold mb-6">
                    <?php echo esc_html($settings['title']); ?>
                </h2>
                <p class="text-gray-300 mb-10 text-lg max-w-2xl mx-auto">
                    <?php echo esc_html($settings['text']); ?>
                </p>
                <a href="<?php echo esc_url($settings['btn_link']['url']); ?>"
                    class="inline-block bg-simbra-red text-white px-12 py-4 rounded-full font-bold text-xl hover:bg-white hover:text-simbra-navy transition shadow-2xl">
                    <?php echo esc_html($settings['btn_text']); ?>
                </a>
            </div>
        </section>
        <?php
    }
}
