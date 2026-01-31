<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Simbra_Testimonials_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_testimonials';
    }

    public function get_title()
    {
        return esc_html__('Simbra Testimonials', 'simbra-addons');
    }

    public function get_icon()
    {
        return 'eicon-testimonial-carousel';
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
                'label' => esc_html__('Section Content', 'simbra-addons'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_subtitle',
            [
                'label' => esc_html__('Subtitle', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Erfolgsgeschichten', 'simbra-addons'),
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => esc_html__('Title', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Vertraut von Branchenführern', 'simbra-addons'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'testimonial_text',
            [
                'label' => esc_html__('Testimonial Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Testimonial content here.', 'simbra-addons'),
            ]
        );

        $repeater->add_control(
            'testimonial_name',
            [
                'label' => esc_html__('Name', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('John Doe', 'simbra-addons'),
            ]
        );

        $repeater->add_control(
            'testimonial_role',
            [
                'label' => esc_html__('Role/Location', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Manager, Berlin', 'simbra-addons'),
            ]
        );

        $repeater->add_control(
            'testimonial_image',
            [
                'label' => esc_html__('Image (Optional)', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::MEDIA,
            ]
        );

        $repeater->add_control(
            'testimonial_initials',
            [
                'label' => esc_html__('Initials (Fallback if no image)', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'JD',
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'label' => esc_html__('Testimonials List', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'testimonial_text' => 'Simbra hat unsere gesamte Brandschutzzertifizierung für das Lager übernommen. Professionell, schnell und hat die gesamte Bürokratie mit der Stadt erledigt. Sehr empfehlenswert.',
                        'testimonial_name' => 'Michael Jaeger',
                        'testimonial_role' => 'Logistikleiter, Hamburg',
                        'testimonial_initials' => 'MJ',
                    ],
                    [
                        'testimonial_text' => 'Schnelle Reaktion, als unser Alarmsystem eine Störung hatte. Der Techniker war innerhalb von 2 Stunden da. Exzellenter 24/7 Service.',
                        'testimonial_name' => 'Sarah Krause',
                        'testimonial_role' => 'Immobilienverwalterin, Solingen',
                        'testimonial_initials' => 'SK',
                    ],
                ],
                'title_field' => '{{{ testimonial_name }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="py-24 bg-white relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-red-50 rounded-full opacity-50 blur-3xl"></div>
            <div class="container mx-auto px-4 relative z-10">
                <div class="text-center mb-16">
                    <h3 class="text-simbra-red font-bold uppercase tracking-widest text-sm mb-2">
                        <?php echo esc_html($settings['section_subtitle']); ?>
                    </h3>
                    <h2 class="text-4xl font-bold text-simbra-navy">
                        <?php echo esc_html($settings['section_title']); ?>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php foreach ($settings['testimonials'] as $item): ?>
                        <div class="bg-surface p-8 rounded-3xl relative">
                            <div class="text-simbra-red text-6xl font-serif absolute top-4 left-6 opacity-20">"</div>
                            <div class="text-gray-600 italic mb-6 relative z-10 text-lg">
                                <?php echo esc_html($item['testimonial_text']); ?>
                            </div>
                            <div class="flex items-center gap-4">
                                <?php if (!empty($item['testimonial_image']['url'])): ?>
                                    <div class="w-12 h-12 rounded-full overflow-hidden">
                                        <img src="<?php echo esc_url($item['testimonial_image']['url']); ?>"
                                            alt="<?php echo esc_attr($item['testimonial_name']); ?>" class="w-full h-full object-cover">
                                    </div>
                                <?php else: ?>
                                    <div
                                        class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center font-bold text-white">
                                        <?php echo esc_html($item['testimonial_initials']); ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h4 class="font-bold text-simbra-navy">
                                        <?php echo esc_html($item['testimonial_name']); ?>
                                    </h4>
                                    <p class="text-xs text-gray-500 uppercase">
                                        <?php echo esc_html($item['testimonial_role']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
