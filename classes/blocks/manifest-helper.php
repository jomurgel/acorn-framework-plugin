<?php
/**
 * Block manifest helper.
 *
 * @package AcornFramework\Blocks
 */

namespace AcornFramework\Blocks;

/**
 * Helper class for managing blocks manifest during development.
 */
class Manifest_Helper {

	/**
	 * Add admin hooks for development.
	 *
	 * @return void
	 */
	public static function init(): void {
		if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
			return;
		}

		add_action( 'admin_bar_menu', array( __CLASS__, 'add_admin_bar_menu' ), 100 );
		add_action( 'wp_ajax_framework_regenerate_manifest', array( __CLASS__, 'ajax_regenerate_manifest' ) );
	}

	/**
	 * Add regenerate manifest link to admin bar.
	 *
	 * @param \WP_Admin_Bar $wp_admin_bar The admin bar instance.
	 * @return void
	 */
	public static function add_admin_bar_menu( \WP_Admin_Bar $wp_admin_bar ): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$wp_admin_bar->add_node(
			array(
				'id'    => 'framework-regenerate-manifest',
				'title' => 'Regenerate Blocks Manifest',
				'href'  => wp_nonce_url(
					admin_url( 'admin-ajax.php?action=framework_regenerate_manifest' ),
					'regenerate_manifest'
				),
			)
		);
	}

	/**
	 * AJAX handler to regenerate manifest.
	 *
	 * @return void
	 */
	public static function ajax_regenerate_manifest(): void {
		if ( ! check_ajax_referer( 'regenerate_manifest', '_wpnonce', false ) ) {
			wp_die( 'Security check failed' );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Insufficient permissions' );
		}

		$plugin        = \AcornFramework\Plugin::get_instance();
		$block_manager = $plugin->get_component( 'blocks' );

		if ( $block_manager && method_exists( $block_manager, 'regenerate_manifest' ) ) {
			$block_manager->regenerate_manifest();
			wp_safe_redirect( add_query_arg( 'manifest_regenerated', '1', wp_get_referer() ) );
		} else {
			wp_die( 'Block manager not found' );
		}

		exit;
	}
}
