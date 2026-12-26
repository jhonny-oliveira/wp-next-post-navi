<?php
/**
 * Delete the plugin's settings when the plugin is deleted.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $site_id ) {
		switch_to_blog( $site_id );
		delete_option( 'wp_next_post_navi_options' );
		restore_current_blog();
	}
} else {
	delete_option( 'wp_next_post_navi_options' );
}
