<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Simbra_Asset_Manager
{

    public static function get_image_url($name)
    {
        // Base URL for plugin images
        $base_url = plugin_dir_url(dirname(__FILE__)) . 'assets/images/';

        // Return the full URL
        return $base_url . $name;
    }

}
