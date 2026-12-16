<?php
/*
Plugin Name:  Archived Exempt Indicators
Description:  Visual notices and text for embedding on California Digital Library web pages that highlight archived content no longer maintained.
Plugin URI:   https://github.com/cdlib/archived-exempt-indicators
Version:      0.2.0
*/

function add_archive_exempt_indicators_stylesheet() {
  $plugin_path = plugin_dir_path( __FILE__ ) . 'wordpress-plugin.php';

  if ( ! function_exists( 'get_plugin_data' ) ) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
  }

  $plugin_data = get_plugin_data( $plugin_path );
  $plugin_version = $plugin_data['Version'];

  wp_enqueue_style( 'archived-exempt-indicators', plugins_url( 'dist/css/archived-exempt-indicators.css', __FILE__ ), array(), $plugin_version );
}

add_action( 'wp_enqueue_scripts', 'add_archive_exempt_indicators_stylesheet' );
