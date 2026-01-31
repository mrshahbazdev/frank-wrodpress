<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_Trust_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_trust';
    }
    public function get_title()
    {
        return esc_html__('Simbra Trust Bar', 'simbra-addons');
    }
    public function get_icon()
    {
        return 'eicon-star';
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

        $repeater = new \Elementor\Repeater();
        $repeater->add_control(
            'icon',
            [
                'label' => esc_html__('Icon (Emoji)', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '⭐',
            ]
        );
        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Title',
            ]
        );
        $repeater->add_control(
            'subtitle',
            [
                'label' => esc_html__('Subtitle', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Subtitle',
            ]
        );

        $this->add_control(
            'items',
            [
                'label' => esc_html__('Trust Items', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['icon' => '⭐', 'title' => 'DIN 14675', 'subtitle' => 'Zertifiziert'],
                    ['icon' => '🕒', 'title' => '24/7', 'subtitle' => 'Notdienst'],
                    ['icon' => '🛡', 'title' => 'ISO 9001', 'subtitle' => 'Qualitätsstandard'],
                    ['icon' => '🤝', 'title' => 'VdS', 'subtitle' => 'Offizieller Partner'],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="container mx-auto px-4 -mt-8 md:-mt-16 relative z-20">
            <div
                class="bg-white shadow-xl rounded-2xl p-6 md:p-8 grid grid-cols-2 lg:grid-cols-4 gap-6 text-center border-b-4 border-simbra-red items-start">
                <?php foreach ($settings['items'] as $item): ?>
                    <div class="flex flex-col items-center h-full justify-start">
                        <span class="text-3xl mb-2">
                            <?php echo esc_html($item['icon']); ?>
                        </span>
                        <span class="font-bold text-simbra-navy text-lg leading-tight">
                            <?php echo esc_html($item['title']); ?>
                        </span>
                        <span class="text-xs uppercase text-gray-400 mt-1">
                            <?php echo esc_html($item['subtitle']); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}
