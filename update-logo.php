<?php
if (!defined('ABSPATH')) {
    require_once('wp-load.php');
}
$logo_url = content_url() . '/plugins/simbra-elementor-addons/assets/images/simbra-logo.png';
update_option('simbra_logo_url', $logo_url);
echo "Updated Logo URL to: " . $logo_url;
