<?php
if (!defined('ABSPATH')) {
    exit;
}

class Simbra_FAQ_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'simbra_faq';
    }
    public function get_title()
    {
        return esc_html__('Simbra FAQ (Auto Schema)', 'simbra-addons');
    }
    public function get_icon()
    {
        return 'eicon-help-o';
    }
    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'content_section',
            ['label' => esc_html__('Questions', 'simbra-addons'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]
        );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control(
            'question',
            ['label' => 'Question', 'type' => \Elementor\Controls_Manager::TEXT]
        );
        $repeater->add_control(
            'answer',
            ['label' => 'Answer', 'type' => \Elementor\Controls_Manager::TEXTAREA]
        );

        $this->add_control(
            'faqs',
            [
                'label' => 'FAQ Items',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [['question' => 'Q1', 'answer' => 'A1']],
                'title_field' => '{{{ question }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $schema_list = [];
        ?>
        <div class="simbra-faq-container">
            <?php foreach ($settings['faqs'] as $index => $item): ?>
                <details class="simbra-faq-item">
                    <summary>
                        <?php echo esc_html($item['question']); ?>
                    </summary>
                    <p>
                        <?php echo esc_html($item['answer']); ?>
                    </p>
                </details>
                <?php
                $schema_list[] = [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['answer']
                    ]
                ];
                ?>
            <?php endforeach; ?>
        </div>

        <!-- Auto-Inject API Schema for this widget -->
        <script type="application/ld+json">
                {
                    "@context": "https://schema.org",
                    "@type": "FAQPage",
                    "mainEntity": <?php echo json_encode($schema_list); ?>
                }
                </script>
        <?php
    }
}
