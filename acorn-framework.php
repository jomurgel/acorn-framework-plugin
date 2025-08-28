<?php
/**
 * Plugin Name: Acorn Framework
 * Description: A framework plugin with auto-loading and class-based structure.
 * Version: 1.0.0
 * Author: Jo Murgel
 * Requires PHP: 8.1
 * Text Domain: acorn-framework
 *
 * @package AcornFramework
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'ACORN_FRAMEWORK_VERSION', '1.0.0' );
define( 'ACORN_FRAMEWORK_PLUGIN_FILE', __FILE__ );
define( 'ACORN_FRAMEWORK_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'ACORN_FRAMEWORK_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ACORN_FRAMEWORK_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * PSR-4 Autoloader for the plugin.
 *
 * @param string $class_name The class name.
 * @return void
 */
spl_autoload_register(
	function ( $class_name ) {
		// Our namespace prefix.
		$namespace_prefix = 'AcornFramework\\';

		// Check if the class uses our namespace.
		if ( strpos( $class_name, $namespace_prefix ) !== 0 ) {
			return;
		}

		// Remove the namespace prefix.
		$relative_class = substr( $class_name, strlen( $namespace_prefix ) );

		// Convert namespace separators to directory separators.
		$relative_class = str_replace( '\\', DIRECTORY_SEPARATOR, $relative_class );

		// Convert CamelCase/Snake_Case to kebab-case for file names.
		$file_name = strtolower( preg_replace( '/([a-z])([A-Z])/', '$1-$2', $relative_class ) );
		$file_name = str_replace( '_', '-', $file_name );

		// Build the file path - ONLY look in classes/ directory.
		$file_path = ACORN_FRAMEWORK_PLUGIN_PATH . 'classes' . DIRECTORY_SEPARATOR . $file_name . '.php';

		// Include the file if it exists.
		if ( file_exists( $file_path ) ) {
			require_once $file_path;
		}
	}
);

/**
 * Initialize the plugin.
 *
 * @return void
 */
add_action(
	'plugins_loaded',
	function () {
		\AcornFramework\Plugin::get_instance()->init();
	}
);

/**
 * Activation hook.
 *
 * @return void
 */
register_activation_hook(
	__FILE__,
	function () {
		\AcornFramework\Plugin::get_instance()->activate();
	}
);

/**
 * Deactivation hook
 *
 * @return void
 */
register_deactivation_hook(
	__FILE__,
	function () {
		\AcornFramework\Plugin::get_instance()->deactivate();
	}
);
