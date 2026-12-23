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

// Release notes by version, newest first; empty if GitHub does not answer.
function cf_cleaner_releases(): array {
	$response = wp_safe_remote_get( 'https://api.github.com/repos/DcBexter/custom-fields-cleaner/releases?per_page=100', array( 'timeout' => 10 ) );
	$answer   = json_decode( wp_remote_retrieve_body( $response ), true );
	$releases = array();
	if ( 200 === wp_remote_retrieve_response_code( $response ) && is_array( $answer ) ) {
		foreach ( $answer as $release ) {
			if ( empty( $release['prerelease'] ) && preg_match( '/^v(\d+\.\d+\.\d+)$/D', $release['tag_name'] ?? '', $match ) ) {
				$releases[ $match[1] ] = (string) ( $release['body'] ?? '' );
			}
		}
	}
	uksort( $releases, fn( $a, $b ) => version_compare( $b, $a ) );
	return $releases;
}

function cf_cleaner_package( string $version ): string {
	return 'https://github.com/DcBexter/custom-fields-cleaner/releases/download/v' . $version . '/custom-fields-cleaner.zip';
}

// WordPress asks this for plugins whose "Update URI" points to github.com and compares the versions itself.
function cf_cleaner_latest_release( $update, $plugin_data, $plugin_file ) {
	if ( plugin_basename( __FILE__ ) !== $plugin_file ) {
		return $update;
	}
	$version = array_key_first( cf_cleaner_releases() );
	if ( null === $version ) {
		return $update;
	}
	return array(
		'slug'    => 'custom-fields-cleaner',
		'version' => $version,
		'url'     => 'https://github.com/DcBexter/custom-fields-cleaner/releases',
		'package' => cf_cleaner_package( $version ),
	);
}

add_filter( 'update_plugins_github.com', 'cf_cleaner_latest_release', 10, 3 );

// "View details" of the update: what changed between the installed and the newest version.
function cf_cleaner_details( $result, $action, $args ) {
	if ( 'plugin_information' !== $action || 'custom-fields-cleaner' !== ( $args->slug ?? '' ) ) {
		return $result;
	}
	$releases = cf_cleaner_releases();
	if ( ! $releases ) {
		return new WP_Error( 'cf_cleaner_no_answer', __( 'GitHub does not answer. Please try again later.', 'cf_cleaner' ) );
	}
	$newest  = array_key_first( $releases );
	$plugin  = get_file_data( __FILE__, array( 'name' => 'Plugin Name', 'version' => 'Version', 'homepage' => 'Plugin URI', 'requires' => 'Requires at least', 'requires_php' => 'Requires PHP' ) );
	$changes = '';
	foreach ( $releases as $version => $notes ) {
		if ( version_compare( $version, $plugin['version'], '>' ) ) {
			$changes .= '<h4>' . esc_html( $version ) . '</h4><ul>';
			foreach ( array_filter( array_map( 'trim', explode( "\n", $notes ) ) ) as $line ) {
				$line     = esc_html( preg_replace( '/^([-*]|#+) +/', '', $line ) );
				$changes .= '<li>' . preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $line ) . '</li>';
			}
			$changes .= '</ul>';
		}
	}
	return (object) array_merge( $plugin, array(
		'slug'          => 'custom-fields-cleaner',
		'version'       => $newest,
		'download_link' => cf_cleaner_package( $newest ),
		'external'      => true,
		'sections'      => array( 'changelog' => $changes ?: '<p>' . esc_html__( 'You have the newest version.', 'cf_cleaner' ) . '</p>' ),
	) );
}

add_filter( 'plugins_api', 'cf_cleaner_details', 10, 3 );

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
