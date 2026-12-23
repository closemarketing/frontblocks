<?php
/**
 * Tests for FrontBlocks\Admin\Settings — covering sanitize_settings() logic
 * (events type, scroll-to-top, maintenance mode, a GA4 id pasted through the
 * generic tracking-integration field, boolean options, the short-description
 * mutual exclusion rule) plus a few other public helper methods.
 *
 * @package FrontBlocks
 */

use FrontBlocks\Admin\Settings;
use Yoast\WPTestUtils\WPIntegration\TestCase;

class SettingsTest extends TestCase {

	/**
	 * @var Settings
	 */
	private $settings;

	public function set_up() {
		parent::set_up();
		$this->settings = new Settings();

		// sanitize_settings() bails out (returning the stored option untouched)
		// without a valid nonce, so every test needs one present.
		$_POST['_wpnonce'] = wp_create_nonce( 'frontblocks_settings-options' );
	}

	public function tear_down() {
		unset( $_POST['_wpnonce'] );
		delete_option( 'frontblocks_settings' );
		remove_all_filters( 'frontblocks_settings_tabs' );
		remove_all_actions( 'frontblocks_settings_tab_panels' );
		parent::tear_down();
	}

	public function test_fluid_typography_debug_section_escapes_the_dumped_settings() {
		update_option( 'frontblocks_settings', array( 'enable_fluid_typography' => true ) );
		update_option( 'generate_settings', array( 'body_font_family' => '</pre><script>alert(1)</script>' ) );
		$_GET['frbl_debug_typography'] = '1';

		$method = new ReflectionMethod( Settings::class, 'render_debug_section' );
		$method->setAccessible( true );

		ob_start();
		$method->invoke( $this->settings );
		$output = ob_get_clean();

		unset( $_GET['frbl_debug_typography'] );
		delete_option( 'generate_settings' );

		$this->assertStringContainsString( 'body_font_family', $output );
		$this->assertStringContainsString( '&lt;script&gt;alert(1)&lt;/script&gt;', $output );
		$this->assertStringNotContainsString( '<script>', $output );
	}

	public function test_fluid_typography_debug_section_renders_nothing_without_the_debug_flag() {
		update_option( 'frontblocks_settings', array( 'enable_fluid_typography' => true ) );

		$method = new ReflectionMethod( Settings::class, 'render_debug_section' );
		$method->setAccessible( true );

		ob_start();
		$method->invoke( $this->settings );

		$this->assertSame( '', ob_get_clean() );
	}

	public function test_sanitize_settings_returns_stored_option_unchanged_without_a_valid_nonce() {
		unset( $_POST['_wpnonce'] );
		update_option( 'frontblocks_settings', array( 'enable_testimonials' => true ) );

		$sanitized = $this->settings->sanitize_settings( array( 'enable_testimonials' => false ) );

		$this->assertSame( array( 'enable_testimonials' => true ), $sanitized );
	}

	public function test_sanitize_settings_returns_empty_array_for_non_array_input() {
		$sanitized = $this->settings->sanitize_settings( 'not-an-array' );

		$this->assertSame( array(), $sanitized );
	}

	public function test_boolean_options_default_to_false_when_absent_from_submission() {
		update_option( 'frontblocks_settings', array( 'enable_back_button' => true ) );

		$sanitized = $this->settings->sanitize_settings( array() );

		$this->assertFalse( $sanitized['enable_back_button'], 'Unchecked checkboxes must be reset to false, not left at their previous value.' );
		$this->assertFalse( $sanitized['enable_reading_progress'] );
	}

	public function test_boolean_options_are_cast_to_bool_when_submitted() {
		$sanitized = $this->settings->sanitize_settings(
			array(
				'enable_back_button'      => '1',
				'enable_reading_progress' => 0,
			)
		);

		$this->assertTrue( $sanitized['enable_back_button'] );
		$this->assertFalse( $sanitized['enable_reading_progress'] );
	}

	public function test_events_type_only_accepts_cpt_or_posts() {
		$sanitized = $this->settings->sanitize_settings( array( 'events_type' => 'posts' ) );
		$this->assertSame( 'posts', $sanitized['events_type'] );

		$sanitized = $this->settings->sanitize_settings( array( 'events_type' => 'cpt' ) );
		$this->assertSame( 'cpt', $sanitized['events_type'] );
	}

	public function test_events_type_falls_back_to_cpt_for_unknown_values() {
		$sanitized = $this->settings->sanitize_settings( array( 'events_type' => 'something-else' ) );

		$this->assertSame( 'cpt', $sanitized['events_type'] );
	}

