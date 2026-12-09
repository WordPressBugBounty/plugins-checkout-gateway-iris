<?php
/**
 * Shared admin UI fixes for the VGDEV Solutions menu.
 *
 * Every VGDEV plugin ships this file. The function_exists() guard makes sure
 * only the first copy that loads runs, so several plugins can be active
 * together without printing the fixes twice.
 *
 * 1. Bluehost's plugin removes the left padding of #wpcontent on every admin
 *    screen whose id contains "solutions" (its own "Solutions" page). Pages
 *    under the "VGDEVsolutions" menu match that by accident, so their content
 *    touched the admin sidebar. The padding is put back on our screens only.
 *
 * 2. WordPress moves admin notices right after the first heading of a page.
 *    On pages whose heading sits inside a coloured banner the notices ended up
 *    inside the banner. A .wp-header-end marker after the banner tells
 *    WordPress where the header ends, so notices appear below it.
 *
 * @package VGDEV
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'vgdev_admin_ui_is_ours' ) ) {

	/**
	 * True on any screen that belongs to the VGDEV Solutions menu.
	 *
	 * @return bool
	 */
	function vgdev_admin_ui_is_ours() {
		global $plugin_page;
		if ( ! is_admin() || empty( $plugin_page ) ) {
			return false;
		}
		if ( 'vgdevsolutions-dashboard' === $plugin_page ) {
			return true;
		}
		return function_exists( 'get_admin_page_parent' ) && 'vgdevsolutions-dashboard' === get_admin_page_parent();
	}

	add_filter(
		'admin_body_class',
		function ( $classes ) {
			return vgdev_admin_ui_is_ours() ? $classes . ' vgdev-admin ' : $classes;
		}
	);

	add_action(
		'admin_enqueue_scripts',
		function () {
			if ( ! vgdev_admin_ui_is_ours() ) {
				return;
			}
			// Same !important as Bluehost's rule with higher specificity, so it wins
			// whatever the load order. The values are WordPress's own defaults.
			wp_register_style( 'vgdev-admin-ui', false, array(), '1.0.0' );
			wp_enqueue_style( 'vgdev-admin-ui' );
			wp_add_inline_style(
				'vgdev-admin-ui',
				'html body.vgdev-admin #wpcontent{padding-left:20px!important}'
				. '@media screen and (max-width:782px){html body.vgdev-admin #wpcontent{padding-left:10px!important}}'
			);
			// Attached to jQuery itself, which loads in the head, so this ready
			// handler runs before the one in common.js that moves the notices.
			wp_enqueue_script( 'jquery' );
			wp_add_inline_script(
				'jquery-core',
				'jQuery(function($){if($(".wp-header-end").length)return;'
				. 'var h=$(".wrap .vgdev-header,.wrap .vgdev-settings-header").first();'
				. 'if(h.length){$("<hr class=\\"wp-header-end\\">").insertAfter(h);}});'
			);
		}
	);
}
