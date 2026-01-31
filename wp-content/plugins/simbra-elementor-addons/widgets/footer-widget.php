<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_Footer_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_footer';
    }

    public function get_title()
    {
        return esc_html__('Simbra Footer', 'simbra-addons');
    }

    public function get_icon()
    {
        return 'eicon-footer';
    }

    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'columns_section',
            ['label' => esc_html__('Columns', 'simbra-addons'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]
        );

        $this->add_control(
            'col_1_content',
            [
                'label' => esc_html__('Column 1 Content', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => '<h3>Simbra Brandschutz</h3><p>Your trusted partner.</p>',
            ]
        );

        $this->add_control(
            'col_2_content',
            [
                'label' => esc_html__('Column 2 Content', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => '<h4>Services</h4><ul><li><a href="#">Fire Protection</a></li><li><a href="#">Safety</a></li></ul>',
            ]
        );

        $this->add_control(
            'col_3_content',
            [
                'label' => esc_html__('Column 3 Content', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => '<h4>Contact</h4><p>Address: ...</p>',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'copyright_section',
            ['label' => esc_html__('Copyright & Bottom Bar', 'simbra-addons'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]
        );

        $this->add_control(
            'copyright_text',
            [
                'label' => esc_html__('Copyright Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '&copy; 2024 Simbra. All rights reserved.',
            ]
        );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control(
            'link_text',
            [
                'label' => esc_html__('Link Text', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Privacy Policy',
            ]
        );
        $repeater->add_control(
            'link_url',
            [
                'label' => esc_html__('Link URL', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '#'],
            ]
        );

        $this->add_control(
            'bottom_links',
            [
                'label' => esc_html__('Bottom Links', 'simbra-addons'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['link_text' => 'Privacy Policy'],
                    ['link_text' => 'Imprint'],
                    ['link_text' => 'Terms'],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        ?>
        <footer class="site-footer bg-slate-900 text-white pt-16 pb-8 mt-auto border-t-4 border-primary">
            <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">

                <!-- Col 1 -->
                <div class="footer-col">
                    <?php echo $settings['col_1_content']; ?>
                </div>

                <!-- Col 2 -->
                <div class="footer-col">
                    <?php echo $settings['col_2_content']; ?>
                </div>

                <!-- Col 3 -->
                <div class="footer-col">
                    <?php echo $settings['col_3_content']; ?>
                </div>

            </div>

            <div class="border-t border-slate-800 pt-8 text-center text-slate-500 text-xs">
                <div class="flex flex-col md:flex-row justify-between items-center container mx-auto px-4">
                    <p>
                        <?php echo esc_html($settings['copyright_text']); ?>
                    </p>
                    <div class="space-x-4 mt-4 md:mt-0">
                        <?php foreach ($settings['bottom_links'] as $link): ?>
                            <a href="<?php echo esc_url($link['link_url']['url']); ?>" class="hover:text-white transition">
                                <?php echo esc_html($link['link_text']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </footer>
        <?php
    }
}
