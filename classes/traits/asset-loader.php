<?php
/**
 * Asset loader trait.
 *
 * @package AcornFramework\Traits
 */

namespace AcornFramework\Traits;

/**
 * Trait for loading assets with @wordpress/scripts support.
 */
trait Asset_Loader {

	/**
	 * Enqueue a script built with @wordpress/scripts.
	 *
	 * @param string $handle The script handle.
	 * @param string $src_path Relative path from build directory.
	 * @param array  $deps Additional dependencies.
	 * @param bool   $in_footer Whether to enqueue in footer.
	 */
	protected function enqueue_block_script( string $handle, string $src_path, array $deps = array(), bool $in_footer = true ): void {
		$asset_file = ACORN_FRAMEWORK_PLUGIN_PATH . 'build/' . str_replace( '.js', '.asset.php', $src_path );
		$asset_data = file_exists( $asset_file ) ? include $asset_file : array(
			'dependencies' => array(),
			'version'      => ACORN_FRAMEWORK_VERSION,
		);

		wp_enqueue_script(
			$handle,
			ACORN_FRAMEWORK_PLUGIN_URL . 'build/' . $src_path,
			array_merge( $asset_data['dependencies'], $deps ),
			$asset_data['version'],
			$in_footer
		);
	}

	/**
	 * Enqueue a style built with @wordpress/scripts.
	 *
	 * @param string $handle The style handle.
	 * @param string $src_path Relative path from build directory.
	 * @param array  $deps Additional dependencies.
	 */
	protected function enqueue_block_style( string $handle, string $src_path, array $deps = array() ): void {
		wp_enqueue_style(
			$handle,
			ACORN_FRAMEWORK_PLUGIN_URL . 'build/' . $src_path,
			$deps,
			ACORN_FRAMEWORK_VERSION
		);
	}

	/**
	 * Get asset data for inline scripts.
	 *
	 * @param string $src_path Relative path from build directory.
	 * @return array The asset data.
	 */
	protected function get_asset_data( string $src_path ): array {
		$asset_file = ACORN_FRAMEWORK_PLUGIN_PATH . 'build/' . str_replace( '.js', '.asset.php', $src_path );
		return file_exists( $asset_file ) ? include $asset_file : array(
			'dependencies' => array(),
			'version'      => ACORN_FRAMEWORK_VERSION,
		);
	}
}
