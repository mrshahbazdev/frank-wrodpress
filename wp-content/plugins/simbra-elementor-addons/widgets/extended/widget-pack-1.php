<?php
if (!defined('ABSPATH')) {
    exit;
}

// 1. Emergency Stripe
class Simbra_Emergency_Stripe extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_emergency_stripe';
    }
    public function get_title()
    {
        return 'Simbra Emergency Stripe';
    }
    public function get_icon()
    {
        return 'eicon-alert';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function register_controls()
    {
        $this->start_controls_section('content', ['label' => 'Content']);
        $this->add_control('text', ['label' => 'Alert Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '24/7 Emergency Service: 0123-456-7890']);
        $this->end_controls_section();
    }
    protected function render()
    {
        echo '<div class="simbra-emergency-stripe">' . esc_html($this->get_settings('text')) . '</div>';
    }
}

// 2. Service Flip Card
class Simbra_Flip_Card extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_flip_card';
    }
    public function get_title()
    {
        return 'Simbra Flip Card';
    }
    public function get_icon()
    {
        return 'eicon-flip-box';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function register_controls()
    {
        $this->start_controls_section('content', ['label' => 'Content']);
        $this->add_control('front_title', ['label' => 'Front Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Service Name']);
        $this->add_control('back_desc', ['label' => 'Back Description', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Details here...']);
        $this->end_controls_section();
    }
    protected function render()
    {
        $s = $this->get_settings_for_display();
        ?>
        <div class="simbra-flip-card">
            <div class="simbra-flip-inner">
                <div class="simbra-flip-front">
                    <h3>
                        <?php echo esc_html($s['front_title']); ?>
                    </h3>
                </div>
                <div class="simbra-flip-back">
                    <p>
                        <?php echo esc_html($s['back_desc']); ?>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }
}

// 3. Pricing Table
class Simbra_Pricing_Table extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_pricing';
    }
    public function get_title()
    {
        return 'Simbra Pricing';
    }
    public function get_icon()
    {
        return 'eicon-price-table';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function register_controls()
    {
        // Static for MVP speed
    }
    protected function render()
    {
        ?>
        <div class="simbra-pricing-table">
            <div class="pricing-card">
                <h3>Basic</h3>
                <div class="price">€99/yr</div>
                <ul>
                    <li>Visual Inspection</li>
                    <li>Report</li>
                </ul>
                <button>Select</button>
            </div>
            <div class="pricing-card featured">
                <h3>Premium</h3>
                <div class="price">€199/yr</div>
                <ul>
                    <li>Full Maintenance</li>
                    <li>24/7 Support</li>
                    <li>Parts Included</li>
                </ul>
                <button>Select</button>
            </div>
        </div>
        <?php
    }
}

// 4. Lead Gen Form
class Simbra_Lead_Form extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_lead_form';
    }
    public function get_title()
    {
        return 'Simbra Lead Form';
    }
    public function get_icon()
    {
        return 'eicon-form-horizontal';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        ?>
        <form class="simbra-lead-form">
            <input type="text" placeholder="Name" required>
            <input type="tel" placeholder="Phone" required>
            <button type="submit">Request Callback</button>
        </form>
        <?php
    }
}

// 5. Brochure Download
class Simbra_Brochure extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_brochure';
    }
    public function get_title()
    {
        return 'Simbra Brochure';
    }
    public function get_icon()
    {
        return 'eicon-file-download';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        ?>
        <div class="simbra-brochure-card">
            <div class="icon">📄</div>
            <div class="info">
                <h4>Safety Guide.pdf</h4>
                <span>2.5 MB</span>
            </div>
            <button>Download</button>
        </div>
        <?php
    }
}
