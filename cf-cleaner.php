<?php
/*
  Plugin Name: Custom Fields Cleaner
  Plugin URI: https://github.com/DcBexter/custom-fields-cleaner
  Description: Remove empty and orphaned Custom Field entries.
  Version: 1.6.0
  Requires at least: 7.1
  Requires PHP: 8.2
  Update URI: https://github.com/DcBexter/custom-fields-cleaner
  License: MIT
  Text Domain: cf_cleaner
  Author: DcBexter
  Author URI: https://github.com/DcBexter/
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/cf-cleaner-queries.php';

define( 'CF_CLEANER_PAGE', plugin_basename( dirname( __FILE__ ) ) . '/cf-cleaner-admin.php' );

function cf_cleaner_admin_menu(): void {
	add_management_page( __( 'Custom Fields Cleaner | Manage', 'cf_cleaner' ),
		__( 'Custom Fields Cleaner', 'cf_cleaner' ),
		'manage_options',
		CF_CLEANER_PAGE,
		'cf_cleaner_render_page' );
}

add_action( 'admin_menu', 'cf_cleaner_admin_menu' );

// WordPress asks this for plugins whose "Update URI" points to github.com and compares the versions itself.
function cf_cleaner_latest_release( $update, $plugin_data, $plugin_file ) {
	if ( plugin_basename( __FILE__ ) !== $plugin_file ) {
		return $update;
	}
	$response = wp_safe_remote_get( 'https://api.github.com/repos/DcBexter/custom-fields-cleaner/releases/latest', array( 'timeout' => 10 ) );
	$release  = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) || ! preg_match( '/^v(\d+\.\d+\.\d+)$/D', $release['tag_name'] ?? '', $match ) ) {
		return $update;
	}
	return array(
		'slug'    => 'custom-fields-cleaner',
		'version' => $match[1],
		'url'     => 'https://github.com/DcBexter/custom-fields-cleaner/releases',
		'package' => 'https://github.com/DcBexter/custom-fields-cleaner/releases/download/' . $match[0] . '/custom-fields-cleaner.zip',
	);
}

add_filter( 'update_plugins_github.com', 'cf_cleaner_latest_release', 10, 3 );

function cf_cleaner_render_page(): void {
	require __DIR__ . '/cf-cleaner-admin.php';
}

function cf_cleaner_manage_link( $links, $file ) {
	if ( plugin_basename( __FILE__ ) === $file ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'tools.php?page=' . CF_CLEANER_PAGE ) ) . '">' . esc_html__( 'Manage', 'cf_cleaner' ) . '</a>' );
	}
	return $links;
}

add_filter( 'plugin_action_links', 'cf_cleaner_manage_link', 10, 2 );
add_filter( 'plugin_row_meta', 'cf_cleaner_manage_link', 10, 2 );
