<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_Process_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_process';
    }
    public function get_title()
    {
        return esc_html__('Simbra Process', 'simbra-addons');
    }
    public function get_icon()
    {
        return 'eicon-history';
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
            'subtitle',
            [
                'label' => esc_html__('Subtitle', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Ihr Weg zur Sicherheit',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Einfach. Transparent. Zertifiziert.',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'step_number',
            [
                'label' => esc_html__('Step Number', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '1',
            ]
        );
        $repeater->add_control(
            'step_title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Kontakt',
            ]
        );
        $repeater->add_control(
            'step_desc',
            [
                'label' => esc_html__('Description', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Sie kontaktieren uns per Telefon oder Formular.',
            ]
        );

        $this->add_control(
            'steps',
            [
                'label' => esc_html__('Process Steps', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['step_number' => '1', 'step_title' => 'Kontakt', 'step_desc' => 'Sie kontaktieren uns per Telefon oder Formular.'],
                    ['step_number' => '2', 'step_title' => 'Analyse', 'step_desc' => 'Wir analysieren Ihren Bedarf vor Ort.'],
                    ['step_number' => '3', 'step_title' => 'Umsetzung', 'step_desc' => 'Fachgerechte Installation und Dokumentation.'],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="py-24 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2">
                        <?php echo esc_html($settings['subtitle']); ?>
                    </h3>
                    <h2 class="text-3xl md:text-5xl font-bold text-simbra-navy">
                        <?php echo esc_html($settings['title']); ?>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                    <!-- Connector Line (Desktop) -->
                    <div class="hidden md:block absolute top-12 left-1/6 right-1/6 h-1 bg-gray-100 -z-0 w-2/3 mx-auto"></div>

                    <?php foreach ($settings['steps'] as $index => $step): ?>
                        <div class="relative z-10 flex flex-col items-center text-center group">
                            <div
                                class="w-24 h-24 bg-white border-4 border-simbra-red rounded-full flex items-center justify-center text-3xl font-bold text-simbra-red shadow-lg mb-6 group-hover:scale-110 transition duration-300">
                                <?php echo esc_html($step['step_number']); ?>
                            </div>
                            <h3 class="text-2xl font-bold text-simbra-navy mb-4">
                                <?php echo esc_html($step['step_title']); ?>
                            </h3>
                            <p class="text-gray-500 max-w-xs leading-relaxed">
                                <?php echo esc_html($step['step_desc']); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
