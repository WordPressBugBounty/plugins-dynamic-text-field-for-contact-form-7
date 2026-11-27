<?php
/**
* Plugin Name: Dynamic text field for contact form 7
* Description: This plugin allows Dynamic text and field for contact form 7
* Version: 1.1
* Copyright: 2023
* Requires Plugins: contact-form-7
* License: GPLv2 or later
* License URI: http://www.gnu.org/licenses/gpl-2.0.html
* Text Domain: dynamic-text-field-for-contact-form-7
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// define for base name
if (! defined('DYFCF7_BASE_NAME')) {
  define('DYFCF7_BASE_NAME', plugin_basename( __FILE__ ));
}

/* all Included file  */
include_once(plugin_dir_path(__FILE__) . 'main/backend/DYFCF7_frontend.php');
include_once(plugin_dir_path(__FILE__) . 'main/resources/DYFCF7-installation-require.php');

add_filter( 'plugin_row_meta', function($links_array, $plugin_file_name, $plugin_data, $status) {
  if ($plugin_file_name !== plugin_basename(__FILE__)) {
    return $links_array;
  }

  $links_array[] = '<a href="https://www.plugin999.com/support/">' . esc_html__( 'Support', 'dynamic-text-field-for-contact-form-7' ) . '</a>';
  $links_array[] = '<a href="https://wordpress.org/support/plugin/dynamic-text-field-for-contact-form-7/reviews/">' . esc_html__( 'Rate the plugin ★★★★★', 'dynamic-text-field-for-contact-form-7' ) . '</a>';

  return $links_array;
}, 10, 4 );
