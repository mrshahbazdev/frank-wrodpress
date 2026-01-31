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
        return esc_html__('Simbra Hero', 'simbra-addons');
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
            'hero_bg',
            [
                'label' => esc_html__('Background Image', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'hero_title',
            [
                'label' => esc_html__('Main Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Zertifizierter Brandschutz', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'hero_tagline',
            [
                'label' => esc_html__('Tagline', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Vorbeugender Brandschutz für Immobilienverantwortliche: modern-digital-rechtssicher', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'hero_subtitle',
            [
                'label' => esc_html__('Sub Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Ihr Partner für DIN 14675 zertifizierte Brandmeldeanlagen, Rauchabzug und kompetente Sicherheitsberatung in Deutschland.', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'btn_1_text',
            [
                'label' => esc_html__('Button 1 Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Angebot anfordern', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'btn_1_link',
            [
                'label' => esc_html__('Button 1 Link', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '#'],
            ]
        );

        $this->add_control(
            'btn_2_text',
            [
                'label' => esc_html__('Button 2 Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Dienstleistungen', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'btn_2_link',
            [
                'label' => esc_html__('Button 2 Link', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '#'],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $bg_image = $settings['hero_bg']['url'];
        ?>

        <section class="simbra-hero relative overflow-hidden h-screen max-h-[800px] flex items-center"
            style="background: linear-gradient(rgba(2,6,23,0.85), rgba(2,6,23,0.9)), url('<?php echo esc_url($bg_image); ?>') center/cover fixed;">
            <div class="container mx-auto px-4 relative z-10 text-center">
                <h1
                    class="text-4xl md:text-6xl font-extrabold mb-6 text-white leading-tight drop-shadow-lg break-words hyphens-auto">
                    <?php echo $settings['hero_title']; ?> <br>
                    <span class="text-simbra-red">Simbra Brandschutz</span>
                </h1>
                <p class="text-xl md:text-3xl text-white font-medium mb-6 max-w-4xl mx-auto drop-shadow-md">
                    <?php echo esc_html($settings['hero_tagline']); ?>
                </p>
                <p class="text-lg md:text-2xl text-gray-200 mb-10 max-w-3xl mx-auto leading-relaxed font-light">
                    <?php echo esc_html($settings['hero_subtitle']); ?>
                </p>
                <div class="flex flex-col md:flex-row gap-6 justify-center items-center">
                    <a href="<?php echo esc_url($settings['btn_1_link']['url']); ?>" class="bg-simbra-red text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white
                    hover:text-simbra-red transition duration-300 shadow-xl">
                        <?php echo esc_html($settings['btn_1_text']); ?>
                    </a>
                    <a href="<?php echo esc_url($settings['btn_2_link']['url']); ?>"
                        class="px-10 py-4 rounded-full border-2 border-white text-white font-bold hover:bg-white hover:text-simbra-navy transition duration-300 text-lg">
                        <?php echo esc_html($settings['btn_2_text']); ?>
                    </a>
                </div>
            </div>

            <!-- Bottom Curve -->
            <div class="absolute bottom-0 left-0 w-full h-20 bg-surface rounded-t-[50%] scale-x-110"></div>
        </section>

        <?php
    }
}
