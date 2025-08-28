<?php
/**
 * Hookable interface.
 *
 * @package AcornFramework\Interfaces
 */

namespace AcornFramework\Interfaces;

/**
 * Interface for classes that need to register WordPress hooks.
 */
interface Hookable {
	/**
	 * Initialize WordPress hooks
	 *
	 * @return void
	 */
	public function init_hooks(): void;
}