	public function test_scroll_top_position_only_accepts_known_values() {
		$sanitized = $this->settings->sanitize_settings( array( 'scroll_top_position' => 'bottom-left' ) );
		$this->assertSame( 'bottom-left', $sanitized['scroll_top_position'] );
	}

	public function test_scroll_top_position_falls_back_to_bottom_right_for_unknown_values() {
		$sanitized = $this->settings->sanitize_settings( array( 'scroll_top_position' => 'top-center' ) );

		$this->assertSame( 'bottom-right', $sanitized['scroll_top_position'] );
	}

	public function test_scroll_top_icon_url_is_sanitized_as_a_url() {
		$sanitized = $this->settings->sanitize_settings( array( 'scroll_top_icon_url' => 'javascript:alert(1)' ) );

		$this->assertSame( '', $sanitized['scroll_top_icon_url'] );

		$sanitized = $this->settings->sanitize_settings( array( 'scroll_top_icon_url' => 'https://example.com/icon.svg' ) );
		$this->assertSame( 'https://example.com/icon.svg', $sanitized['scroll_top_icon_url'] );
	}

	public function test_maintenance_title_is_sanitized_as_a_text_field() {
		$sanitized = $this->settings->sanitize_settings( array( 'maintenance_title' => "We'll be back <script>alert(1)</script>" ) );

		$this->assertStringNotContainsString( '<script>', $sanitized['maintenance_title'] );
		$this->assertStringContainsString( "We'll be back", $sanitized['maintenance_title'] );
	}

	public function test_maintenance_image_is_cast_to_a_non_negative_integer() {
		$sanitized = $this->settings->sanitize_settings( array( 'maintenance_image' => '42' ) );
		$this->assertSame( 42, $sanitized['maintenance_image'] );

		$sanitized = $this->settings->sanitize_settings( array( 'maintenance_image' => '-5' ) );
		$this->assertSame( 5, $sanitized['maintenance_image'] );
	}

	public function test_deactivate_short_description_and_move_content_are_mutually_exclusive() {
		// Both were already true in storage (should not normally happen, but
		// the sanitizer must still resolve to a single winner deterministically):
		// since deactivate was already on, it is the one turned off.
		update_option(
			'frontblocks_settings',
			array(
				'deactivate_short_description'       => true,
				'move_content_to_short_description'  => false,
			)
		);

		$sanitized = $this->settings->sanitize_settings(
			array(
				'deactivate_short_description'      => true,
				'move_content_to_short_description' => true,
			)
		);

		$this->assertFalse( $sanitized['deactivate_short_description'] );
		$this->assertTrue( $sanitized['move_content_to_short_description'] );
	}

	public function test_deactivate_short_description_wins_when_move_content_was_already_on() {
		update_option(
			'frontblocks_settings',
			array(
				'deactivate_short_description'      => false,
				'move_content_to_short_description' => true,
			)
		);

		$sanitized = $this->settings->sanitize_settings(
			array(
				'deactivate_short_description'      => true,
				'move_content_to_short_description' => true,
			)
		);

		$this->assertTrue( $sanitized['deactivate_short_description'] );
		$this->assertFalse( $sanitized['move_content_to_short_description'] );
	}

	public function test_deactivate_short_description_and_move_content_can_both_be_off() {
		$sanitized = $this->settings->sanitize_settings(
			array(
				'deactivate_short_description'      => false,
				'move_content_to_short_description' => false,
			)
		);

		$this->assertFalse( $sanitized['deactivate_short_description'] );
		$this->assertFalse( $sanitized['move_content_to_short_description'] );
	}

