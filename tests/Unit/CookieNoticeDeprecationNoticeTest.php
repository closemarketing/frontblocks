<?php
/**
 * Tests for FrontBlocks\Admin\CookieNoticeDeprecationNotice.
 *
 * The FRCN_VERSION constant is not covered: a constant cannot be undefined once
 * a test defines it, so it would leak into every other test in the run.
 *
 * @package FrontBlocks
 */

use FrontBlocks\Admin\CookieNoticeDeprecationNotice;
use FrontBlocks\Admin\Settings;
use Yoast\WPTestUtils\WPIntegration\TestCase;

class CookieNoticeDeprecationNoticeTest extends TestCase {

	/**
	 * @var CookieNoticeDeprecationNotice
	 */
	private $notice;

	/**
	 * @var int
	 */
	private $admin_id;

	/**
	 * Plugin directory created by a test, removed in tear_down().
	 *
	 * @var string
	 */
	private $created_plugin_dir = '';

	public function set_up() {
		parent::set_up();

		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$this->notice   = new CookieNoticeDeprecationNotice();
		$this->admin_id = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $this->admin_id );

		update_option( 'frontblocks_settings', array( 'enable_cookie_notice' => true ) );
	}

	public function tear_down() {
		delete_option( 'frontblocks_settings' );
		delete_option( 'active_plugins' );
		delete_user_meta( $this->admin_id, CookieNoticeDeprecationNotice::DISMISSED_META_KEY );
		unset( $_POST['nonce'] );

		if ( '' !== $this->created_plugin_dir ) {
			$file = $this->created_plugin_dir . '/frontconsent.php';
			if ( file_exists( $file ) ) {
				unlink( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- removes the temporary file a test created.
			}
			rmdir( $this->created_plugin_dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- removes the temporary directory a test created.
			$this->created_plugin_dir = '';
		}

		parent::tear_down();
	}

	/**
	 * Render the notice on a screen and return the output.
	 *
	 * @param string $screen Screen id.
	 * @return string
	 */
	private function render_on( $screen ) {
		set_current_screen( $screen );

		ob_start();
		$this->notice->render_notice();

		return ob_get_clean();
	}

	public function test_constructor_registers_the_notice_and_the_dismiss_handler() {
		$this->assertNotFalse( has_action( 'admin_notices', array( $this->notice, 'render_notice' ) ) );
		$this->assertNotFalse( has_action( 'wp_ajax_frbl_dismiss_cookie_notice_deprecation', array( $this->notice, 'dismiss_notice_callback' ) ) );
	}

	public function test_is_frontconsent_active_is_false_when_the_plugin_is_not_active() {
		$this->assertFalse( CookieNoticeDeprecationNotice::is_frontconsent_active() );
	}

	/**
	 * @dataProvider frontconsent_basenames_provider
	 */
	public function test_is_frontconsent_active_detects_both_plugin_basenames( $basename ) {
		update_option( 'active_plugins', array( $basename ) );

		$this->assertTrue( CookieNoticeDeprecationNotice::is_frontconsent_active() );
	}

	public function frontconsent_basenames_provider() {
		return array(
			'wordpress.org directory' => array( 'frontconsent/frontconsent.php' ),
			'legacy directory'        => array( 'front-consent/frontconsent.php' ),
		);
	}

	public function test_action_url_installs_frontconsent_when_it_is_not_present() {
		foreach ( array( 'frontconsent', 'front-consent' ) as $folder ) {
			if ( file_exists( WP_PLUGIN_DIR . '/' . $folder . '/frontconsent.php' ) ) {
				$this->markTestSkipped( 'FrontConsent is present in the plugins folder, so the install link is not offered.' );
			}
		}

		$url = CookieNoticeDeprecationNotice::get_frontconsent_action_url();

		$this->assertStringContainsString( 'update.php', $url );
		$this->assertStringContainsString( 'action=install-plugin', $url );
		$this->assertStringContainsString( 'plugin=frontconsent', $url );
		$this->assertStringContainsString( '_wpnonce=', $url );
	}

	public function test_action_url_activates_frontconsent_when_it_is_already_installed() {
		$dir = WP_PLUGIN_DIR . '/frontconsent';

		if ( file_exists( $dir ) || ! is_writable( WP_PLUGIN_DIR ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_is_writable -- checks the test plugin directory.
			$this->markTestSkipped( 'The test plugin directory is not writable or already has a frontconsent folder.' );
		}

		mkdir( $dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_mkdir -- creates a temporary plugin folder for the test.
		$this->created_plugin_dir = $dir;
		file_put_contents( $dir . '/frontconsent.php', "<?php\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- creates a temporary plugin file for the test.

		$url = CookieNoticeDeprecationNotice::get_frontconsent_action_url();

		$this->assertStringContainsString( 'plugins.php', $url );
		$this->assertStringContainsString( 'action=activate', $url );
		$this->assertStringContainsString( rawurlencode( 'frontconsent/frontconsent.php' ), $url );
	}

	public function test_render_notice_shows_the_warning_on_the_dashboard() {
		$output = $this->render_on( 'dashboard' );

		$this->assertStringContainsString( 'frbl-cookie-notice-deprecation', $output );
		$this->assertStringContainsString( 'no longer shows a cookie consent banner', $output );
		$this->assertStringContainsString( 'plugin=frontconsent', $output );
		$this->assertStringContainsString( wp_create_nonce( CookieNoticeDeprecationNotice::NONCE_ACTION ), $output );
	}

	/**
	 * @dataProvider allowed_screens_provider
	 */
	public function test_render_notice_shows_on_the_plugins_and_settings_screens( $screen ) {
		$this->assertStringContainsString( 'frbl-cookie-notice-deprecation', $this->render_on( $screen ) );
	}

	public function allowed_screens_provider() {
		return array(
			'plugins list'       => array( 'plugins' ),
			'settings page'      => array( 'toplevel_page_' . Settings::PAGE_SLUG ),
			'settings tab page'  => array( 'frontblocks_page_' . Settings::PAGE_SLUG . '-maintenance' ),
		);
	}

	public function test_render_notice_stays_hidden_on_unrelated_screens() {
		$this->assertSame( '', $this->render_on( 'edit-post' ) );
	}

	public function test_render_notice_stays_hidden_for_users_who_cannot_install_plugins() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );

		$this->assertSame( '', $this->render_on( 'dashboard' ) );
	}

	public function test_render_notice_stays_hidden_when_cookie_notice_was_never_enabled() {
		update_option( 'frontblocks_settings', array() );

		$this->assertSame( '', $this->render_on( 'dashboard' ) );
	}

	public function test_render_notice_stays_hidden_when_frontconsent_is_active() {
		update_option( 'active_plugins', array( 'frontconsent/frontconsent.php' ) );

		$this->assertSame( '', $this->render_on( 'dashboard' ) );
	}

	public function test_render_notice_stays_hidden_after_the_user_dismissed_it() {
		update_user_meta( $this->admin_id, CookieNoticeDeprecationNotice::DISMISSED_META_KEY, true );

		$this->assertSame( '', $this->render_on( 'dashboard' ) );
	}

	public function test_dismiss_dies_with_403_when_the_nonce_is_missing() {
		unset( $_POST['nonce'] );

		try {
			$this->notice->dismiss_notice_callback();
			$this->fail( 'Expected dismiss_notice_callback() to call wp_die() on a missing nonce.' );
		} catch ( \WPDieException $e ) {
			$this->assertStringContainsString( 'Security check failed', $e->getMessage() );
		}

		$this->assertSame( '', get_user_meta( $this->admin_id, CookieNoticeDeprecationNotice::DISMISSED_META_KEY, true ) );
	}

	public function test_dismiss_dies_with_403_for_users_who_cannot_install_plugins() {
		$editor_id = self::factory()->user->create( array( 'role' => 'editor' ) );
		wp_set_current_user( $editor_id );
		$_POST['nonce'] = wp_create_nonce( CookieNoticeDeprecationNotice::NONCE_ACTION );

		try {
			$this->notice->dismiss_notice_callback();
			$this->fail( 'Expected dismiss_notice_callback() to call wp_die() for a user without permission.' );
		} catch ( \WPDieException $e ) {
			$this->assertStringContainsString( 'do not have permission', $e->getMessage() );
		}

		$this->assertSame( '', get_user_meta( $editor_id, CookieNoticeDeprecationNotice::DISMISSED_META_KEY, true ) );
	}

	public function test_dismiss_persists_the_dismissal_for_authorized_requests() {
		$_POST['nonce'] = wp_create_nonce( CookieNoticeDeprecationNotice::NONCE_ACTION );

		try {
			$this->notice->dismiss_notice_callback();
		} catch ( \WPDieException $e ) {
			// A bare wp_die() still throws in the test environment; that is expected.
		}

		$this->assertTrue( (bool) get_user_meta( $this->admin_id, CookieNoticeDeprecationNotice::DISMISSED_META_KEY, true ) );
	}
}
