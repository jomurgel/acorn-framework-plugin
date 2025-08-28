<?php
/**
 * Asset Manager
 *
 * @package AcornFramework
 * @subpackage Blocks
 * @since 1.0.0
 */

namespace AcornFramework\Blocks;

use AcornFramework\Interfaces\Hookable;

/**
 * Handles automatic enqueueing of CSS and JS assets by scanning build directory.
 */
class Asset_Manager implements Hookable {

	/**
	 * Plugin URL for asset paths.
	 *
	 * @var string
	 */
	private string $plugin_url;

	/**
	 * Plugin path for file checks.
	 *
	 * @var string
	 */
	private string $plugin_path;

	/**
	 * Build directory path.
	 *
	 * @var string
	 */
	private string $build_dir;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->plugin_url  = plugin_dir_url( ACORN_FRAMEWORK_PLUGIN_FILE );
		$this->plugin_path = plugin_dir_path( ACORN_FRAMEWORK_PLUGIN_FILE );
		$this->build_dir   = $this->plugin_path . 'build/';
	}

	/**
	 * Initialize WordPress hooks.
	 *
	 * @return void
	 */
	public function init_hooks(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
	}

	/**
	 * Enqueue frontend assets.
	 *
	 * @return void
	 */
	public function enqueue_frontend_assets(): void {
		$this->auto_enqueue_css_files();
		$this->auto_enqueue_js_files();
	}

	/**
	 * Auto-enqueue all CSS files from build/css directory.
	 *
	 * @return void
	 */
	private function auto_enqueue_css_files(): void {
		$css_dir = $this->build_dir . 'css/';

		if ( ! is_dir( $css_dir ) ) {
			return;
		}

		$css_files = glob( $css_dir . '*.css' );

		foreach ( $css_files as $css_file ) {
			$filename = basename( $css_file, '.css' );

			// Skip if shouldn't enqueue on frontend
			if ( ! $this->should_enqueue_frontend( $filename ) ) {
				continue;
			}

			$handle = 'framework-' . $filename;
			$file_url = $this->plugin_url . 'build/css/' . basename( $css_file );

			wp_enqueue_style(
				$handle,
				$file_url,
				array(),
				$this->get_file_version( $css_file ),
				'all'
			);
		}
	}

	/**
	 * Auto-enqueue all JS files from build/js directory.
	 *
	 * @return void
	 */
	private function auto_enqueue_js_files(): void {
		$js_dir = $this->build_dir . 'js/';

		if ( ! is_dir( $js_dir ) ) {
			return;
		}

		$js_files = glob( $js_dir . '*.js' );

		foreach ( $js_files as $js_file ) {
			$filename = basename( $js_file, '.js' );

			// Skip if shouldn't enqueue on frontend
			if ( ! $this->should_enqueue_frontend( $filename ) ) {
				continue;
			}

			$handle = 'framework-' . $filename;
			$file_url = $this->plugin_url . 'build/js/' . basename( $js_file );

			// Try to load asset file for dependencies
			$asset_file = str_replace( '.js', '.asset.php', $js_file );
			$asset_data = array(
				'dependencies' => array(),
				'version'      => $this->get_file_version( $js_file ),
			);

			if ( file_exists( $asset_file ) ) {
				$loaded_data = require $asset_file;
				if ( is_array( $loaded_data ) ) {
					$asset_data = array_merge( $asset_data, $loaded_data );
				}
			}

			wp_enqueue_script(
				$handle,
				$file_url,
				$asset_data['dependencies'],
				$asset_data['version'],
				true // Load in footer
			);
		}
	}

	/**
	 * Check if asset should be enqueued on frontend.
	 *
	 * @param string $filename The filename (without extension).
	 * @return bool True if should enqueue.
	 */
	private function should_enqueue_frontend( string $filename ): bool {
		// Don't enqueue admin or editor specific assets on frontend
		$skip_patterns = array( 'admin', 'editor', 'block-editor' );

		foreach ( $skip_patterns as $pattern ) {
			if ( str_contains( strtolower( $filename ), $pattern ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Get file version based on modification time.
	 *
	 * @param string $file_path The file path.
	 * @return string The version string.
	 */
	private function get_file_version( string $file_path ): string {
		if ( file_exists( $file_path ) ) {
			return (string) filemtime( $file_path );
		}

		return '1.0.0';
	}

	/**
	 * Manually enqueue a specific CSS file.
	 *
	 * @param string $filename The CSS filename (without .css extension).
	 * @param string $handle Optional. Custom handle name.
	 * @param array  $deps Optional. Dependencies.
	 * @return bool True if enqueued, false otherwise.
	 */
	public function enqueue_css( string $filename, string $handle = '', array $deps = array() ): bool {
		$css_file = $this->build_dir . 'css/' . $filename . '.css';

		if ( ! file_exists( $css_file ) ) {
			error_log( "CSS file not found: {$css_file}" );
			return false;
		}

		$handle = $handle ?: 'framework-' . $filename;
		$file_url = $this->plugin_url . 'build/css/' . $filename . '.css';

		wp_enqueue_style(
			$handle,
			$file_url,
			$deps,
			$this->get_file_version( $css_file ),
			'all'
		);

		return true;
	}

	/**
	 * Manually enqueue a specific JS file.
	 *
	 * @param string $filename The JS filename (without .js extension).
	 * @param string $handle Optional. Custom handle name.
	 * @param array  $deps Optional. Dependencies.
	 * @return bool True if enqueued, false otherwise.
	 */
	public function enqueue_js( string $filename, string $handle = '', array $deps = array() ): bool {
		$js_file = $this->build_dir . 'js/' . $filename . '.js';

		if ( ! file_exists( $js_file ) ) {
			error_log( "JS file not found: {$js_file}" );
			return false;
		}

		$handle = $handle ?: 'framework-' . $filename;
		$file_url = $this->plugin_url . 'build/js/' . $filename . '.js';

		// Try to load asset file for dependencies
		$asset_file = $this->build_dir . 'js/' . $filename . '.asset.php';
		$asset_data = array(
			'dependencies' => $deps,
			'version'      => $this->get_file_version( $js_file ),
		);

		if ( file_exists( $asset_file ) ) {
			$loaded_data = require $asset_file;
			if ( is_array( $loaded_data ) ) {
				$asset_data = array_merge( $asset_data, $loaded_data );
			}
		}

		wp_enqueue_script(
			$handle,
			$file_url,
			$asset_data['dependencies'],
			$asset_data['version'],
			true
		);

		return true;
	}

	/**
	 * Get all CSS files in build directory.
	 *
	 * @return array Array of CSS filenames (without extension).
	 */
	public function get_available_css(): array {
		$css_dir = $this->build_dir . 'css/';

		if ( ! is_dir( $css_dir ) ) {
			return array();
		}

		$css_files = glob( $css_dir . '*.css' );
		$filenames = array();

		foreach ( $css_files as $css_file ) {
			$filenames[] = basename( $css_file, '.css' );
		}

		return $filenames;
	}

	/**
	 * Get all JS files in build directory.
	 *
	 * @return array Array of JS filenames (without extension).
	 */
	public function get_available_js(): array {
		$js_dir = $this->build_dir . 'js/';

		if ( ! is_dir( $js_dir ) ) {
			return array();
		}

		$js_files = glob( $js_dir . '*.js' );
		$filenames = array();

		foreach ( $js_files as $js_file ) {
			$filenames[] = basename( $js_file, '.js' );
		}

		return $filenames;
	}

	/**
	 * Debug method to output available assets.
	 *
	 * @return void
	 */
	public function debug(): void {
		if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
			return;
		}

		error_log( '=== FRAMEWORK Gutenberg Assets ===' );
		error_log( 'Available CSS files: ' . print_r( $this->get_available_css(), true ) );
		error_log( 'Available JS files: ' . print_r( $this->get_available_js(), true ) );
	}
}
