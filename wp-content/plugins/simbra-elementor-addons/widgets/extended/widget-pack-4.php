<?php
if (!defined('ABSPATH')) {
    exit;
}

// 16. Privacy Map
class Simbra_Map extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_map';
    }
    public function get_title()
    {
        return 'Simbra Privacy Map';
    }
    public function get_icon()
    {
        return 'eicon-google-maps';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        echo '<div class="simbra-map-placeholder">Click to load Map (GDPR Safe)</div>';
    }
}

// 17. Regulatory Alert Box
class Simbra_Alert extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_alert';
    }
    public function get_title()
    {
        return 'Simbra Alert';
    }
    public function get_icon()
    {
        return 'eicon-alert';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        echo '<div class="simbra-alert-box">⚠️ New Fire Safety Regulation Update 2024</div>';
    }
}

// 18. Legal Text Block
class Simbra_Legal_Text extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_legal';
    }
    public function get_title()
    {
        return 'Simbra Legal Text';
    }
    public function get_icon()
    {
        return 'eicon-text-area';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        echo '<small class="simbra-legal">Disclaimer: Information provided is for general guidance.</small>';
    }
}

// 19. Recent Blog Grid
class Simbra_Blog_Grid extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_blog';
    }
    public function get_title()
    {
        return 'Simbra Blog Grid';
    }
    public function get_icon()
    {
        return 'eicon-post-list';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        echo '<div class="simbra-blog-grid"><div>Post 1</div><div>Post 2</div><div>Post 3</div></div>';
    }
}

// 20. Video Popup
class Simbra_Video_Popup extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'simbra_video';
    }
    public function get_title()
    {
        return 'Simbra Video Popup';
    }
    public function get_icon()
    {
        return 'eicon-video-camera';
    }
    public function get_categories()
    {
        return ['simbra-extended'];
    }
    protected function render()
    {
        echo '<div class="simbra-video-trigger">▶️ Watch Video</div>';
    }
}
