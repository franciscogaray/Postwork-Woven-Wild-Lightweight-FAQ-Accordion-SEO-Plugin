<?php
/**
 * Plugin Name: Woven & Wild: Lightweight FAQ
 * Description: A high-performance, SEO-optimized accordion plugin for handcrafted pet gear specs.
 * Version: 1.0.0
 * Author: Francisco Garay
 * Author URI: https://franciscogaray.me
 */

if (!defined('ABSPATH')) exit;

// Define Constants
define('WW_FAQ_PATH', plugin_dir_path(__FILE__));
define('WW_FAQ_URL', plugin_dir_url(__FILE__));

// Load Includes
require_once WW_FAQ_PATH . 'includes/class-shortcodes.php';
require_once WW_FAQ_PATH . 'includes/class-seo-schema.php';
require_once WW_FAQ_PATH . 'includes/class-settings.php';

// Enqueue Assets
function ww_faq_assets() {
    wp_enqueue_style('ww-faq-css', WW_FAQ_URL . 'assets/style.css');
    wp_enqueue_script('ww-faq-js', WW_FAQ_URL . 'assets/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'ww_faq_assets');