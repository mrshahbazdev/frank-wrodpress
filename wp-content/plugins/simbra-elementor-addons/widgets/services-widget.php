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
        return esc_html__('Simbra Services Grid', 'simbra-addons');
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
        // Placeholder for dynamic controls if needed
    }

    protected function render()
    {
        $extinguisher_img = \Simbra_Asset_Manager::get_image_url('service-extinguisher.png');
        $alarm_img = \Simbra_Asset_Manager::get_image_url('service-alarm.png');

        $services = [
            ['image' => $extinguisher_img, 'icon' => '🔥', 'title' => 'Extinguishers', 'desc' => 'Maintenance & Refill'],
            ['image' => $alarm_img, 'icon' => '💨', 'title' => 'RWA Systems', 'desc' => 'Smoke Extraction'],
            ['image' => null, 'icon' => '🚪', 'title' => 'Fire Doors', 'desc' => 'Inspection & Repair'],
            ['image' => null, 'icon' => '🚧', 'title' => 'Gates', 'desc' => 'Safety Checks'],
        ];
        ?>
        <div class="simbra-services-grid">
            <?php foreach ($services as $s): ?>
                <div class="simbra-service-card" style="padding: 0; overflow: hidden;">
                    <?php if ($s['image']): ?>
                        <div
                            style="height: 150px; background-image: url('<?php echo esc_url($s['image']); ?>'); background-size: cover; background-position: center;">
                        </div>
                    <?php else: ?>
                        <div
                            style="height: 150px; background: #f8fafc; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            <?php echo $s['icon']; ?>
                        </div>
                    <?php endif; ?>

                    <div style="padding: 20px;">
                        <h3 style="margin-top: 0;"><?php echo $s['title']; ?></h3>
                        <p style="margin-bottom: 0;"><?php echo $s['desc']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
