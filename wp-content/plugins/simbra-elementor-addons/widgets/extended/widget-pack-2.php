<?php
if (!defined('ABSPATH')) {
    exit;
}

// 6. Team Member
class Simbra_Team_Member extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_team';
    }
    public function get_title()
    {
        return 'Simbra Team Member';
    }
    public function get_icon()
    {
        return 'eicon-person';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function register_controls()
    {
        $this->start_controls_section('content', ['label' => 'Content']);
        $this->add_control('name', ['label' => 'Name', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'John Doe']);
        $this->add_control('role', ['label' => 'Role', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Expert']);
        $this->end_controls_section();
    }
    protected function render()
    {
        $default_image = \Simbra_Asset_Manager::get_image_url('team-expert.png');
        ?>
        <div class="simbra-team-card">
            <div class="member-image"
                style="background-image: url('<?php echo esc_url($default_image); ?>'); height: 300px; background-size: cover; background-position: center; border-radius: 12px 12px 0 0;">
            </div>
            <div class="member-info"
                style="padding: 20px; background: #fff; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 12px 12px; text-align: center;">
                <h3 style="margin: 0; color: #1e293b; font-size: 1.25rem;"><?php echo esc_html($this->get_settings('name')); ?>
                </h3>
                <p style="margin: 5px 0 0; color: #64748b; font-size: 0.9rem;">
                    <?php echo esc_html($this->get_settings('role')); ?></p>
            </div>
        </div>
        <?php
    }
}

// 7. Testimonial Carousel
/*
class Simbra_Testimonials extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_testimonials';
    }
    public function get_title()
    {
        return 'Simbra Testimonials';
    }
    public function get_icon()
    {
        return 'eicon-testimonial-carousel';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        ?>
        <div class="simbra-testimonial-carousel">
            <div class="slide">"Excellent Service!" - A. Müller</div>
            <div class="slide">"Very Professional." - B. Schmitz</div>
            <div class="slide">"Highly Recommended." - C. Weber</div>
        </div>
        <?php
    }
}
*/

// 8. Stats Counter
class Simbra_Stats extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_stats';
    }
    public function get_title()
    {
        return 'Simbra Stats';
    }
    public function get_icon()
    {
        return 'eicon-counter';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        ?>
        <div class="simbra-stat-box">
            <div class="number">30+</div>
            <div class="label">Years Experience</div>
        </div>
        <?php
    }
}

// 9. Partner Logos
class Simbra_Partners extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_partners';
    }
    public function get_title()
    {
        return 'Simbra Partners';
    }
    public function get_icon()
    {
        return 'eicon-gallery-grid';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        ?>
        <div class="simbra-partner-grid">
            <div>Logo 1</div>
            <div>Logo 2</div>
            <div>Logo 3</div>
            <div>Logo 4</div>
        </div>
        <?php
    }
}

// 10. Job Listing
class Simbra_Jobs extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_jobs';
    }
    public function get_title()
    {
        return 'Simbra Job Listing';
    }
    public function get_icon()
    {
        return 'eicon-briefcase';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        ?>
        <div class="simbra-job-card">
            <h4>Fire Protection Technician</h4>
            <p>Full-time • Solingen</p>
            <button>Apply Now</button>
        </div>
        <?php
    }
}
