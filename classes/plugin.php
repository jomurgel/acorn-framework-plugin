<?php
/**
 * Plugin root class.
 *
 * @package AcornFramework
 */

namespace AcornFramework;

use AcornFramework\Interfaces\Hookable;
use AcornFramework\Traits\Singleton;

/**
 * Main Plugin Class
 */
class Plugin {
	use Singleton;

	/**
	 * Components
	 *
	 * @var array
	 */
	private $components = [];

	/**
	 * Initialize the plugin.
	 */
	public function init() {
		$this->load_components();
		$this->init_components();

		add_action( 'init', [ $this, 'load_textdomain' ] );
	}

	/**
	 * Load plugin components.
	 */
	private function load_components() {
		$this->components = [
			'blocks'          => new Blocks\Block_Manager(),
			'assets'          => new Blocks\Asset_Manager(),
			'manifest_helper' => Blocks\Manifest_Helper::init(),
		];
	}

	/**
	 * Initialize components that implement Hookable.
	 */
	private function init_components() {
		foreach ( $this->components as $component ) {
			if ( $component instanceof Hookable ) {
				$component->init_hooks();
			}
		}
	}

	/**
	 * Get a component instance.
	 */
	public function get_component( $name ) {
		return isset( $this->components[ $name ] ) ? $this->components[ $name ] : null;
	}

	/**
	 * Load text domain.
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'acorn-framework',
			false,
			dirname( ACORN_FRAMEWORK_PLUGIN_BASENAME ) . '/languages'
		);
	}

	/**
	 * Plugin activation.
	 */
	public function activate() {
		// Create necessary database tables, options, etc.
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_add_option
		add_option( 'acorn_framework_version', ACORN_FRAMEWORK_VERSION );

		// Flush rewrite rules.
		flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation.
	 */
	public function deactivate() {
		// Clean up if needed.
		flush_rewrite_rules();
	}
}