	public function test_settings_tab_extensions_render_matching_tabs_and_panels() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );

		add_filter( 'frontblocks_settings_tabs', array( $this, 'add_test_settings_tab' ) );
		add_action( 'frontblocks_settings_tab_panels', array( $this, 'render_test_settings_tab_panel' ) );
		$this->settings->register_settings();

		ob_start();
		$this->settings->render_page();
		$rendered = ob_get_clean();

		$this->assertStringContainsString( 'data-tab-target="test-extension"', $rendered );
		$this->assertStringContainsString( 'data-tab-panel="test-extension"', $rendered );
		$this->assertStringContainsString( 'Test extension panel', $rendered );
		$this->assertStringNotContainsString( 'data-tab-target="popups"', $rendered );
		$this->assertStringContainsString( 'name="frontblocks_settings[enable_popups]"', $rendered );
		$this->assertStringContainsString( '>Social Login<', $rendered );
		$this->assertStringNotContainsString( '>Google Sign-In<', $rendered );
		$this->assertLessThan(
			strpos( $rendered, 'name="frontblocks_settings[enable_testimonials]"' ),
			strpos( $rendered, 'name="frontblocks_settings[enable_popups]"' ),
			'PRO optional features should be displayed before free optional features.'
		);
	}

	/**
	 * Add a tab used by test_settings_tab_extensions_render_matching_tabs_and_panels().
	 *
	 * @param array $tabs Registered settings tabs.
	 * @return array
	 */
	public function add_test_settings_tab( $tabs ) {
		$tabs[] = array(
			'id'    => 'test-extension',
			'label' => 'Test extension',
		);

		return $tabs;
	}

	/**
	 * Render the panel used by test_settings_tab_extensions_render_matching_tabs_and_panels().
	 *
	 * @return void
	 */
	public function render_test_settings_tab_panel() {
		echo '<div class="frbl-tab-panel" data-tab-panel="test-extension" hidden>Test extension panel</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function test_enqueue_admin_styles_does_nothing_outside_the_settings_page_hook() {
		$this->settings->enqueue_admin_styles( 'edit.php' );

		$this->assertFalse( wp_style_is( 'frontblocks-admin-settings', 'enqueued' ) );
	}

	public function test_enqueue_admin_styles_enqueues_assets_on_the_settings_page_hook() {
		$this->settings->enqueue_admin_styles( 'toplevel_page_frontblocks-settings' );

		$this->assertTrue( wp_style_is( 'frontblocks-admin-settings', 'enqueued' ) );

		wp_dequeue_style( 'frontblocks-admin-settings' );
	}

	/**
	 * The inline script that drives the settings screen.
	 *
	 * @return string
	 */
	private function get_admin_inline_script() {
		$this->settings->enqueue_admin_styles( 'appearance_page_frontblocks-settings' );

		return implode( "\n", (array) wp_scripts()->get_data( 'jquery', 'after' ) );
	}

	/**
	 * Tailwind 4 class names contain a colon (tw:flex). As a CSS selector the
	 * colon must be escaped, otherwise querySelector() and closest() throw a
	 * SyntaxError, and a script that throws while loading stops running, which
	 * took the events, scroll-to-top and short description controls down with it.
	 */
	public function test_the_admin_script_has_no_class_selector_with_an_unescaped_colon() {
		$script = $this->get_admin_inline_script();

		// Single quotes, double quotes and template literals.
		$found = preg_match_all( '/(?:closest|querySelector|querySelectorAll|matches)\(\s*([\'"`])(.*?)\1/', $script, $matches );
		$this->assertGreaterThan( 5, $found, 'The script must be found, with its selectors.' );

		foreach ( $matches[2] as $selector ) {
			// Attribute values can hold anything, only classes and ids can break.
			$selector = preg_replace( '/\[[^\]]*\]/', '', $selector );

			$this->assertSame( 0, preg_match( '/[.#][A-Za-z0-9_-]+:/', $selector ), 'Selector with an unescaped colon: ' . $selector );
		}

		wp_dequeue_style( 'frontblocks-admin-settings' );
	}

	public function test_the_short_description_options_dim_the_card_that_holds_them() {
		$script = $this->get_admin_inline_script();

		$this->assertStringContainsString( "deactivateCheckbox.closest('.frbl-feature-card')", $script );
		$this->assertStringContainsString( "moveContentCheckbox.closest('.frbl-feature-card')", $script );
		// Without a license the card already looks locked (.frbl-feature-pro), so the
		// script must not dim the whole card, badge and title included, on top of it.
		$this->assertStringNotContainsString( "isLicenseValid ? '1' : '0.5'", $script );
		$this->assertStringContainsString( "moveContentWrapper.style.opacity = '';", $script );
		$this->assertStringContainsString( "deactivateWrapper.style.opacity = '';", $script );

		wp_dequeue_style( 'frontblocks-admin-settings' );
	}

	public function test_the_short_description_toggles_are_inside_the_card_the_script_looks_for() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->settings->register_settings();

		ob_start();
		$this->settings->render_page();
		$html = ob_get_clean();

		$document = new DOMDocument();
		libxml_use_internal_errors( true );
		$document->loadHTML( '<?xml encoding="utf-8" ?>' . $html );
		libxml_clear_errors();
		$xpath = new DOMXPath( $document );

		foreach ( array( 'deactivate_short_description', 'move_content_to_short_description' ) as $id ) {
			$cards = $xpath->query( '//input[@id="' . $id . '"]/ancestor::div[contains(concat(" ", normalize-space(@class), " "), " frbl-feature-card ")]' );

			$this->assertSame( 1, $cards->length, $id . ' must be inside one toggle card.' );
		}
	}
}
