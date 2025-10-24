<?php
/**
 * Plugin Name: TOIK Matches Proxy
 * Description: Server-side proxy + shortcodes for displaying upcoming and completed matches from the TournamentMatches API (avoids CORS). Use [toik_matches] and [toik_completed_matches].
 * Version: 1.1.1
 * Author: Bjørn + ChatGPT
 * License: GPLv2 or later
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) { exit; }

define('TOIK_MATCHES_PROXY_VERSION', '1.1.1');
define('TOIK_MATCHES_PROXY_DIR', plugin_dir_path(__FILE__));
define('TOIK_MATCHES_PROXY_URL', plugin_dir_url(__FILE__));

// Autoload includes
require_once TOIK_MATCHES_PROXY_DIR . 'includes/class-toik-rest.php';
require_once TOIK_MATCHES_PROXY_DIR . 'includes/class-toik-render.php';

/**
 * Bootstrap
 */
add_action('init', function () {
  // Register shortcodes
  add_shortcode('toik_matches', ['TOIK_Matches_Render', 'shortcode']);
  add_shortcode('toik_completed_matches', ['TOIK_Matches_Render', 'completed_shortcode']);
});

/**
 * Register REST routes
 */
add_action('rest_api_init', function () {
  (new TOIK_Matches_Rest())->register_routes();
});

/**
 * Enqueue frontend script + styles when shortcode is present
 */
add_action('wp_enqueue_scripts', function () {
  // The script is handle-registered; we'll enqueue it when shortcode runs to avoid global load.
  wp_register_script(
    'toik-matches-frontend',
    TOIK_MATCHES_PROXY_URL . 'assets/js/toik-matches.js',
    array(),
    TOIK_MATCHES_PROXY_VERSION,
    array('in_footer' => true)
  );
  wp_register_style(
    'toik-matches-style',
    TOIK_MATCHES_PROXY_URL . 'assets/css/toik-matches.css',
    array(),
    TOIK_MATCHES_PROXY_VERSION
  );
});
