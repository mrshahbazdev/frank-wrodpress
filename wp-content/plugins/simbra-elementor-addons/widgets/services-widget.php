<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_Services_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_services';
    }
    public function get_title()
    {
        return esc_html__('Simbra Services', 'simbra-addons');
    }
    public function get_icon()
    {
        return 'eicon-gallery-grid';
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
                'default' => 'Unsere Expertise',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Komplette Brandschutzlösungen',
            ]
        );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control(
            'service_icon',
            [
                'label' => esc_html__('Icon (Emoji)', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '🔥',
            ]
        );
        $repeater->add_control(
            'service_title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Service Name',
            ]
        );
        $repeater->add_control(
            'service_desc',
            [
                'label' => esc_html__('Description', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Service description.',
            ]
        );
        $repeater->add_control(
            'service_image',
            [
                'label' => esc_html__('Image', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $repeater->add_control(
            'service_link',
            [
                'label' => esc_html__('Link', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '#'],
            ]
        );

        $this->add_control(
            'services',
            [
                'label' => esc_html__('Services List', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['service_icon' => '🔥', 'service_title' => 'Feuerlöscher', 'service_desc' => 'Installation, Wartung und Prüfung.'],
                    ['service_icon' => '☁', 'service_title' => 'RWA-Anlagen', 'service_desc' => 'Rauch- und Wärmeabzugsanlagen Planung.'],
                    ['service_icon' => '🛡', 'service_title' => 'Brandschutztüren', 'service_desc' => 'Prüfung und Wartung von Türen.'],
                ],
            ]
        );

        $this->add_control(
            'more_link_text',
            [
                'label' => esc_html__('More Link Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Alle Leistungen ansehen →',
            ]
        );
        $this->add_control(
            'more_link_url',
            [
                'label' => esc_html__('More Link URL', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '#'],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="py-24 bg-surface">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2">
                        <?php echo esc_html($settings['subtitle']); ?>
                    </h3>
                    <h2 class="text-3xl md:text-5xl font-bold text-simbra-navy break-words hyphens-auto">
                        <?php echo esc_html($settings['title']); ?>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php foreach ($settings['services'] as $service): ?>
                        <div
                            class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden flex flex-col h-full group hover:-translate-y-1">
                            <div class="h-64 bg-cover bg-center shrink-0"
                                style="background-image: url('<?php echo esc_url($service['service_image']['url']); ?>')"></div>
                            <div class="p-8 flex-1 flex flex-col relative">
                                <div
                                    class="absolute -top-10 right-8 bg-simbra-red text-white w-14 h-14 flex items-center justify-center rounded-xl text-2xl shadow-lg border-4 border-white">
                                    <?php echo esc_html($service['service_icon']); ?>
                                </div>
                                <h3 class="text-2xl font-bold mb-4 text-simbra-navy mt-2">
                                    <?php echo esc_html($service['service_title']); ?>
                                </h3>
                                <p class="text-gray-500 mb-6 flex-grow">
                                    <?php echo esc_html($service['service_desc']); ?>
                                </p>
                                <a href="<?php echo esc_url($service['service_link']['url']); ?>" class="mt-auto text-simbra-red font-bold
                                hover:underline">Mehr erfahren →</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-12">
                    <a href="<?php echo esc_url($settings['more_link_url']['url']); ?>"
                        class="text-simbra-navy font-bold text-lg hover:text-simbra-red transition">
                        <?php echo esc_html($settings['more_link_text']); ?>
                    </a>
                </div>
            </div>
        </section>
        <?php
    }
}
