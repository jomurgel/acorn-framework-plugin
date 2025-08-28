<?php
/**
 * Renderable interface.
 *
 * @package AcornFramework\Interfaces
 */

namespace AcornFramework\Interfaces;

/**
 * Interface for classes that can render content.
 */
interface Renderable {
	/**
	 * Render the content.
	 *
	 * @param array     $attributes The block attributes.
	 * @param string    $content    The block content.
	 * @param \WP_Block $block      The block instance.
	 * @return string The block content.
	 */
	public function render( array $attributes = array(), string $content = '', \WP_Block $block = null ): string;
}
