<?php
define('WP_USE_THEMES', false);
require_once(__DIR__ . '/wp-load.php');

$logo_url = content_url() . '/plugins/simbra-elementor-addons/assets/images/simbra-logo-horizontal.png';
update_option('simbra_logo_url', $logo_url);
echo "Updated Logo URL to: " . $logo_url;
