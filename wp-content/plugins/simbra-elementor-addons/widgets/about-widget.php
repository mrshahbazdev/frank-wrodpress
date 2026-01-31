<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_About_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_about';
    }

    public function get_title()
    {
        return esc_html__('Simbra About', 'simbra-addons');
    }

    public function get_icon()
    {
        return 'eicon-info-box';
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
            'image',
            [
                'label' => esc_html__('Main Image', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'quote_text',
            [
                'label' => esc_html__('Quote Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Sicherheit ist kein Haken auf einer Liste. Es ist unser Versprechen.',
            ]
        );

        $this->add_control(
            'quote_author',
            [
                'label' => esc_html__('Quote Author', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Leitender Techniker',
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label' => esc_html__('Subtitle', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Warum Simbra?',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Wir schützen Leben & Werte mit Präzision.',
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Brandschutzvorschriften in Deutschland sind komplex. Simbra Brandschutz vereinfacht die Einhaltung bei maximaler Sicherheit.',
            ]
        );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control(
            'feature_icon',
            [
                'label' => esc_html__('Icon (Emoji or Class)', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '📄',
            ]
        );
        $repeater->add_control(
            'feature_title',
            [
                'label' => esc_html__('Feature Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Feature Title',
            ]
        );
        $repeater->add_control(
            'feature_desc',
            [
                'label' => esc_html__('Feature Description', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Feature description goes here.',
            ]
        );

        $this->add_control(
            'features',
            [
                'label' => esc_html__('Features List', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['feature_icon' => '📄', 'feature_title' => 'Bürokratie erledigt', 'feature_desc' => 'Wir kümmern uns um die gesamte Dokumentation und Kommunikation mit den Behörden.'],
                    ['feature_icon' => '⚡', 'feature_title' => 'Schnelle Reaktion', 'feature_desc' => 'Techniker im Notfall innerhalb von 24 Stunden verfügbar.'],
                    ['feature_icon' => '🎓', 'feature_title' => 'Experten-Schulung', 'feature_desc' => 'Wir reparieren nicht nur Geräte; wir schulen Ihr Personal im Umgang damit.'],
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
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    <div class="lg:w-1/2 relative">
                        <img src="<?php echo esc_url($settings['image']['url']); ?>" alt="Simbra Technician" width="600"
                            height="800"
                            class="rounded-3xl shadow-2xl relative z-10 w-full transform group-hover:scale-[1.02] transition duration-700">
                        <?php if ($settings['quote_text']): ?>
                            <div class="absolute -bottom-8 -right-8 bg-white p-6 rounded-2xl shadow-xl z-20 max-w-xs border-l-4
                            border-simbra-red hidden md:block animate-slide-up">
                                <p class="text-gray-800 font-bold italic">"
                                    <?php echo esc_html($settings['quote_text']); ?>"
                                </p>
                                <p class="text-sm text-gray-500 mt-2">-
                                    <?php echo esc_html($settings['quote_author']); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="lg:w-1/2">
                        <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2">
                            <?php echo esc_html($settings['subtitle']); ?>
                        </h3>
                        <h2 class="text-4xl font-bold text-simbra-navy mb-6">
                            <?php echo esc_html($settings['title']); ?>
                        </h2>
                        <p class="text-gray-500 text-lg mb-8">
                            <?php echo esc_html($settings['description']); ?>
                        </p>

                        <ul class="space-y-6">
                            <?php foreach ($settings['features'] as $feature): ?>
                                <li class="flex gap-4">
                                    <span
                                        class="bg-red-50 text-simbra-red p-3 rounded-lg h-12 w-12 flex items-center justify-center text-xl">
                                        <?php echo esc_html($feature['feature_icon']); ?>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-simbra-navy text-lg">
                                            <?php echo esc_html($feature['feature_title']); ?>
                                        </h4>
                                        <p class="text-gray-500 text-sm">
                                            <?php echo esc_html($feature['feature_desc']); ?>
                                        </p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
