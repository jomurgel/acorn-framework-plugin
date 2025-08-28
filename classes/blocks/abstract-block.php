<?php
/**
 * Abstract block class.
 *
 * @package AcornFramework\Blocks
 */

namespace AcornFramework\Blocks;

use AcornFramework\Interfaces\Renderable;

/**
 * Abstract base class for all blocks.
 *
 * Simplified - attributes come from block.json automatically via WordPress.
 */
abstract class Abstract_Block implements Renderable {

	/**
	 * Block slug (derived from class name).
	 *
	 * @var string
	 */
	protected $block_slug;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->block_slug = $this->get_block_slug();
	}

	/**
	 * Render the block.
	 *
	 * @param array    $attributes Block attributes (from block.json).
	 * @param string   $content Block inner content.
	 * @param WP_Block $block Block instance.
	 * @return string Rendered HTML.
	 */
	abstract public function render( array $attributes = array(), string $content = '', \WP_Block $block = null ): string;

	/**
	 * Generate CSS classes for the block.
	 *
	 * @param array  $attributes The block attributes.
	 * @param string $base_class The base class.
	 * @return string The CSS classes.
	 */
	protected function get_block_classes( array $attributes, string $base_class ): string {
		$classes = array( $base_class );

		// Add alignment class.
		if ( ! empty( $attributes['align'] ) ) {
			$classes[] = "align{$attributes['align']}";
		}

		// Add custom className.
		if ( ! empty( $attributes['className'] ) ) {
			$classes[] = $attributes['className'];
		}

		return implode( ' ', $classes );
	}

	/**
	 * Get block slug from class name.
	 * Example: Todo_List -> todo-list.
	 *
	 * @return string The block slug.
	 */
	private function get_block_slug(): string {
		$class_name = ( new \ReflectionClass( $this ) )->getShortName();

		// Convert CamelCase/Snake_Case to kebab-case.
		$slug = strtolower( preg_replace( '/([a-z])([A-Z])/', '$1-$2', $class_name ) );
		$slug = str_replace( '_', '-', $slug );

		return $slug;
	}

	/**
	 * Helper method to get attribute with default.
	 *
	 * @param array  $attributes The block attributes.
	 * @param string $key The attribute key.
	 * @param string $fallback The default value.
	 * @return string The attribute value.
	 */
	protected function get_attribute( array $attributes, string $key, string $fallback = '' ): string {
		return $attributes[ $key ] ?? $fallback;
	}

	/**
	 * Helper method to check if attribute exists and is not empty.
	 *
	 * @param array  $attributes The block attributes.
	 * @param string $key The attribute key.
	 * @return bool True if the attribute exists and is not empty, false otherwise.
	 */
	protected function has_attribute( array $attributes, string $key ): bool {
		return isset( $attributes[ $key ] ) && ! empty( $attributes[ $key ] );
	}

	/**
	 * Escape and return attribute value.
	 *
	 * @param array  $attributes The block attributes.
	 * @param string $key The attribute key.
	 * @param string $fallback The default value.
	 * @return string The escaped attribute value.
	 */
	protected function esc_attribute( array $attributes, string $key, string $fallback = '' ): string {
		return esc_attr( $this->get_attribute( $attributes, $key, $fallback ) );
	}

	/**
	 * Escape HTML and return attribute value
	 *
	 * @param array  $attributes The block attributes.
	 * @param string $key The attribute key.
	 * @param string $fallback The default value.
	 * @return string The escaped HTML attribute value.
	 */
	protected function esc_html_attribute( array $attributes, string $key, string $fallback = '' ): string {
		return esc_html( $this->get_attribute( $attributes, $key, $fallback ) );
	}
}
