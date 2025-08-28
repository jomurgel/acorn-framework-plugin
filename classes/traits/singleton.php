<?php
/**
 * Singleton trait.
 *
 * @package AcornFramework\Traits
 */

namespace AcornFramework\Traits;

/**
 * Singleton trait.
 */
trait Singleton {
	/**
	 * The singleton instance.
	 *
	 * @var Singleton|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new static();
		}
		return self::$instance;
	}

	/**
	 * Private constructor to prevent direct instantiation.
	 */
	private function __construct() {
		// Override in implementing class if needed.
	}

	/**
	 * Prevent cloning.
	 */
	private function __clone(): void {}

	/**
	 * Prevent unserialization.
	 *
	 * @throws \Exception If unserialization is attempted.
	 */
	public function __wakeup(): void {
		throw new \Exception( 'Cannot unserialize singleton' );
	}
}
