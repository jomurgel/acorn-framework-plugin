<?php
/**
 * Block Manager
 *
 * @package AcornFramework
 * @subpackage Blocks
 * @since 1.0.0
 *
 * phpcs:disable WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
 */

namespace AcornFramework\Blocks;

use AcornFramework\Interfaces\Hookable;

/**
 * Modern Block Manager - automatically handles class-based rendering.
 */
class Block_Manager implements Hookable {

	/**
	 * Initialize WordPress hooks.
	 *
	 * @return void
	 */
	public function init_hooks(): void {
		add_action( 'init', array( $this, 'register_blocks' ) );
	}

	/**
	 * Register blocks from manifest file.
	 *
	 * @return void
	 */
	public function register_blocks(): void {
		$build_dir     = ACORN_FRAMEWORK_PLUGIN_PATH . 'build';
		$manifest_file = $build_dir . '/blocks-manifest.php';

		// Ensure we have a manifest file.
		if ( ! file_exists( $manifest_file ) ) {
			error_log( 'No blocks manifest found' );
			return;
		}

		// Register all blocks from manifest.
		$this->register_blocks_from_manifest( $build_dir, $manifest_file );
	}

	/**
	 * Register blocks from manifest file.
	 *
	 * @param string $build_dir The build directory.
	 * @param string $manifest_file The manifest file.
	 * @return void
	 */
	private function register_blocks_from_manifest( string $build_dir, string $manifest_file ): void {
		$manifest_data = require $manifest_file;

		foreach ( array_keys( $manifest_data ) as $block_slug ) {
			$block_dir = $build_dir . '/blocks/' . $block_slug;

			if ( is_dir( $block_dir ) ) {
				$args = array();

				// Check if there's a render.php with a class - if so, use our custom callback.
				$render_file = $block_dir . '/render.php';
				if ( file_exists( $render_file ) ) {
					$args['render_callback'] = function ( $attributes, $content, $block ) use ( $render_file, $block_slug ) {
						return $this->render_with_class( $render_file, $block_slug, $attributes, $content, $block );
					};
				}

				// Register the block.
				register_block_type( $block_dir, $args );
			}
		}
	}

	/**
	 * Render block using class from render.php.
	 *
	 * @param string   $render_file The render file.
	 * @param string   $block_slug The block slug.
	 * @param array    $attributes The block attributes.
	 * @param string   $content The block content.
	 * @param WP_Block $block The block instance.
	 * @return string The block content.
	 */
	private function render_with_class( string $render_file, string $block_slug, array $attributes, string $content, \WP_Block $block ): string {
		// Include the render file to make the class available.
		require_once $render_file;

		// Try to find and instantiate the render class.
		$class_name = $this->get_render_class_name( $render_file, $block_slug );

		if ( $class_name && class_exists( $class_name ) ) {
			try {
				$render_instance = new $class_name();

				// Check if it has a render method.
				if ( method_exists( $render_instance, 'render' ) ) {
					return $render_instance->render( $attributes, $content, $block );
				} else {
					error_log( "Render class {$class_name} missing render() method" );
				}
			} catch ( Exception $e ) {
				error_log( "Error instantiating {$class_name}: " . $e->getMessage() );
			}
		} else {
			error_log( "Render class not found for block: {$block_slug}" );
		}

		// Fallback: include the file and capture output.
		ob_start();
		include $render_file;
		return ob_get_clean();
	}

	/**
	 * Try to determine the render class name from file content
	 *
	 * @param string $render_file The render file.
	 * @param string $block_slug The block slug.
	 * @return string|null The render class name.
	 */
	private function get_render_class_name( string $render_file, string $block_slug ): string|null {
		$content = file_get_contents( $render_file );

		// Look for class declarations with namespace.
		if ( preg_match( '/namespace\s+([A-Za-z\\\\][A-Za-z0-9\\\\]*);.*?class\s+([A-Za-z_][A-Za-z0-9_]*)/s', $content, $matches ) ) {
			return $matches[1] . '\\' . $matches[2];
		}

		// Look for class declarations without namespace.
		if ( preg_match( '/class\s+([A-Za-z_][A-Za-z0-9_]*)/i', $content, $matches ) ) {
			// Try with our default namespace.
			$namespaced_class = 'AcornFramework\\Blocks\\' . $matches[1];
			if ( class_exists( $namespaced_class ) ) {
				return $namespaced_class;
			}
			return $matches[1];
		}

		// Fallback: guess based on block slug.
		$class_name       = $this->slug_to_class_name( $block_slug );
		$namespaced_class = 'AcornFramework\\Blocks\\' . $class_name;

		if ( class_exists( $namespaced_class ) ) {
			return $namespaced_class;
		}

		return null;
	}

	/**
	 * Convert slug to class name (my-test-block -> My_Test_Block).
	 *
	 * @param string $slug The block slug.
	 * @return string The class name.
	 */
	private function slug_to_class_name( string $slug ): string {
		$parts       = explode( '-', $slug );
		$class_parts = array_map( 'ucfirst', $parts );
		return implode( '_', $class_parts );
	}

	/**
	 * Get registered blocks for debugging.
	 *
	 * @return array The registered blocks.
	 */
	public function get_registered_blocks(): array {
		$manifest_file = ACORN_FRAMEWORK_PLUGIN_PATH . 'build/blocks-manifest.php';

		if ( ! file_exists( $manifest_file ) ) {
			return array();
		}

		return require $manifest_file;
	}

	/**
	 * Debug method.
	 *
	 * @return void
	 */
	public function debug(): void {
		if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
			return;
		}

		$blocks = $this->get_registered_blocks();
		error_log( '=== Acorn Framework Blocks ===' );
		error_log( 'Blocks in manifest: ' . print_r( array_keys( $blocks ), true ) );

		foreach ( $blocks as $slug => $data ) {
			$name       = $data['name'] ?? 'Unknown';
			$title      = $data['title'] ?? 'No title';
			$has_render = isset( $data['render'] ) ? 'YES' : 'NO';
			error_log( "Block '{$slug}': {$name} - {$title} - Render: {$has_render}" );
		}
	}
}
