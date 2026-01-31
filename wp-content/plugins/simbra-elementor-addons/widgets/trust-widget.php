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

    protected function render()
    {
        ?>
        <div class="simbra-trust-bar">
            <span>Verified by:</span>
            <strong>TÜV Rheinland</strong>
            <strong>VdS</strong>
            <strong>BHE</strong>
            <span>30+ Years Experience</span>
        </div>
        <?php
    }
}
