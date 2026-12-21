<?php
/**
 * Type stub for FrontBlocks PRO's WPLicenseManager\License class.
 *
 * This is a real class at runtime, installed by the separate FrontBlocks
 * PRO plugin, not by this plugin. It is declared-only (never executed —
 * scanned, not bootstrapped) purely so PHPStan can resolve the type hints
 * Settings.php uses for it when PRO is not present in this checkout.
 *
 * @package FrontBlocks
 */

namespace Closemarketing\WPLicenseManager;

/**
 * License (stub).
 */
class License {

	/**
	 * Get a stored license option value.
	 *
	 * @param string $key Option key.
	 * @return string
	 */
	public function get_option_value( $key ) {
		return '';
	}

	/**
	 * Whether the license is currently active.
	 *
	 * @return bool
	 */
	public function is_license_active() {
		return false;
	}
}
