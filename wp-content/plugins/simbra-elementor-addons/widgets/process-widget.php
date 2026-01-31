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
        return esc_html__('Simbra Process (Steps)', 'simbra-addons');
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
        // Static for MVP flexibility in design, or could be dynamic
    }

    protected function render()
    {
        ?>
        <div class="simbra-process-flow">
            <div class="simbra-step">
                <div class="step-num">1</div>
                <h4>Contact</h4>
                <p>Call us or book online.</p>
            </div>
            <div class="simbra-arrow">→</div>
            <div class="simbra-step">
                <div class="step-num">2</div>
                <h4>Inspection</h4>
                <p>We check your property.</p>
            </div>
            <div class="simbra-arrow">→</div>
            <div class="simbra-step">
                <div class="step-num">3</div>
                <h4>Safe</h4>
                <p>You are compliant & safe.</p>
            </div>
        </div>
        <?php
    }
}
