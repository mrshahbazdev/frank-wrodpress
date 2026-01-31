<?php
/**
 * Plugin Name: AI Knowledge Base
 * Description: Train an AI with your PDF/CSV/Text files and let users chat with it.
 * Version: 1.0.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

define('AIKB_PATH', plugin_dir_path(__FILE__));
define('AIKB_URL', plugin_dir_url(__FILE__));

// Includes
require_once AIKB_PATH . 'includes/openai-handler.php';
require_once AIKB_PATH . 'admin/settings.php';
require_once AIKB_PATH . 'admin/logs.php'; // Logs viewer
require_once AIKB_PATH . 'public/chat-widget.php';

// Activation: Create DB Table
register_activation_hook(__FILE__, 'aikb_create_db_table');
function aikb_create_db_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'aikb_chat_logs';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		timestamp datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
		user_email varchar(100) DEFAULT '' NOT NULL,
		sender varchar(20) DEFAULT '' NOT NULL,
		message text NOT NULL,
		PRIMARY KEY  (id)
	) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Enqueue Scripts
function aikb_enqueue_scripts()
{
    wp_enqueue_script('aikb-chat', AIKB_URL . 'assets/js/chat.js', array('jquery'), '1.0.0', true);
    wp_localize_script(
        'aikb-chat',
        'aikb_data',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('aikb_nonce'),
        )
    );
    wp_enqueue_style('aikb-style', AIKB_URL . 'assets/css/chat.css', array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'aikb_enqueue_scripts');
