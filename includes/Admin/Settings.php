<?php
/**
 * Settings page
 *
 * @package    FrontBlocks
 * @author     Closemarketing
 * @copyright  2025 Closemarketing
 * @version    1.0.0
 */

namespace FrontBlocks\Admin;

defined( 'ABSPATH' ) || exit;

use FrontBlocks\Admin\UI;
use FrontBlocks\Frontend\Staging;

/**
 * Settings class
 */
class Settings {

	/**
	 * Option key for testimonials feature.
	 *
	 * @var string
	 */
	private $option_enable_testimonials = 'enable_testimonials';

	/**
	 * Option key for reading progress bar feature.
	 *
	 * @var string
	 */
	private $option_enable_reading_progress = 'enable_reading_progress';

	/**
	 * Option key for back button feature.
	 *
	 * @var string
	 */
	private $option_enable_back_button = 'enable_back_button';

	/**
	 * Option key for scroll to top feature.
	 *
	 * @var string
	 */
	private $option_enable_scroll_top = 'enable_scroll_top';

	/**
	 * Option key for scroll to top button position.
	 *
	 * @var string
	 */
	private $option_scroll_top_position = 'scroll_top_position';

	/**
	 * Option key for scroll to top custom icon URL.
	 *
	 * @var string
	 */
	private $option_scroll_top_icon_url = 'scroll_top_icon_url';

	/**
	 * Option key for events CPT feature.
	 *
	 * @var string
	 */
	private $option_enable_events = 'enable_events';

	/**
	 * Option key for events type (cpt or posts).
	 *
	 * @var string
	 */
	private $option_events_type = 'events_type';

	/**
	 * Option key for maintenance mode feature.
	 *
	 * @var string
	 */
	private $option_enable_maintenance = 'enable_maintenance';

	/**
	 * Option key for maintenance page title.
	 *
	 * @var string
	 */
	private $option_maintenance_title = 'maintenance_title';

	/**
	 * Option key for maintenance page background image (attachment ID).
	 *
	 * @var string
	 */
	private $option_maintenance_image = 'maintenance_image';

	/**
	 * Option key for the manual staging mode toggle.
	 *
	 * @var string
	 */
	private $option_enable_staging = 'enable_staging';

	/**
	 * Option key for the address that receives every email on staging.
	 *
	 * @var string
	 */
	private $option_staging_redirect_email = 'staging_redirect_email';

	/**
	 * Option key for the hosts blocked on staging (one per line).
	 *
	 * @var string
	 */
	private $option_staging_blocked_hosts = 'staging_blocked_hosts';

	/**
	 * Option key for popups feature.
	 *
	 * @var string
	 */
	private $option_enable_popups = 'enable_popups';

	/**
	 * Option key for fluid typography feature.
	 *
	 * @var string
	 */
	private $option_enable_fluid_typography = 'enable_fluid_typography';

	/**
	 * Option key for Gutenberg in products (PRO).
	 *
	 * @var string
	 */
	private $option_enable_gutenberg = 'enable_gutenberg';

	/**
	 * Option key for Simple Prices Variable Products (PRO).
	 *
	 * @var string
	 */
	private $option_enable_simple_prices_variable_products = 'enable_simple_prices_variable_products';

	/**
	 * Option key for After Add to Cart Block (PRO).
	 *
	 * @var string
	 */
	private $option_enable_after_add_to_cart = 'enable_after_add_to_cart';

	/**
	 * Option key for deactivate short description (PRO).
	 *
	 * @var string
	 */
	private $option_deactivate_short_description = 'deactivate_short_description';

	/**
	 * Option key for move content to short description (PRO).
	 *
	 * @var string
	 */
	private $option_move_content_to_short_description = 'move_content_to_short_description';

	/**
	 * Option key for disable zoom in WooCommerce images (PRO).
	 *
	 * @var string
	 */
	private $option_disable_zoom_images = 'disable_zoom_images';

	/**
	 * Option key for add share buttons in product page (PRO).
	 *
	 * @var string
	 */
	private $option_add_share_buttons = 'add_share_buttons';

	/**
	 * Option key for deactivate product tabs (PRO).
	 *
	 * @var string
	 */
	private $option_deactivate_product_tabs = 'deactivate_product_tabs';

	/**
	 * Option key for horizontal product form layout (PRO).
	 *
	 * @var string
	 */
	private $option_horizontal_product_form = 'horizontal_product_form';

	/**
	 * Option key for enabling variant display mode per-attribute selector (PRO).
	 *
	 * @var string
	 */
	private $option_enable_variant_display_mode = 'enable_variant_display_mode';

	/**
	 * Option key for disabling coupon field in cart (PRO).
	 *
	 * @var string
	 */
	private $option_disable_cart_coupon = 'disable_cart_coupon';

	/**
	 * Option key for disabling cross-sells in cart (PRO).
	 *
	 * @var string
	 */
	private $option_disable_cart_cross_sells = 'disable_cart_cross_sells';

	/**
	 * Option key for disabling coupon form in checkout (PRO).
	 *
	 * @var string
	 */
	private $option_disable_checkout_coupon = 'disable_checkout_coupon';

	/**
	 * Option key for disabling order notes in checkout (PRO).
	 *
	 * @var string
	 */
	private $option_disable_checkout_order_notes = 'disable_checkout_order_notes';

	/**
	 * Option key for disabling login prompt in checkout (PRO).
	 *
	 * @var string
	 */
	private $option_disable_checkout_login_prompt = 'disable_checkout_login_prompt';

	/**
	 * Option key for custom post types builder (PRO).
	 *
	 * @var string
	 */
	private $option_enable_custom_post_types = 'enable_custom_post_types';

	/**
	 * Option key for full page scroll feature (PRO).
	 *
	 * @var string
	 */
	private $option_enable_fullpage_scroll = 'enable_fullpage_scroll';

	/**
	 * Option key for language banner feature (PRO).
	 *
	 * @var string
	 */
	private $option_enable_language_banner = 'enable_language_banner';

	/**
	 * Option key for checkout inline fields (PRO).
	 *
	 * @var string
	 */
	private $option_checkout_inline = 'checkout_inline';

	/**
	 * Page slug.
	 *
	 * @var string
	 */
	private $page_slug = self::PAGE_SLUG;

	/**
	 * Is license valid.
	 *
	 * @var bool
	 */
	private $is_license_valid = false;

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Check license via FrontBlocks PRO helper function.
		$this->is_license_valid = function_exists( 'frblp_is_license_valid' ) && frblp_is_license_valid();

		// Before WordPress adds the entries of the post types shown in this menu (priority 10),
		// so the settings come first and the menu opens them.
		add_action( 'admin_menu', array( $this, 'register_menu' ), 9 );
		// After every other entry, so License closes the menu.
		add_action( 'admin_menu', array( $this, 'move_license_entry_last' ), 98 );
		add_action( 'admin_menu', array( $this, 'redirect_legacy_url' ), 99 );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );
		add_action( 'admin_head', array( $this, 'add_menu_icon_styles' ) );
	}

	/**
	 * Add menu icon styles.
	 *
	 * @return void
	 */
	public function add_menu_icon_styles() {
		?>
		<style>
		#toplevel_page_frontblocks-settings .wp-menu-image img,
		#toplevel_page_frontblocks-settings .wp-menu-image svg {
			width: 20px !important;
			height: 20px !important;
			max-width: 20px !important;
			max-height: 20px !important;
		}
		</style>
		<?php
	}

	/**
	 * Enqueue admin styles for settings page.
	 *
	 * @param string $hook Current admin page hook.
	 * @return void
	 */
	public function enqueue_admin_styles( $hook ) {
		if ( ! self::is_settings_screen( $hook ) ) {
			return;
		}

		wp_enqueue_style(
			'frontblocks-admin-settings',
			FRBL_PLUGIN_URL . 'assets/admin/settings.css',
			array(),
			FRBL_VERSION
		);

		wp_enqueue_media();

		wp_add_inline_script(
			'jquery',
			"
			document.addEventListener('DOMContentLoaded', function() {
				const deactivateCheckbox = document.getElementById('deactivate_short_description');
				const moveContentCheckbox = document.getElementById('move_content_to_short_description');
				
				if (deactivateCheckbox && moveContentCheckbox) {
					function updateMutualExclusion() {
						const deactivateWrapper = deactivateCheckbox.closest('.frbl-feature-card');
						const moveContentWrapper = moveContentCheckbox.closest('.frbl-feature-card');
						
						// Check if license is valid (not just PRO active).
						const isLicenseValid = " . ( $this->is_license_valid ? 'true' : 'false' ) . ";
						
						if (deactivateCheckbox.checked) {
							moveContentCheckbox.disabled = true;
							if (moveContentWrapper) {
								moveContentWrapper.style.opacity = '0.5';
								moveContentWrapper.style.filter = 'grayscale(100%)';
								const toggle = moveContentWrapper.querySelector('.frbl-toggle');
								if (toggle) {
									toggle.style.borderColor = '#ef4444';
									toggle.style.opacity = '0.7';
								}
							}
						} else {
							moveContentCheckbox.disabled = !isLicenseValid;
							if (moveContentWrapper) {
								// Leave the locked PRO look to the .frbl-feature-pro styles.
								moveContentWrapper.style.opacity = '';
								moveContentWrapper.style.filter = '';
								const toggle = moveContentWrapper.querySelector('.frbl-toggle');
								if (toggle) {
									toggle.style.borderColor = '';
									toggle.style.opacity = '';
								}
							}
						}
						
						if (moveContentCheckbox.checked) {
							deactivateCheckbox.disabled = true;
							if (deactivateWrapper) {
								deactivateWrapper.style.opacity = '0.5';
								deactivateWrapper.style.filter = 'grayscale(100%)';
								const toggle = deactivateWrapper.querySelector('.frbl-toggle');
								if (toggle) {
									toggle.style.borderColor = '#ef4444';
									toggle.style.opacity = '0.7';
								}
							}
						} else {
							deactivateCheckbox.disabled = !isLicenseValid;
							if (deactivateWrapper) {
								// Leave the locked PRO look to the .frbl-feature-pro styles.
								deactivateWrapper.style.opacity = '';
								deactivateWrapper.style.filter = '';
								const toggle = deactivateWrapper.querySelector('.frbl-toggle');
								if (toggle) {
									toggle.style.borderColor = '';
									toggle.style.opacity = '';
								}
							}
						}
					}
					
					deactivateCheckbox.addEventListener('change', updateMutualExclusion);
					moveContentCheckbox.addEventListener('change', updateMutualExclusion);
					
					updateMutualExclusion();
				}

				// Show/hide events type select based on toggle state.
				const eventsCheckbox = document.getElementById('enable_events');
				const eventsTypeWrapper = document.getElementById('events-type-wrapper');
				
				if (eventsCheckbox && eventsTypeWrapper) {
					// Find the parent feature card and feature content.
					const featureCard = eventsCheckbox.closest('.frbl-feature-card');
					const featureContent = featureCard ? featureCard.querySelector('.frbl-feature-content') : null;
					
					// Move the wrapper outside of frbl-feature-content but inside frbl-feature-card.
					// This ensures it appears below the entire horizontal row (icon, text, toggle).
					if (featureCard && featureContent) {
						// Check if wrapper is still inside feature-content and move it.
						if (featureContent.contains(eventsTypeWrapper)) {
							// Move it to be a direct child of feature-card, after feature-content.
							featureCard.appendChild(eventsTypeWrapper);
						}
					}
					
					function updateEventsTypeVisibility() {
						if (eventsCheckbox.checked) {
							eventsTypeWrapper.style.display = 'block';
							eventsTypeWrapper.style.width = '100%';
							eventsTypeWrapper.style.minWidth = '100%';
							eventsTypeWrapper.style.marginTop = '1rem';
							eventsTypeWrapper.style.paddingTop = '1rem';
							eventsTypeWrapper.style.paddingLeft = '1rem';
							eventsTypeWrapper.style.paddingRight = '1rem';
							eventsTypeWrapper.style.paddingBottom = '1rem';
							eventsTypeWrapper.style.borderTop = '1px solid #e5e7eb';
							eventsTypeWrapper.style.backgroundColor = '#f9fafb';
							// Set feature card to column layout.
							if (featureCard) {
								featureCard.style.display = 'flex';
								featureCard.style.flexDirection = 'column';
							}
							// Keep the feature content horizontal - never change it.
							if (featureContent) {
								featureContent.style.flexDirection = 'row';
								featureContent.style.alignItems = 'center';
								featureContent.style.justifyContent = 'space-between';
							}
						} else {
							eventsTypeWrapper.style.display = 'none';
							// Reset feature card layout.
							if (featureCard) {
								featureCard.style.display = '';
								featureCard.style.flexDirection = '';
							}
							// Keep the feature content horizontal.
							if (featureContent) {
								featureContent.style.flexDirection = 'row';
								featureContent.style.alignItems = 'center';
								featureContent.style.justifyContent = 'space-between';
							}
						}
					}
					
					// Run immediately to move the element on page load.
					if (featureCard && featureContent && featureContent.contains(eventsTypeWrapper)) {
						featureCard.appendChild(eventsTypeWrapper);
					}
					
					eventsCheckbox.addEventListener('change', updateEventsTypeVisibility);
					updateEventsTypeVisibility();
				}

				// Show/hide scroll-top sub-settings based on toggle state.
				const scrollTopCheckbox = document.getElementById('enable_scroll_top');
				const scrollTopWrapper = document.getElementById('scroll-top-settings-wrapper');

				if (scrollTopCheckbox && scrollTopWrapper) {
					const scrollTopCard = scrollTopCheckbox.closest('.frbl-feature-card');
					const scrollTopContent = scrollTopCard ? scrollTopCard.querySelector('.frbl-feature-content') : null;

					if (scrollTopCard && scrollTopContent && scrollTopContent.contains(scrollTopWrapper)) {
						scrollTopCard.appendChild(scrollTopWrapper);
					}

					function updateScrollTopVisibility() {
						if (scrollTopCheckbox.checked) {
							scrollTopWrapper.style.display = 'block';
							scrollTopWrapper.style.width = '100%';
							scrollTopWrapper.style.minWidth = '100%';
							scrollTopWrapper.style.marginTop = '1rem';
							scrollTopWrapper.style.paddingTop = '1rem';
							scrollTopWrapper.style.paddingLeft = '1rem';
							scrollTopWrapper.style.paddingRight = '1rem';
							scrollTopWrapper.style.paddingBottom = '1rem';
							scrollTopWrapper.style.borderTop = '1px solid #e5e7eb';
							scrollTopWrapper.style.backgroundColor = '#f9fafb';
							if (scrollTopCard) {
								scrollTopCard.style.display = 'flex';
								scrollTopCard.style.flexDirection = 'column';
							}
							if (scrollTopContent) {
								scrollTopContent.style.flexDirection = 'row';
								scrollTopContent.style.alignItems = 'center';
								scrollTopContent.style.justifyContent = 'space-between';
							}
						} else {
							scrollTopWrapper.style.display = 'none';
							if (scrollTopCard) {
								scrollTopCard.style.display = '';
								scrollTopCard.style.flexDirection = '';
							}
							if (scrollTopContent) {
								scrollTopContent.style.flexDirection = 'row';
								scrollTopContent.style.alignItems = 'center';
								scrollTopContent.style.justifyContent = 'space-between';
							}
						}
					}

					scrollTopCheckbox.addEventListener('change', updateScrollTopVisibility);
					updateScrollTopVisibility();

					// Media uploader for custom icon.
					const uploadBtn = document.getElementById('scroll-top-icon-upload');
					const removeBtn = document.getElementById('scroll-top-icon-remove');
					const iconInput = document.getElementById('scroll_top_icon_url');
					const iconPreview = document.getElementById('scroll-top-icon-preview');
					const iconImg = document.getElementById('scroll-top-icon-img');

					if (uploadBtn && iconInput && typeof wp !== 'undefined' && wp.media) {
						var mediaFrame;

						uploadBtn.addEventListener('click', function(e) {
							e.preventDefault();

							if (mediaFrame) {
								mediaFrame.open();
								return;
							}

							mediaFrame = wp.media({
								title: '" . esc_js( __( 'Select Icon', 'frontblocks' ) ) . "',
								button: { text: '" . esc_js( __( 'Use this image', 'frontblocks' ) ) . "' },
								multiple: false
							});

							mediaFrame.on('select', function() {
								const attachment = mediaFrame.state().get('selection').first().toJSON();
								iconInput.value = attachment.url;
								if (iconImg) { iconImg.src = attachment.url; }
								if (iconPreview) { iconPreview.style.display = ''; }
								if (removeBtn) { removeBtn.style.display = ''; }
							});

							mediaFrame.open();
						});
					}

					if (removeBtn && iconInput) {
						removeBtn.addEventListener('click', function(e) {
							e.preventDefault();
							iconInput.value = '';
							if (iconImg) { iconImg.src = ''; }
							if (iconPreview) { iconPreview.style.display = 'none'; }
							removeBtn.style.display = 'none';
						});
					}
				}

			});
			"
		);

		// Separate, isolated inline script for the maintenance mode fields: kept apart from the
		// script above so that an error there can never prevent this one from running.
		wp_add_inline_script(
			'jquery',
			"
			document.addEventListener('DOMContentLoaded', function() {
				const maintenanceCheckbox = document.getElementById('enable_maintenance');
				const maintenanceWrapper = document.getElementById('maintenance-fields-wrapper');

				if (maintenanceCheckbox && maintenanceWrapper) {
					maintenanceCheckbox.addEventListener('change', function () {
						maintenanceWrapper.style.display = maintenanceCheckbox.checked ? 'block' : 'none';
					});
				}

				// Event delegation: works even if the button is added/replaced later, and does not
				// depend on any other inline script having run successfully first.
				let mediaFrame;

				document.addEventListener('click', function (event) {
					const selectButton = event.target.closest('.frbl-maintenance-select-image');
					const removeButton = event.target.closest('.frbl-maintenance-remove-image');

					if (! selectButton && ! removeButton) {
						return;
					}

					event.preventDefault();

					const imageInput = document.getElementById('maintenance_image');
					const previewWrapper = document.querySelector('.frbl-maintenance-image-preview');
					const previewImg = previewWrapper ? previewWrapper.querySelector('img') : null;

					if (removeButton) {
						if (imageInput) {
							imageInput.value = '';
						}
						if (previewWrapper) {
							previewWrapper.style.display = 'none';
						}
						removeButton.style.display = 'none';
						return;
					}

					if (! window.wp || ! window.wp.media) {
						window.alert('" . esc_js( __( 'The media library failed to load. Please reload the page and try again.', 'frontblocks' ) ) . "');
						return;
					}

					if (mediaFrame) {
						mediaFrame.open();
						return;
					}

					mediaFrame = window.wp.media({
						title: selectButton.textContent,
						button: { text: selectButton.textContent },
						multiple: false,
						library: { type: 'image' },
					});

					mediaFrame.on('select', function () {
						const attachment = mediaFrame.state().get('selection').first().toJSON();

						if (imageInput) {
							imageInput.value = attachment.id;
						}
						if (previewImg) {
							previewImg.src = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
						}
						if (previewWrapper) {
							previewWrapper.style.display = 'block';
						}

						const currentRemoveButton = document.querySelector('.frbl-maintenance-remove-image');
						if (currentRemoveButton) {
							currentRemoveButton.style.display = '';
						}
					});

					mediaFrame.open();
				});
			});
			"
		);

		// Enqueue the WordPress media uploader for the maintenance background image field.
		wp_enqueue_media();

		// Isolated inline script for the tabbed admin shell: tab switching, bulk
		// enable/disable, discard, and "unsaved changes" tracking on the save bar.
		wp_add_inline_script(
			'jquery',
			"
				document.addEventListener('DOMContentLoaded', function() {
					var tabButtons = document.querySelectorAll('[data-tab-target]');
					var tabPanels  = document.querySelectorAll('[data-tab-panel]');
					var saveBar    = document.querySelector('.frbl-settings-save-bar');

				var wrapper  = document.querySelector('.frbl-settings-wrapper');
				var tabPages = {};
				try {
					tabPages = JSON.parse(wrapper ? wrapper.getAttribute('data-tab-pages') : '{}') || {};
				} catch (error) {
					tabPages = {};
				}

				// Highlight the FrontBlocks submenu entry of the tab being shown.
				function syncMenu(tabId) {
					var menu = document.getElementById('toplevel_page_frontblocks-settings');
					var page = tabPages[tabId];

					if (! menu || ! page) {
						return;
					}

					menu.querySelectorAll('.wp-submenu li').forEach(function (item) {
						var link  = item.querySelector('a');
						var match = false;

						if (link) {
							try {
								match = new URL(link.href, window.location.href).searchParams.get('page') === page;
							} catch (error) {
								match = false;
							}
						}

						item.classList.toggle('current', match);
						if (link) {
							link.classList.toggle('current', match);
							if (match) {
								link.setAttribute('aria-current', 'page');
							} else {
								link.removeAttribute('aria-current');
							}
						}
					});
				}

				// Point the address bar at the page of the tab, so a reload or a copied link opens it.
				// A tab without a page of its own keeps the current page and is opened by its #hash.
				function updateUrl(tabId) {
					var page = tabPages[tabId];

					if (! tabId || ! window.history || ! window.history.replaceState) {
						return;
					}

					var url = new URL(window.location.href);
					if (page) {
						url.search = '';
						url.hash = '';
						url.searchParams.set('page', page);
					} else {
						url.hash = tabId;
					}
					window.history.replaceState(null, '', url.toString());
				}

				function activateTab(tabId) {
					var found = false;

					tabPanels.forEach(function (panel) {
						var match = panel.getAttribute('data-tab-panel') === tabId;
						panel.hidden = ! match;
						found = found || match;
					});

					if (saveBar) {
						saveBar.hidden = found && ('google-signin' === tabId || 'backup' === tabId);
					}

					if (! found) {
						return;
					}

					tabButtons.forEach(function (btn) {
						if (! btn.classList.contains('frbl-tab-btn')) {
							return;
						}
						var active = btn.getAttribute('data-tab-target') === tabId;
						btn.classList.toggle('is-active', active);
						btn.setAttribute('aria-selected', active ? 'true' : 'false');
					});

					syncMenu(tabId);
				}

				tabButtons.forEach(function (btn) {
					btn.addEventListener('click', function () {
						activateTab(btn.getAttribute('data-tab-target'));
						updateUrl(btn.getAttribute('data-tab-target'));
					});
				});

				// Legacy inline links pointing at '#frontblocks_section_license'
				// (upsell notices) should open the License tab instead of jumping
				// to a hidden anchor.
				document.addEventListener('click', function (event) {
					var link = event.target.closest('a[href=\"#frontblocks_section_license\"]');
					if (link) {
						event.preventDefault();
						activateTab('license');
					}
				});

				var initialTab = 'blocks';
				var defaultTab = wrapper ? wrapper.getAttribute('data-default-tab') : '';
				if (defaultTab && document.querySelector('[data-tab-panel=\"' + defaultTab + '\"]')) {
					initialTab = defaultTab;
				}
				var hash = window.location.hash.replace('#', '');
				if (hash === 'frontblocks_section_license') {
					hash = 'license';
				}
				if (hash && document.querySelector('[data-tab-panel=\"' + hash + '\"]')) {
					initialTab = hash;
				}
				activateTab(initialTab);

				// A link to a tab with a #hash, followed while the screen is open.
				window.addEventListener('hashchange', function () {
					var next = window.location.hash.replace('#', '');
					if (next === 'frontblocks_section_license') {
						next = 'license';
					}
					if (next && document.querySelector('[data-tab-panel=\"' + next + '\"]')) {
						activateTab(next);
					}
				});

				// Keep the active tab across a save (WordPress redirects back to
				// the referring URL after options.php processes the form).
				var form = document.getElementById('frbl-settings-form');
				var referer = form ? form.querySelector('input[name=\"_wp_http_referer\"]') : null;

				if (form && referer) {
					form.addEventListener('submit', function () {
						var active = document.querySelector('.frbl-tab-btn.is-active');
						var tabId  = active ? active.getAttribute('data-tab-target') : initialTab;
						var url    = referer.value.split('#')[0];
						var page   = tabPages[tabId];

						// Return to the page of the active tab, so the URL and the tab match.
						if (page) {
							try {
								var parsed = new URL(url, window.location.href);
								parsed.searchParams.set('page', page);
								url = parsed.pathname + parsed.search;
							} catch (error) {
								page = '';
							}
						}

						referer.value = page ? url : url + '#' + tabId;
					});
				}

				// Bulk enable/disable within the active tab.
				document.querySelectorAll('[data-bulk-action]').forEach(function (btn) {
					btn.addEventListener('click', function () {
						var panel = btn.closest('[data-tab-panel]');
						if (! panel) {
							return;
						}
						var enable = btn.getAttribute('data-bulk-action') === 'enable';
						panel.querySelectorAll('input[type=\"checkbox\"]:not(:disabled)').forEach(function (checkbox) {
							if (checkbox.checked !== enable) {
								checkbox.checked = enable;
								checkbox.dispatchEvent(new Event('change', { bubbles: true }));
							}
						});
					});
				});

				// 'Unsaved changes' indicator on the sticky save bar.
				var saveStatus = document.querySelector('[data-save-status]');
				var savedText    = " . wp_json_encode( __( 'All changes saved.', 'frontblocks' ) ) . ';
				var unsavedText  = ' . wp_json_encode( __( 'Unsaved changes — applied on the front end immediately after saving.', 'frontblocks' ) ) . ";

				function markDirty() {
					if (saveStatus) {
						saveStatus.textContent = unsavedText;
					}
				}

				if (form && saveStatus) {
					form.addEventListener('change', markDirty);
					form.addEventListener('input', markDirty);

					form.addEventListener('reset', function () {
						setTimeout(function () {
							form.querySelectorAll('input[type=\"checkbox\"]').forEach(function (checkbox) {
								checkbox.dispatchEvent(new Event('change', { bubbles: true }));
							});
							saveStatus.textContent = savedText;
						}, 0);
					});
				}
			});
			"
		);

		// Enqueue script for custom post types if PRO is active and license is valid.
		if ( frbl_is_pro_active() && $this->is_license_valid ) {
			wp_enqueue_script(
				'frontblocks-cpt-admin',
				FRBL_PLUGIN_URL . 'assets/admin/custom-post-types.js',
				array( 'jquery' ),
				FRBL_VERSION,
				true
			);

			wp_localize_script(
				'frontblocks-cpt-admin',
				'frontblocksCpt',
				array(
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'nonce'   => wp_create_nonce( 'frontblocks_create_cpt' ),
					'i18n'    => array(
						'creating' => __( 'Creating...', 'frontblocks' ),
						'error'    => __( 'Error creating post type. Please try again.', 'frontblocks' ),
						'success'  => __( 'Post type created successfully!', 'frontblocks' ),
					),
				)
			);
		}
	}

	/**
	 * Slug of the settings page, and of its first tab.
	 *
	 * @since 1.5.6
	 * @var string
	 */
	const PAGE_SLUG = 'frontblocks-settings';

	/**
	 * Tab that opens when none is requested.
	 *
	 * @since 1.5.6
	 * @var string
	 */
	const DEFAULT_TAB = 'blocks';

	/**
	 * Capability needed to open the settings screen and its menu.
	 *
	 * @since 1.5.6
	 * @var string
	 */
	const CAPABILITY = 'edit_theme_options';

	/**
	 * Slug of the menu page that opens a tab.
	 *
	 * The first tab uses the slug of the menu itself, every other tab adds its id.
	 *
	 * @since 1.5.6
	 * @param string $tab Tab id, empty for the first tab.
	 * @return string
	 */
	public static function get_page_slug( $tab = '' ) {
		$tab = sanitize_key( $tab );

		return '' === $tab || self::DEFAULT_TAB === $tab ? self::PAGE_SLUG : self::PAGE_SLUG . '-' . $tab;
	}

	/**
	 * Tab id behind the slug of a menu page.
	 *
	 * @since 1.5.6
	 * @param string $page Menu page slug.
	 * @return string The tab id, or an empty string when the slug is not a settings page.
	 */
	public static function get_tab_from_page( $page ) {
		if ( ! is_string( $page ) ) {
			return '';
		}

		if ( self::PAGE_SLUG === $page ) {
			return self::DEFAULT_TAB;
		}

		$prefix = self::PAGE_SLUG . '-';

		return 0 === strpos( $page, $prefix ) ? substr( $page, strlen( $prefix ) ) : '';
	}

	/**
	 * URL of the settings screen, optionally on a given tab.
	 *
	 * Use it instead of building the URL by hand, so a link keeps working wherever the menu is.
	 *
	 * @since 1.5.6
	 * @param string $tab Tab id, empty for the first tab.
	 * @return string
	 */
	public static function get_settings_url( $tab = '' ) {
		return admin_url( 'admin.php?page=' . self::get_page_slug( $tab ) );
	}

	/**
	 * Whether an admin screen ID (or hook suffix) is one of the settings screens.
	 *
	 * It matches the screens of every tab, and the one the page had under Appearance.
	 *
	 * @since 1.5.6
	 * @param mixed $screen_id Screen ID or hook suffix.
	 * @return bool
	 */
	public static function is_settings_screen( $screen_id ) {
		if ( ! is_string( $screen_id ) ) {
			return false;
		}

		// The page slug, or the page slug and a tab id, alone or after the "<menu>_page_" prefix of a hook.
		$pattern = '/^(?:[a-z0-9_-]+_page_)?' . preg_quote( self::PAGE_SLUG, '/' ) . '(?:-[a-z0-9_-]+)?$/';

		return 1 === preg_match( $pattern, $screen_id );
	}

	/**
	 * Slug of the menu page of a tab, when the tab gets one.
	 *
	 * The menu and the tab script both follow this rule, so the script never points
	 * the address bar at a page that was not registered.
	 *
	 * @since 1.5.6
	 * @param mixed $tab Tab definition, as returned by the frontblocks_settings_tabs filter.
	 * @return string The page slug, or an empty string when the tab has no menu page.
	 */
	private static function get_tab_menu_page( $tab ) {
		if ( ! is_array( $tab ) || ! isset( $tab['id'], $tab['label'] ) || ! is_string( $tab['id'] ) || ! is_string( $tab['label'] ) || '' === sanitize_key( $tab['id'] ) ) {
			return '';
		}

		// A companion plugin can keep a tab out of the menu with 'menu' => false.
		if ( isset( $tab['menu'] ) && false === $tab['menu'] ) {
			return '';
		}

		return self::get_page_slug( $tab['id'] );
	}

	/**
	 * Move the License entry to the end of the FrontBlocks menu.
	 *
	 * The post types shown in the menu (Testimonials, Events, Popups) are added by
	 * WordPress after the settings tabs, so License would end up in the middle.
	 *
	 * @since 1.5.6
	 * @return void
	 */
	public function move_license_entry_last() {
		self::move_tab_entry_last( 'license' );
	}

	/**
	 * Move the menu entry of a tab to the end of the FrontBlocks menu.
	 *
	 * Tabs that belong at the end (Backup, License) use it once WordPress has added the
	 * entries of the post types shown in the menu, which would otherwise come after them.
	 *
	 * @since 1.5.6
	 * @param string $tab_id Tab id.
	 * @return void
	 */
	public static function move_tab_entry_last( $tab_id ) {
		global $submenu;

		if ( empty( $submenu[ self::PAGE_SLUG ] ) || ! is_array( $submenu[ self::PAGE_SLUG ] ) ) {
			return;
		}

		$slug = self::get_page_slug( $tab_id );
		foreach ( $submenu[ self::PAGE_SLUG ] as $position => $entry ) {
			if ( isset( $entry[2] ) && $slug === $entry[2] ) {
				unset( $submenu[ self::PAGE_SLUG ][ $position ] );
				$submenu[ self::PAGE_SLUG ][] = $entry; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Reorders the entries of this plugin's own menu.
				return;
			}
		}
	}

	/**
	 * Register the FrontBlocks menu, with a submenu for each tab.
	 *
	 * @return void
	 */
	public function register_menu() {
		$icon_path = FRBL_PLUGIN_PATH . 'assets/admin/icons/icon-menu.svg';
		$icon      = file_exists( $icon_path ) ? FRBL_PLUGIN_URL . 'assets/admin/icons/icon-menu.svg' : 'dashicons-block-default';

		// The page callback goes on the first submenu, so the page is not rendered twice.
		add_menu_page(
			__( 'FrontBlocks Settings', 'frontblocks' ),
			__( 'FrontBlocks', 'frontblocks' ),
			self::CAPABILITY,
			self::PAGE_SLUG,
			'',
			$icon,
			60.5
		);

		$entries = array();
		foreach ( $this->get_tabs() as $tab ) {
			$page = self::get_tab_menu_page( $tab );

			if ( '' !== $page && ! isset( $entries[ $page ] ) ) {
				$entries[ $page ] = $tab['label'];
			}
		}

		// The page of the menu itself always gets the first entry, even when a filter
		// removes or hides the first tab, so its URL never opens an empty page.
		if ( ! isset( $entries[ self::PAGE_SLUG ] ) ) {
			$entries = array( self::PAGE_SLUG => __( 'Settings', 'frontblocks' ) ) + $entries;
		}

		foreach ( $entries as $page => $label ) {
			add_submenu_page(
				self::PAGE_SLUG,
				/* translators: %s: name of the settings tab, for example Backup */
				sprintf( __( 'FrontBlocks: %s', 'frontblocks' ), $label ),
				$label,
				self::CAPABILITY,
				$page,
				array( $this, 'render_page' )
			);
		}
	}

	/**
	 * Send the old settings URL, under Appearance, to the FrontBlocks menu.
	 *
	 * Bookmarks, links in other plugins and the notices of older versions point at
	 * themes.php?page=frontblocks-settings. The query arguments and the #tab of the
	 * old link are kept, so a link that opened a tab or showed a notice still does.
	 *
	 * @since 1.5.6
	 * @return void
	 */
	public function redirect_legacy_url() {
		global $pagenow;

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only reads the page being asked for, nothing is processed.
		$page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

		if ( 'themes.php' !== $pagenow || self::PAGE_SLUG !== $page || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		// A form still posting to the old URL would lose its data in a redirect, so only links are sent on.
		$method = isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
		if ( 'GET' !== $method && 'HEAD' !== $method ) {
			return;
		}

		$args = array();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only forwards sanitized values to the new URL.
		foreach ( $_GET as $key => $value ) {
			if ( 'page' !== $key && is_string( $value ) ) {
				$args[ sanitize_key( $key ) ] = sanitize_text_field( wp_unslash( $value ) );
			}
		}

		// The values are encoded, as add_query_arg() does not, so '&', '#', '=' and '+' survive.
		wp_safe_redirect( add_query_arg( array_map( 'rawurlencode', $args ), self::get_settings_url() ) );
		exit;
	}

	/**
	 * Register settings, sections and fields.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			'frontblocks_settings',
			'frontblocks_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);

		// Register license setting group for FrontBlocks PRO.
		global $frblp_license;
		if ( $frblp_license && class_exists( '\Closemarketing\WPLicenseManager\License' ) ) {
			// Register each individual license field.
			register_setting(
				'frontblocks-pro_license',
				'frontblocks-pro_license_apikey',
				array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				)
			);

			register_setting(
				'frontblocks-pro_license',
				'frontblocks-pro_license_deactivate_checkbox',
				array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				)
			);

			// Hook into admin_init to process license activation/deactivation.
			add_action(
				'admin_init',
				function () use ( $frblp_license ) {
					// Check if license form was submitted and verify nonce.
					if ( isset( $_POST['option_page'], $_POST['_wpnonce'] ) && 'frontblocks-pro_license' === $_POST['option_page'] && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'frontblocks-pro_license-options' ) ) {
						if ( isset( $_POST['submit_license'] ) ) {
							// Build input array for validate_license.
							$input = array(
								'frontblocks-pro_license_apikey'              => isset( $_POST['frontblocks-pro_license_apikey'] ) ? sanitize_text_field( wp_unslash( $_POST['frontblocks-pro_license_apikey'] ) ) : '',
								'frontblocks-pro_license_deactivate_checkbox' => isset( $_POST['frontblocks-pro_license_deactivate_checkbox'] ) ? sanitize_text_field( wp_unslash( $_POST['frontblocks-pro_license_deactivate_checkbox'] ) ) : '',
							);

							// Call the license validation.
							$frblp_license->validate_license( $input );
						}
					}
				},
				15
			);
		}

		// Always Active Blocks section.
		add_settings_section(
			'frontblocks_section_active_blocks',
			__( 'Active Blocks & Features', 'frontblocks' ),
			array( $this, 'section_active_blocks_callback' ),
			$this->page_slug
		);

		add_settings_section(
			'frontblocks_section_features',
			__( 'Optional Features', 'frontblocks' ),
			array( $this, 'section_features_callback' ),
			$this->page_slug
		);

		add_settings_field(
			$this->option_enable_testimonials,
			__( 'Enable testimonials', 'frontblocks' ),
			array( $this, 'field_enable_testimonials' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_enable_reading_progress,
			__( 'Enable reading progress bar', 'frontblocks' ),
			array( $this, 'field_enable_reading_progress' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_enable_back_button,
			__( 'Enable Back Button', 'frontblocks' ),
			array( $this, 'field_enable_back_button' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_enable_scroll_top,
			__( 'Enable Scroll to Top', 'frontblocks' ),
			array( $this, 'field_enable_scroll_top' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_enable_events,
			__( 'Enable Events', 'frontblocks' ),
			array( $this, 'field_enable_events' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_enable_fluid_typography,
			__( 'Enable Fluid Typography', 'frontblocks' ),
			array( $this, 'field_enable_fluid_typography' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		do_action( 'frontblocks_register_settings' );

		// Maintenance Mode section (own full-width section, needs room for title + image fields).
		add_settings_section(
			'frontblocks_section_maintenance',
			__( 'Maintenance Mode', 'frontblocks' ),
			array( $this, 'section_maintenance_callback' ),
			$this->page_slug
		);

		add_settings_field(
			$this->option_enable_maintenance,
			__( 'Enable Maintenance Mode', 'frontblocks' ),
			array( $this, 'field_enable_maintenance' ),
			$this->page_slug,
			'frontblocks_section_maintenance'
		);

		// Staging Mode section (shown in the Maintenance tab, below Maintenance Mode).
		add_settings_section(
			'frontblocks_section_staging',
			__( 'Staging Mode', 'frontblocks' ),
			array( $this, 'section_staging_callback' ),
			$this->page_slug
		);

		add_settings_field(
			$this->option_enable_staging,
			__( 'Enable staging mode', 'frontblocks' ),
			array( $this, 'field_enable_staging' ),
			$this->page_slug,
			'frontblocks_section_staging'
		);

		// Locked preview of the PRO staging options. With a valid license FrontBlocks PRO
		// adds its own fields to this section instead.
		if ( ! $this->is_license_valid ) {
			add_settings_field(
				'staging_pro_teaser',
				__( 'Staging Mode PRO', 'frontblocks' ),
				array( $this, 'field_staging_pro_teaser' ),
				$this->page_slug,
				'frontblocks_section_staging'
			);
		}

		// Cookie Notice is no longer a configurable section here — it moved to
		// FrontConsent. Its settings tab (see render_cookie_notice_promo_tab())
		// is now a static promo panel, not backed by the Settings API.

		// PRO Features section.
		add_settings_section(
			'frontblocks_section_woocommerce_features',
			__( 'WooCommerce Features', 'frontblocks' ),
			array( $this, 'section_woo_features_callback' ),
			$this->page_slug
		);

		add_settings_field(
			$this->option_enable_gutenberg,
			__( 'Enable Gutenberg in Products', 'frontblocks' ),
			array( $this, 'field_enable_gutenberg' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_enable_simple_prices_variable_products,
			__( 'Enable Simple Prices Variable Products', 'frontblocks' ),
			array( $this, 'field_enable_simple_prices_variable_products' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_enable_after_add_to_cart,
			__( 'Enable After Add to Cart Block', 'frontblocks' ),
			array( $this, 'field_enable_after_add_to_cart' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_deactivate_short_description,
			__( 'Deactivate Short Description', 'frontblocks' ),
			array( $this, 'field_deactivate_short_description' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_move_content_to_short_description,
			__( 'Move Content to Short Description', 'frontblocks' ),
			array( $this, 'field_move_content_to_short_description' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_disable_zoom_images,
			__( 'Disable Zoom in Product Images', 'frontblocks' ),
			array( $this, 'field_disable_zoom_images' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_add_share_buttons,
			__( 'Add Share Buttons in Product Page', 'frontblocks' ),
			array( $this, 'field_add_share_buttons' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_deactivate_product_tabs,
			__( 'Deactivate Product Tabs', 'frontblocks' ),
			array( $this, 'field_deactivate_product_tabs' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_horizontal_product_form,
			__( 'Horizontal Product Form Layout', 'frontblocks' ),
			array( $this, 'field_horizontal_product_form' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_enable_variant_display_mode,
			__( 'Variant Display Mode', 'frontblocks' ),
			array( $this, 'field_enable_variant_display_mode' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_disable_cart_coupon,
			__( 'Disable Coupon Field in Cart', 'frontblocks' ),
			array( $this, 'field_disable_cart_coupon' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_disable_cart_cross_sells,
			__( 'Disable Cross-Sells in Cart', 'frontblocks' ),
			array( $this, 'field_disable_cart_cross_sells' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_disable_checkout_coupon,
			__( 'Disable Coupon Field in Checkout', 'frontblocks' ),
			array( $this, 'field_disable_checkout_coupon' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_disable_checkout_order_notes,
			__( 'Disable Order Notes in Checkout', 'frontblocks' ),
			array( $this, 'field_disable_checkout_order_notes' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_disable_checkout_login_prompt,
			__( 'Disable Login Prompt in Checkout', 'frontblocks' ),
			array( $this, 'field_disable_checkout_login_prompt' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		add_settings_field(
			$this->option_enable_fullpage_scroll,
			__( 'Enable Full Page Scroll', 'frontblocks' ),
			array( $this, 'field_enable_fullpage_scroll' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_enable_language_banner,
			__( 'Enable Language Banner', 'frontblocks' ),
			array( $this, 'field_enable_language_banner' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_enable_popups,
			__( 'Enable Popups', 'frontblocks' ),
			array( $this, 'field_enable_popups' ),
			$this->page_slug,
			'frontblocks_section_features'
		);

		add_settings_field(
			$this->option_checkout_inline,
			__( 'Checkout Inline Fields', 'frontblocks' ),
			array( $this, 'field_checkout_inline' ),
			$this->page_slug,
			'frontblocks_section_woocommerce_features'
		);

		// Custom Post Types section (PRO).
		if ( frbl_is_pro_active() ) {
			add_settings_section(
				'frontblocks_section_custom_post_types',
				__( 'Custom Post Types', 'frontblocks' ),
				array( $this, 'section_custom_post_types_callback' ),
				$this->page_slug
			);

			add_settings_field(
				$this->option_enable_custom_post_types,
				__( 'Enable Custom Post Types Builder', 'frontblocks' ),
				array( $this, 'field_enable_custom_post_types' ),
				$this->page_slug,
				'frontblocks_section_custom_post_types'
			);
		}

		// Note: License section is rendered separately outside the main form.
		// See render_license_section() method called from render_page().
	}

	/**
	 * Tabs of the settings screen, which are also the entries of the submenu.
	 *
	 * @since 1.5.6
	 * @param array $counts Tab id => array( toggles on, toggles total ), to show next to a tab. The settings fields they come from exist once the page renders, not when the menu is registered.
	 * @return array
	 */
	private function get_tabs( $counts = array() ) {
		$tabs = array(
			array(
				'id'    => 'blocks',
				'label' => __( 'Blocks', 'frontblocks' ),
			),
			array(
				'id'    => 'pro',
				'label' => __( 'PRO blocks', 'frontblocks' ),
			),
			array(
				'id'    => 'optional',
				'label' => __( 'Optional features', 'frontblocks' ),
			),
			array(
				'id'    => 'image-management',
				'label' => __( 'Image Management', 'frontblocks' ),
			),
			array(
				'id'    => 'maintenance',
				'label' => __( 'Maintenance', 'frontblocks' ),
			),
			array(
				'id'    => 'woocommerce',
				'label' => __( 'WooCommerce', 'frontblocks' ),
			),
			array(
				'id'    => 'cookies',
				'label' => __( 'Cookie Notice', 'frontblocks' ),
			),
			array(
				'id'    => 'google-signin',
				'label' => __( 'Social Login', 'frontblocks' ),
			),
			array(
				'id'    => 'cpt',
				'label' => __( 'Post types', 'frontblocks' ),
			),
			array(
				'id'    => 'license',
				'label' => __( 'License', 'frontblocks' ),
			),
		);

		foreach ( $tabs as $index => $tab ) {
			if ( isset( $counts[ $tab['id'] ] ) ) {
				$tabs[ $index ]['on']    = $counts[ $tab['id'] ][0];
				$tabs[ $index ]['total'] = $counts[ $tab['id'] ][1];
			}
		}

		/**
		 * Filters the settings tabs displayed in the FrontBlocks admin screen.
		 *
		 * Companion plugins can add a tab by appending an array with an `id` and
		 * `label` key, then render its matching panel on
		 * `frontblocks_settings_tab_panels`. Every tab also gets an entry in the
		 * FrontBlocks menu. Add `'menu' => false` to keep a tab out of it.
		 *
		 * @since 1.5.3
		 * @param array $tabs Settings tabs.
		 */
		$tabs = apply_filters( 'frontblocks_settings_tabs', $tabs );

		return is_array( $tabs ) ? $tabs : array();
	}

	/**
	 * Render settings page.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		global $wp_settings_sections;

		$sections    = isset( $wp_settings_sections[ $this->page_slug ] ) ? (array) $wp_settings_sections[ $this->page_slug ] : array();
		$has_cpt_tab = false;

		foreach ( $sections as $section ) {
			if ( 'frontblocks_section_custom_post_types' === $section['id'] ) {
				$has_cpt_tab = true;
				break;
			}
		}

		list( $features_on, $features_total ) = $this->count_section_toggles( 'frontblocks_section_features' );
		list( $woo_on, $woo_total )           = $this->count_section_toggles( 'frontblocks_section_woocommerce_features' );

		$tabs = $this->get_tabs(
			array(
				'optional'    => array( $features_on, $features_total ),
				'woocommerce' => array( $woo_on, $woo_total ),
			)
		);

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only reads which tab to open first, nothing is processed.
		$requested_page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : self::PAGE_SLUG;
		$default_tab    = self::get_tab_from_page( $requested_page );
		$tab_pages      = array();
		foreach ( $tabs as $tab ) {
			// Only the tabs with a page of their own in the menu, so a reload of the address bar opens a registered page.
			$tab_page = self::get_tab_menu_page( $tab );
			if ( '' !== $tab_page ) {
				$tab_pages[ $tab['id'] ] = $tab_page;
			}
		}
		?>
		<div class="frbl-settings-wrapper" data-default-tab="<?php echo esc_attr( $default_tab ); ?>" data-tab-pages="<?php echo esc_attr( wp_json_encode( $tab_pages ) ); ?>">
			<div class="frbl-admin-header">
				<div class="frbl-admin-header-top">
					<div class="frbl-admin-title-group">
						<h1><?php esc_html_e( 'FrontBlocks', 'frontblocks' ); ?></h1>
						<span class="frbl-admin-subtitle"><?php esc_html_e( 'Settings', 'frontblocks' ); ?></span>
					</div>
					<span class="frbl-version-chip">v<?php echo esc_html( FRBL_VERSION ); ?></span>
					<div class="frbl-header-spacer"></div>
					<?php $this->render_license_badge(); ?>
				</div>
				<div class="frbl-tabs" role="tablist">
					<?php foreach ( $tabs as $tab ) : ?>
						<button type="button" class="frbl-tab-btn" data-tab-target="<?php echo esc_attr( $tab['id'] ); ?>" role="tab" aria-selected="false">
							<span><?php echo esc_html( $tab['label'] ); ?></span>
							<?php if ( isset( $tab['total'] ) ) : ?>
								<span class="frbl-tab-count"><?php echo esc_html( $tab['on'] . '/' . $tab['total'] ); ?></span>
							<?php endif; ?>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="frbl-admin-body">
				<?php
				// Show success message after settings are saved.
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag, nothing is processed.
				if ( isset( $_GET['settings-updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ) ) :
					?>
					<div style="background-color: #f0fdf4; border-left: 4px solid #4ade80; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1.5rem; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);">
						<div class="tw:flex">
							<div class="tw:flex-shrink-0">
								<svg class="tw:h-5 tw:w-5" style="color: #4ade80;" viewBox="0 0 20 20" fill="currentColor">
									<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
								</svg>
							</div>
							<div class="tw:ml-3">
								<p class="tw:text-sm tw:font-medium" style="color: #15803d; margin: 0;">
									<?php esc_html_e( 'Changes saved successfully', 'frontblocks' ); ?>
								</p>
							</div>
						</div>
					</div>
					<?php
				endif;

				// Show error message if saving failed.
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag, nothing is processed.
				if ( isset( $_GET['settings-error'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-error'] ) ) ) :
					?>
					<div style="background-color: #fef2f2; border-left: 4px solid #f87171; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1.5rem; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);">
						<div class="tw:flex">
							<div class="tw:flex-shrink-0">
								<svg class="tw:h-5 tw:w-5" style="color: #f87171;" viewBox="0 0 20 20" fill="currentColor">
									<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
								</svg>
							</div>
							<div class="tw:ml-3">
								<p class="tw:text-sm tw:font-medium" style="color: #991b1b; margin: 0;">
									<?php esc_html_e( 'Failed to save changes. Please try again.', 'frontblocks' ); ?>
								</p>
							</div>
						</div>
					</div>
					<?php
				endif;

				// Show license activated message.
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag, nothing is processed.
				if ( isset( $_GET['license_activated'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['license_activated'] ) ) ) :
					?>
					<div style="background-color: #f0fdf4; border-left: 4px solid #4ade80; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1.5rem; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);">
						<div class="tw:flex">
							<div class="tw:flex-shrink-0">
								<svg class="tw:h-5 tw:w-5" style="color: #4ade80;" viewBox="0 0 20 20" fill="currentColor">
									<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
								</svg>
							</div>
							<div class="tw:ml-3">
								<p class="tw:text-sm tw:font-medium" style="color: #15803d; margin: 0;">
									<?php esc_html_e( 'License activated successfully!', 'frontblocks' ); ?>
								</p>
							</div>
						</div>
					</div>
					<?php
				endif;

				// Show license deactivated message.
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag, nothing is processed.
				if ( isset( $_GET['license_deactivated'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['license_deactivated'] ) ) ) :
					?>
					<div style="background-color: #fffbeb; border-left: 4px solid #fbbf24; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1.5rem; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);">
						<div class="tw:flex">
							<div class="tw:flex-shrink-0">
								<svg class="tw:h-5 tw:w-5" style="color: #fbbf24;" viewBox="0 0 20 20" fill="currentColor">
									<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
								</svg>
							</div>
							<div class="tw:ml-3">
								<p class="tw:text-sm tw:font-medium" style="color: #92400e; margin: 0;">
									<?php esc_html_e( 'License deactivated successfully.', 'frontblocks' ); ?>
								</p>
							</div>
						</div>
					</div>
					<?php
				endif;

				// Show license error message.
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag, nothing is processed.
				if ( isset( $_GET['license_error'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['license_error'] ) ) ) :
					// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only error message, escaped on output.
					$error_msg = isset( $_GET['error_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['error_msg'] ) ) : '';
					?>
					<div style="background-color: #fef2f2; border-left: 4px solid #f87171; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1.5rem; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);">
						<div class="tw:flex">
							<div class="tw:flex-shrink-0">
								<svg class="tw:h-5 tw:w-5" style="color: #f87171;" viewBox="0 0 20 20" fill="currentColor">
									<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
								</svg>
							</div>
							<div class="tw:ml-3">
								<p class="tw:text-sm tw:font-medium" style="color: #991b1b; margin: 0;">
									<?php
									if ( ! empty( $error_msg ) ) {
										echo esc_html__( 'Failed to activate license: ', 'frontblocks' ) . '<br><strong>' . esc_html( $error_msg ) . '</strong>';
									} else {
										esc_html_e( 'Failed to activate license. Please check your license key and try again.', 'frontblocks' );
									}
									?>
								</p>
							</div>
						</div>
					</div>
					<?php
				endif;
				?>

				<!-- Settings Form -->
				<form method="post" action="options.php" id="frbl-settings-form">
					<?php settings_fields( 'frontblocks_settings' ); ?>

					<div class="frbl-tab-panel" data-tab-panel="blocks">
						<?php $this->render_blocks_tab(); ?>
					</div>

					<div class="frbl-tab-panel" data-tab-panel="pro" hidden>
						<?php $this->render_pro_blocks_tab(); ?>
					</div>

					<div class="frbl-tab-panel" data-tab-panel="optional" hidden>
						<div class="frbl-tab-panel-head">
							<div>
								<h2><?php esc_html_e( 'Optional features', 'frontblocks' ); ?></h2>
								<p><?php esc_html_e( 'Site-wide behaviours that are not blocks — progress bars, buttons and typography.', 'frontblocks' ); ?></p>
							</div>
							<?php if ( $features_total > 0 ) : ?>
								<div class="frbl-bulk-actions">
									<button type="button" class="frbl-btn-outline" data-bulk-action="enable"><?php esc_html_e( 'Enable all', 'frontblocks' ); ?></button>
									<button type="button" class="frbl-btn-ghost" data-bulk-action="disable"><?php esc_html_e( 'Disable all', 'frontblocks' ); ?></button>
								</div>
							<?php endif; ?>
						</div>
						<?php $this->render_section_if_exists( $sections, 'frontblocks_section_features' ); ?>
					</div>

					<div class="frbl-tab-panel" data-tab-panel="image-management" hidden>
						<?php $this->render_section_if_exists( $sections, 'frontblocks_section_image_management' ); ?>
					</div>

					<div class="frbl-tab-panel" data-tab-panel="maintenance" hidden>
						<?php $this->render_section_if_exists( $sections, 'frontblocks_section_maintenance' ); ?>
						<?php $this->render_section_if_exists( $sections, 'frontblocks_section_staging' ); ?>
					</div>

					<div class="frbl-tab-panel" data-tab-panel="woocommerce" hidden>
						<div class="frbl-tab-panel-head">
							<div>
								<h2><?php esc_html_e( 'WooCommerce', 'frontblocks' ); ?></h2>
								<p><?php esc_html_e( 'Additions and removals applied to product, cart and checkout pages.', 'frontblocks' ); ?></p>
							</div>
							<?php if ( $woo_total > 0 ) : ?>
								<div class="frbl-bulk-actions">
									<button type="button" class="frbl-btn-outline" data-bulk-action="enable"><?php esc_html_e( 'Enable all', 'frontblocks' ); ?></button>
									<button type="button" class="frbl-btn-ghost" data-bulk-action="disable"><?php esc_html_e( 'Disable all', 'frontblocks' ); ?></button>
								</div>
							<?php endif; ?>
						</div>
						<?php $this->render_section_if_exists( $sections, 'frontblocks_section_woocommerce_features' ); ?>
					</div>

					<div class="frbl-tab-panel" data-tab-panel="cookies" hidden>
						<?php $this->render_cookie_notice_promo_tab(); ?>
					</div>

					<?php if ( $has_cpt_tab ) : ?>
						<div class="frbl-tab-panel" data-tab-panel="cpt" hidden>
							<?php $this->render_section_if_exists( $sections, 'frontblocks_section_custom_post_types' ); ?>
						</div>
					<?php endif; ?>

					<!-- Submit Button -->
					<div class="frbl-settings-save-bar">
						<span class="frbl-save-status" data-save-status><?php esc_html_e( 'All changes saved.', 'frontblocks' ); ?></span>
						<div class="frbl-save-bar-spacer"></div>
						<button type="reset" class="frbl-btn-ghost" data-discard-btn><?php esc_html_e( 'Discard', 'frontblocks' ); ?></button>
						<button type="submit" class="frbl-btn-primary">
							<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
							</svg>
							<?php echo esc_html__( 'Save settings', 'frontblocks' ); ?>
						</button>
					</div>
				</form>

				<div class="frbl-tab-panel" data-tab-panel="google-signin" hidden>
					<?php
					// Rendered outside the main settings form: Google Sign-In manages
					// its own form, nonce, and save handling (see GoogleSignIn\Settings).
					$this->render_section_if_exists( $sections, 'frontblocks_section_google_signin' );
					?>
				</div>
				<?php do_action( 'frontblocks_settings_tab_panels' ); ?>

				<?php if ( ! $has_cpt_tab ) : ?>
					<div class="frbl-tab-panel" data-tab-panel="cpt" hidden>
						<?php
						$this->render_pro_upsell_card(
							__( 'Custom Post Types builder', 'frontblocks' ),
							__( 'Create and manage post types with advanced configuration options, directly from the admin panel.', 'frontblocks' ),
							'settings-cpt-tab'
						);
						?>
					</div>
				<?php endif; ?>

				<div class="frbl-tab-panel" data-tab-panel="license" id="frontblocks_section_license" hidden>
					<?php
					// Render license section (outside the settings form: it posts to its own option group).
					if ( frbl_is_pro_active() ) {
						$this->render_license_section();
					} else {
						$this->render_pro_upsell_card(
							__( 'PRO license', 'frontblocks' ),
							__( 'Install FrontBlocks PRO to manage your license key, automatic updates and priority support from here.', 'frontblocks' ),
							'settings-license-tab'
						);
					}
					?>
				</div>

				<?php $this->render_debug_section(); ?>

				<!-- Footer Info -->
				<div class="frbl-admin-footer">
					<?php
					printf(
						/* translators: %s: Close·marketing link */
						esc_html__( 'Made with ❤️ by %s', 'frontblocks' ),
						'<a href="https://close.technology/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings" target="_blank" rel="noopener noreferrer">Close·Technology</a>'
					);
					?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Find a registered settings section by id and render it, if present.
	 *
	 * @param array  $sections   All registered sections for this page (from $wp_settings_sections).
	 * @param string $section_id Section id to look for.
	 * @return void
	 */
	private function render_section_if_exists( array $sections, $section_id ) {
		foreach ( $sections as $section ) {
			if ( $section['id'] === $section_id ) {
				$this->render_settings_section( $section );
				return;
			}
		}
	}

	/**
	 * Count how many toggle fields of a section are currently enabled.
	 *
	 * @param string $section_id Section id.
	 * @return array{0:int,1:int} [enabled count, total count].
	 */
	private function count_section_toggles( $section_id ) {
		global $wp_settings_fields;

		if ( empty( $wp_settings_fields[ $this->page_slug ][ $section_id ] ) ) {
			return array( 0, 0 );
		}

		$options = get_option( 'frontblocks_settings', array() );
		$total   = 0;
		$on      = 0;

		foreach ( $wp_settings_fields[ $this->page_slug ][ $section_id ] as $field ) {
			++$total;
			if ( ! empty( $options[ $field['id'] ] ) ) {
				++$on;
			}
		}

		return array( $on, $total );
	}

	/**
	 * Render the license status badge shown in the sticky header.
	 *
	 * @return void
	 */
	private function render_license_badge() {
		if ( ! frbl_is_pro_active() ) {
			?>
			<a
				href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings-header-cta"
				target="_blank"
				rel="noopener noreferrer"
				class="frbl-license-badge frbl-license-badge--none"
			>
				<?php esc_html_e( 'Get FrontBlocks PRO', 'frontblocks' ); ?>
			</a>
			<?php
			return;
		}

		if ( $this->is_license_valid ) {
			?>
			<span class="frbl-license-badge frbl-license-badge--active">
				<span class="frbl-license-dot"></span>
				<?php esc_html_e( 'PRO license active', 'frontblocks' ); ?>
			</span>
			<?php
			return;
		}
		?>
		<span class="frbl-license-badge frbl-license-badge--inactive">
			<?php esc_html_e( 'License not active', 'frontblocks' ); ?>
		</span>
		<button type="button" class="frbl-license-manage" data-tab-target="license"><?php esc_html_e( 'Activate', 'frontblocks' ); ?></button>
		<?php
	}

	/**
	 * Render the "Blocks" tab: core blocks always available in the block editor.
	 *
	 * @return void
	 */
	private function render_blocks_tab() {
		$active_blocks = apply_filters(
			'frbl_active_blocks',
			array(
				array(
					'icon'  => 'animations',
					'title' => __( 'Animations', 'frontblocks' ),
					'desc'  => __( 'Add animations to any block using Animate.css', 'frontblocks' ),
				),
				array(
					'icon'  => 'carousel',
					'title' => __( 'Carousel/Slider', 'frontblocks' ),
					'desc'  => __( 'Transform any Grid block into a carousel or slider', 'frontblocks' ),
				),
				array(
					'icon'  => 'gallery',
					'title' => __( 'Native Gallery', 'frontblocks' ),
					'desc'  => __( 'Enhanced gallery block with carousel and masonry options', 'frontblocks' ),
				),
				array(
					'icon'  => 'sticky',
					'title' => __( 'Sticky Columns', 'frontblocks' ),
					'desc'  => __( 'Make Grid blocks sticky when scrolling', 'frontblocks' ),
				),
				array(
					'icon'  => 'insert_post',
					'title' => __( 'Insert Post Block', 'frontblocks' ),
					'desc'  => __( 'Display content from other posts, pages or custom post types', 'frontblocks' ),
				),
				array(
					'icon'  => 'counter',
					'title' => __( 'Counter Block', 'frontblocks' ),
					'desc'  => __( 'Display animated counters with start and end values', 'frontblocks' ),
				),
				array(
					'icon'  => 'reading_time',
					'title' => __( 'Reading Time Block', 'frontblocks' ),
					'desc'  => __( 'Show estimated reading time for posts', 'frontblocks' ),
				),
				array(
					'icon'  => 'stacked_images',
					'title' => __( 'Stacked Images Block', 'frontblocks' ),
					'desc'  => __( 'Display images with animated stacking effect from different directions', 'frontblocks' ),
				),
				array(
					'icon'  => 'product_categories',
					'title' => __( 'Product Categories Block', 'frontblocks' ),
					'desc'  => __( 'Display WooCommerce product categories', 'frontblocks' ),
				),
				array(
					'icon'  => 'headline_marquee',
					'title' => __( 'Headline Marquee', 'frontblocks' ),
					'desc'  => __( 'Infinite scrolling marquee effect for headline/text blocks with customizable speed', 'frontblocks' ),
				),
				array(
					'icon'  => 'svg_upload',
					'title' => __( 'SVG Uploads', 'frontblocks' ),
					'desc'  => __( 'Upload SVG files to the media library. Files are automatically sanitized to prevent security risks.', 'frontblocks' ),
				),
			)
		);
		?>
		<div class="frbl-tab-panel-head">
			<div>
				<h2><?php esc_html_e( 'Blocks & features', 'frontblocks' ); ?></h2>
				<p><?php esc_html_e( 'Core blocks available in the block editor. Always active.', 'frontblocks' ); ?></p>
			</div>
		</div>
		<div class="frbl-features-grid">
			<?php foreach ( $active_blocks as $block ) : ?>
				<?php UI::show_info_card( $block['icon'], $block['title'], $block['desc'] ); ?>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render the "PRO blocks" tab.
	 *
	 * @return void
	 */
	private function render_pro_blocks_tab() {
		$pro_blocks = apply_filters( 'frbl_pro_blocks', $this->get_default_pro_blocks() );
		?>
		<div class="frbl-tab-panel-head">
			<div>
				<h2><?php esc_html_e( 'PRO blocks', 'frontblocks' ); ?></h2>
				<p><?php esc_html_e( 'Included with your active license. Each one adds a block or an editor capability.', 'frontblocks' ); ?></p>
			</div>
		</div>
		<div class="frbl-features-grid">
			<?php foreach ( $pro_blocks as $block ) : ?>
				<?php UI::show_pro_info_card( $block['icon'], $block['title'], $block['desc'] ); ?>
			<?php endforeach; ?>
		</div>
		<?php if ( ! frbl_is_pro_active() ) : ?>
			<div class="frbl-tab-cta">
				<a
					href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings-pro-tab"
					target="_blank"
					rel="noopener noreferrer"
					class="frbl-btn-primary"
				>
					<?php esc_html_e( 'Get FrontBlocks PRO', 'frontblocks' ); ?> →
				</a>
			</div>
		<?php endif; ?>
		<?php
	}

	/**
	 * Render a generic PRO upsell card, used by tabs whose feature is entirely
	 * absent (not just unlicensed) when FrontBlocks PRO isn't installed.
	 *
	 * @param string $title        Card title.
	 * @param string $desc         Card description.
	 * @param string $utm_campaign utm_campaign value for the outbound link.
	 * @return void
	 */
	private function render_pro_upsell_card( $title, $desc, $utm_campaign ) {
		$pro_url = 'https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=' . rawurlencode( $utm_campaign );
		?>
		<div class="frbl-upsell-card">
			<span class="frbl-pro-chip">PRO</span>
			<h2><?php echo esc_html( $title ); ?></h2>
			<p><?php echo esc_html( $desc ); ?></p>
			<a href="<?php echo esc_url( $pro_url ); ?>" target="_blank" rel="noopener noreferrer" class="frbl-btn-primary">
				<?php esc_html_e( 'Get FrontBlocks PRO', 'frontblocks' ); ?> →
			</a>
		</div>
		<?php
	}

	/**
	 * Render debug section for Fluid Typography.
	 *
	 * @return void
	 */
	private function render_debug_section() {
		// Only show if Fluid Typography is enabled and user requested debug.
		$options = get_option( 'frontblocks_settings', array() );
		$enabled = ! empty( $options['enable_fluid_typography'] );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only debug flag, nothing is processed.
		if ( ! $enabled || ! isset( $_GET['frbl_debug_typography'] ) ) {
			return;
		}

		// Get GeneratePress settings.
		$gp_settings = get_option( 'generate_settings', array() );

		// Filter only font-related settings.
		$font_settings = array();
		foreach ( $gp_settings as $key => $value ) {
			if ( strpos( $key, 'font' ) !== false || strpos( $key, 'heading' ) !== false ) {
				$font_settings[ $key ] = $value;
			}
		}

		?>
		<div class="tw:mt-8 tw:p-6 tw:bg-yellow-50 tw:border tw:border-yellow-200 tw:rounded-lg">
			<h3 class="tw:text-lg tw:font-semibold tw:text-gray-900 tw:mb-4">
				🐛 Debug: Fluid Typography Settings
			</h3>
			<p class="tw:text-sm tw:text-gray-600 tw:mb-4">
				<?php echo esc_html__( 'This shows the GeneratePress font settings being used by the Fluid Typography module.', 'frontblocks' ); ?>
			</p>
			<div class="tw:bg-white tw:p-4 tw:rounded tw:border tw:border-gray-300 tw:overflow-auto" style="max-height: 400px;">
				<pre style="margin: 0; font-size: 12px;"><?php echo esc_html( print_r( $font_settings, true ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_print_r -- debug dump shown only on request. ?></pre>
			</div>
			<p class="tw:text-xs tw:text-gray-500 tw:mt-4">
				<?php
				printf(
					/* translators: %s: URL parameter */
					esc_html__( 'To hide this debug info, remove %s from the URL.', 'frontblocks' ),
					'<code>?frbl_debug_typography=1</code>'
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Active Blocks section callback.
	 *
	 * @return void
	 */
	private function section_active_blocks_callback() {
		$active_blocks = apply_filters(
			'frbl_active_blocks',
			array(
				array(
					'icon'  => 'animations',
					'title' => __( 'Animations', 'frontblocks' ),
					'desc'  => __( 'Add animations to any block using Animate.css', 'frontblocks' ),
				),
				array(
					'icon'  => 'carousel',
					'title' => __( 'Carousel/Slider', 'frontblocks' ),
					'desc'  => __( 'Transform any Grid block into a carousel or slider', 'frontblocks' ),
				),
				array(
					'icon'  => 'gallery',
					'title' => __( 'Native Gallery', 'frontblocks' ),
					'desc'  => __( 'Enhanced gallery block with carousel and masonry options', 'frontblocks' ),
				),
				array(
					'icon'  => 'sticky',
					'title' => __( 'Sticky Columns', 'frontblocks' ),
					'desc'  => __( 'Make Grid blocks sticky when scrolling', 'frontblocks' ),
				),
				array(
					'icon'  => 'insert_post',
					'title' => __( 'Insert Post Block', 'frontblocks' ),
					'desc'  => __( 'Display content from other posts, pages or custom post types', 'frontblocks' ),
				),
				array(
					'icon'  => 'counter',
					'title' => __( 'Counter Block', 'frontblocks' ),
					'desc'  => __( 'Display animated counters with start and end values', 'frontblocks' ),
				),
				array(
					'icon'  => 'reading_time',
					'title' => __( 'Reading Time Block', 'frontblocks' ),
					'desc'  => __( 'Show estimated reading time for posts', 'frontblocks' ),
				),
				array(
					'icon'  => 'stacked_images',
					'title' => __( 'Stacked Images Block', 'frontblocks' ),
					'desc'  => __( 'Display images with animated stacking effect from different directions', 'frontblocks' ),
				),
				array(
					'icon'  => 'product_categories',
					'title' => __( 'Product Categories Block', 'frontblocks' ),
					'desc'  => __( 'Display WooCommerce product categories', 'frontblocks' ),
				),
				array(
					'icon'  => 'headline_marquee',
					'title' => __( 'Headline Marquee', 'frontblocks' ),
					'desc'  => __( 'Infinite scrolling marquee effect for headline/text blocks with customizable speed', 'frontblocks' ),
				),
				array(
					'icon'  => 'svg_upload',
					'title' => __( 'SVG Uploads', 'frontblocks' ),
					'desc'  => __( 'Upload SVG files to the media library. Files are automatically sanitized to prevent security risks.', 'frontblocks' ),
				),
			)
		);

		$pro_blocks = apply_filters( 'frbl_pro_blocks', $this->get_default_pro_blocks() );

		?>
		<p class="tw:text-sm tw:text-gray-600 tw:mt-0 tw:mb-4">
			<?php echo esc_html__( 'These blocks and features are always active and available in the block editor.', 'frontblocks' ); ?>
		</p>
		<div class="frbl-features-grid">
			<?php
			foreach ( $active_blocks as $block ) {
				UI::show_info_card( $block['icon'], $block['title'], $block['desc'] );
			}

			foreach ( $pro_blocks as $block ) {
				UI::show_pro_info_card( $block['icon'], $block['title'], $block['desc'] );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Features section callback.
	 *
	 * @return void
	 */
	private function section_features_callback() {
		$license_valid = function_exists( 'frblp_is_license_valid' ) && frblp_is_license_valid();
		?>
		<p class="tw:text-sm tw:text-gray-600 tw:mt-0 tw:mb-4">
			<?php echo esc_html__( 'Enable or disable these optional features as needed.', 'frontblocks' ); ?>
		</p>
		<?php
	}

	/**
	 * Maintenance mode section callback.
	 *
	 * @return void
	 */
	private function section_maintenance_callback() {
		?>
		<p class="tw:text-sm tw:text-gray-600 tw:mt-0 tw:mb-4">
			<?php echo esc_html__( 'Show a full-screen curtain page on every URL of the site while you work on it.', 'frontblocks' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the Cookie Notice tab as a promo panel for FrontConsent.
	 *
	 * Cookie Notice's runtime module has been removed from FrontBlocks
	 * entirely — a hard cutover, not a transition — leaving only this promo
	 * panel and `includes/Admin/CookieNoticeDeprecationNotice.php`. This tab
	 * renders no settings fields, only an explanation and an install/manage
	 * call to action, so site owners who click the tab looking for cookie
	 * settings find where they actually live now.
	 *
	 * @return void
	 */
	private function render_cookie_notice_promo_tab() {
		$is_frontconsent_active = CookieNoticeDeprecationNotice::is_frontconsent_active();
		$can_install_plugins    = current_user_can( 'install_plugins' );
		?>
		<div class="frbl-tab-panel-head">
			<div>
				<h2><?php esc_html_e( 'Cookie Notice', 'frontblocks' ); ?></h2>
				<p><?php esc_html_e( 'Cookie consent now has its own dedicated plugin: FrontConsent.', 'frontblocks' ); ?></p>
			</div>
		</div>
		<div class="tw:max-w-xl tw:p-6 tw:bg-blue-50 tw:border tw:border-blue-200 tw:rounded-lg">
			<p class="tw:text-base tw:font-medium tw:text-blue-900 tw:mt-0 tw:mb-2">
				<?php esc_html_e( 'FrontConsent: cookie consent banner', 'frontblocks' ); ?>
			</p>
			<p class="tw:text-sm tw:text-blue-800 tw:mb-4">
				<?php esc_html_e( 'The configurable cookie consent banner (Accept/Reject, Google Consent Mode v2, Google Tag Manager/GA4 and other tracking integrations only loaded after consent) moved out of FrontBlocks into its own free plugin, FrontConsent, so it is easier to find and keeps improving on its own.', 'frontblocks' ); ?>
			</p>
			<?php if ( $is_frontconsent_active ) : ?>
				<p class="tw:text-sm tw:text-green-800 tw:font-medium tw:mb-4">
					<?php esc_html_e( 'FrontConsent is active on this site. Your Cookie Notice settings and stats were migrated automatically.', 'frontblocks' ); ?>
				</p>
				<a href="<?php echo esc_url( admin_url( 'options-general.php?page=frontconsent-settings' ) ); ?>" class="frbl-btn-primary">
					<?php esc_html_e( 'Manage in FrontConsent', 'frontblocks' ); ?>
				</a>
			<?php elseif ( $can_install_plugins ) : ?>
				<a href="<?php echo esc_url( CookieNoticeDeprecationNotice::get_frontconsent_action_url() ); ?>" class="frbl-btn-primary">
					<?php esc_html_e( 'Install FrontConsent', 'frontblocks' ); ?>
				</a>
				<p class="tw:text-xs tw:text-blue-700 tw:mt-3 tw:mb-0">
					<?php esc_html_e( 'Installing and activating it imports your existing Cookie Notice settings and stats from FrontBlocks automatically. Your site currently has no cookie consent banner until you do.', 'frontblocks' ); ?>
				</p>
			<?php else : ?>
				<p class="tw:text-sm tw:text-red-800 tw:font-medium tw:mb-0">
					<?php esc_html_e( 'Your site currently has no cookie consent banner. You do not have permission to install plugins — ask a site or network administrator to install and activate FrontConsent.', 'frontblocks' ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render a single settings section as a card.
	 *
	 * @param array $section Section data.
	 * @return void
	 */
	private function render_settings_section( $section ) {
		global $wp_settings_fields;

		$has_fields = isset( $wp_settings_fields[ $this->page_slug ][ $section['id'] ] );

		// Si no hay campos Y no hay callback, no renderizar nada.
		if ( ! $has_fields && ! $section['callback'] ) {
			return;
		}

		// Check if this is a section with callback only (like active_blocks).
		$is_callback_only = ! $has_fields && $section['callback'];

		// Check if this is a section that needs full width (rich fields, not a simple toggle grid).
		$is_cpt_section = in_array( $section['id'], array( 'frontblocks_section_custom_post_types', 'frontblocks_section_maintenance', 'frontblocks_section_staging', 'frontblocks_section_image_management' ), true );

		// Show PRO CTA button before the Optional Features section.
		if ( 'frontblocks_section_features' === $section['id'] && ! $this->is_license_valid ) {
			?>
			<div class="tw:mb-4">
				<a
					href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings-optional-cta"
					target="_blank"
					rel="noopener noreferrer"
					class="tw:inline-flex tw:items-center tw:border tw:border-transparent tw:text-sm tw:font-medium tw:rounded-lg tw:shadow-sm tw:transition-colors tw:duration-200"
					style="background-color: #ef4444; color: #fff; padding: 10px 20px;"
					onmouseover="this.style.backgroundColor='#dc2626'"
					onmouseout="this.style.backgroundColor='#ef4444'"
				>
					<?php echo esc_html__( 'Get FrontBlocks PRO', 'frontblocks' ); ?> →
				</a>
			</div>
			<?php
		}

		if ( $is_callback_only ) {
			// Render section with only callback (no fields).
			?>
			<div class="frbl-section-wrapper">
				<div class="frbl-section-header">
					<h2 class="tw:text-2xl tw:font-bold tw:text-gray-900 tw:mb-0">
						<?php echo esc_html( $section['title'] ); ?>
					</h2>
				</div>
				<?php call_user_func( $section['callback'], $section ); ?>
			</div>
			<?php
			return;
		}

		if ( $is_cpt_section ) {
			// Render CPT section as a full-width card.
			?>
			<div class="frbl-card tw:bg-white tw:rounded-lg tw:shadow-sm tw:border tw:border-gray-200 tw:overflow-hidden frbl-animate-slide-in tw:mb-8">
				<div class="tw:px-6 tw:py-5 tw:border-b tw:border-gray-200 tw:bg-gradient-to-r tw:from-gray-50 tw:to-white">
					<h2 class="tw:text-xl tw:font-semibold tw:text-gray-900">
						<?php echo esc_html( $section['title'] ); ?>
					</h2>
					<?php
					if ( $section['callback'] ) {
						echo '<div class="tw:mt-2 tw:text-sm tw:text-gray-600">';
						call_user_func( $section['callback'], $section );
						echo '</div>';
					}
					?>
				</div>
				<div class="tw:px-6 tw:py-5">
					<?php
					foreach ( (array) $wp_settings_fields[ $this->page_slug ][ $section['id'] ] as $field ) {
						call_user_func( $field['callback'], $field['args'] );
					}
					?>
				</div>
			</div>
			<?php
		} else {
			// Render regular sections with feature grid. The "Optional features" and
			// "WooCommerce" tabs already print their own <h2>/description
			// in the tab head, so skip the duplicate title for those sections — the callback (which
			// may render a PRO upsell notice) still runs.
			$suppress_title = in_array( $section['id'], array( 'frontblocks_section_features', 'frontblocks_section_woocommerce_features' ), true );
			?>
			<div class="frbl-section-wrapper">
				<?php if ( ! $suppress_title ) : ?>
					<!-- Section Header -->
					<div class="frbl-section-header">
						<h2 class="tw:text-2xl tw:font-bold tw:text-gray-900 tw:mb-0">
							<?php echo esc_html( $section['title'] ); ?>
						</h2>
						<?php
						if ( $section['callback'] ) {
							echo '<div class="tw:text-sm tw:text-gray-600">';
							call_user_func( $section['callback'], $section );
							echo '</div>';
						}
						?>
					</div>
				<?php elseif ( $section['callback'] ) : ?>
					<div class="tw:text-sm tw:text-gray-600 tw:mb-4">
						<?php call_user_func( $section['callback'], $section ); ?>
					</div>
				<?php endif; ?>

				<!-- Features Grid -->
				<div class="frbl-features-grid">
					<?php
					foreach ( $this->get_section_fields( $section['id'] ) as $field ) {
						$this->render_settings_field( $field );
					}
					?>
				</div>
			</div>
			<?php
		}
	}

	/**
	 * Get the fields for a settings section in display order.
	 *
	 * Optional features show PRO cards before the free cards while preserving the
	 * registration order within each group.
	 *
	 * @param string $section_id Settings section ID.
	 * @return array
	 */
	private function get_section_fields( $section_id ) {
		global $wp_settings_fields;

		$fields = (array) $wp_settings_fields[ $this->page_slug ][ $section_id ];

		if ( 'frontblocks_section_features' !== $section_id ) {
			return $fields;
		}

		$pro_fields  = array();
		$free_fields = array();

		foreach ( $fields as $field ) {
			if ( isset( $field['id'] ) && $this->is_pro_feature( $field['id'] ) ) {
				$pro_fields[] = $field;
			} else {
				$free_fields[] = $field;
			}
		}

		return array_merge( $pro_fields, $free_fields );
	}

	/**
	 * Check whether a setting belongs to a PRO feature.
	 *
	 * @param string $field_id Settings field ID.
	 * @return bool
	 */
	private function is_pro_feature( $field_id ) {
		return in_array( $field_id, self::get_pro_option_keys(), true );
	}

	/**
	 * Toggles of the WooCommerce features, which also need FrontBlocks PRO.
	 *
	 * @since 1.5.6
	 * @return string[]
	 */
	public static function get_woocommerce_option_keys() {
		return array(
			'enable_gutenberg',
			'enable_simple_prices_variable_products',
			'enable_after_add_to_cart',
			'deactivate_short_description',
			'move_content_to_short_description',
			'disable_zoom_images',
			'add_share_buttons',
			'deactivate_product_tabs',
			'horizontal_product_form',
			'enable_variant_display_mode',
			'checkout_inline',
			'disable_cart_coupon',
			'disable_cart_cross_sells',
			'disable_checkout_coupon',
			'disable_checkout_order_notes',
			'disable_checkout_login_prompt',
		);
	}

	/**
	 * Toggles of the features that need FrontBlocks PRO with a valid license.
	 *
	 * @since 1.5.6
	 * @return string[]
	 */
	public static function get_pro_option_keys() {
		return array_merge(
			self::get_woocommerce_option_keys(),
			array(
				'enable_fullpage_scroll',
				'enable_language_banner',
				'enable_popups',
			)
		);
	}

	/**
	 * Render a single settings field as a card.
	 *
	 * @param array $field Field data.
	 * @return void
	 */
	private function render_settings_field( $field ) {
		// Determine if this is a PRO feature (always, regardless of license status).
		$is_pro_feature = $this->is_pro_feature( $field['id'] );

		// Apply PRO styling only if license is not valid.
		$needs_license = $is_pro_feature && ! $this->is_license_valid;

		// Get icon for this feature.
		$icon = $this->get_feature_icon( $field['id'] );

		// Short descriptions for each field.
		$descriptions = array(
			$this->option_enable_testimonials           => __( 'Add a testimonials block to display customer reviews.', 'frontblocks' ),
			$this->option_enable_reading_progress       => __( 'Show a progress bar at the top of the page while reading posts.', 'frontblocks' ),
			$this->option_enable_back_button            => __( 'Add a floating back button for easy navigation.', 'frontblocks' ),
			$this->option_enable_scroll_top             => __( 'Add a floating button to scroll back to the top of the page.', 'frontblocks' ),
			$this->option_enable_events                 => __( 'Register and display events using a CPT or blog posts.', 'frontblocks' ),
			$this->option_enable_fluid_typography       => __( 'Font sizes scale smoothly between mobile and desktop using CSS clamp().', 'frontblocks' ),
			$this->option_enable_popups                 => __( 'Create popups with the block editor and configure when and where they appear.', 'frontblocks' ),
			$this->option_enable_gutenberg              => __( 'Use the block editor to write WooCommerce product descriptions.', 'frontblocks' ),
			$this->option_enable_simple_prices_variable_products => __( 'Show a simplified price range for variable products.', 'frontblocks' ),
			$this->option_enable_after_add_to_cart      => __( 'Insert custom block content right after the Add to Cart button.', 'frontblocks' ),
			$this->option_deactivate_short_description  => __( 'Remove the short description field from product pages.', 'frontblocks' ),
			$this->option_move_content_to_short_description => __( 'Move the main product content into the short description area.', 'frontblocks' ),
			$this->option_disable_zoom_images           => __( 'Remove the zoom effect on WooCommerce product images.', 'frontblocks' ),
			$this->option_add_share_buttons             => __( 'Add social share buttons to WooCommerce product pages.', 'frontblocks' ),
			$this->option_deactivate_product_tabs       => __( 'Remove the default description, reviews and attributes tabs.', 'frontblocks' ),
			$this->option_horizontal_product_form       => __( 'Display quantity and Add to Cart button side by side.', 'frontblocks' ),
			$this->option_enable_variant_display_mode   => __( 'Choose per attribute whether to display product variations as a dropdown or radio buttons.', 'frontblocks' ),
			$this->option_enable_fullpage_scroll        => __( 'Enable full-page scroll navigation between sections.', 'frontblocks' ),
			$this->option_enable_language_banner        => __( 'Show a banner when the visitor language differs from the site language.', 'frontblocks' ),
			$this->option_checkout_inline               => __( 'Display address, email and phone fields side by side in the WooCommerce checkout.', 'frontblocks' ),
			$this->option_disable_zoom_images           => __( 'Remove the zoom effect on WooCommerce product images.', 'frontblocks' ),
			$this->option_add_share_buttons             => __( 'Add social share buttons to WooCommerce product pages.', 'frontblocks' ),
			$this->option_deactivate_product_tabs       => __( 'Remove the default description, reviews and attributes tabs.', 'frontblocks' ),
			$this->option_horizontal_product_form       => __( 'Display quantity and Add to Cart button side by side.', 'frontblocks' ),
			$this->option_enable_fullpage_scroll        => __( 'Enable full-page scroll navigation between sections.', 'frontblocks' ),
			$this->option_enable_language_banner        => __( 'Show a banner when the visitor language differs from the site language.', 'frontblocks' ),
			$this->option_disable_cart_coupon           => __( 'Hide the coupon code input field from the Cart page.', 'frontblocks' ),
			$this->option_disable_cart_cross_sells      => __( 'Remove the cross-sell product suggestions from the Cart page.', 'frontblocks' ),
			$this->option_disable_checkout_coupon       => __( 'Hide the coupon code form shown above the Checkout form.', 'frontblocks' ),
			$this->option_disable_checkout_order_notes  => __( 'Remove the order notes / additional information field from Checkout.', 'frontblocks' ),
			$this->option_disable_checkout_login_prompt => __( 'Hide the login and registration prompt shown before the Checkout form.', 'frontblocks' ),
		);

		$desc = $descriptions[ $field['id'] ] ?? '';

		?>
		<div class="frbl-feature-card <?php echo $needs_license ? 'frbl-feature-pro' : ''; ?>">
			<?php if ( $is_pro_feature ) : ?>
				<div class="frbl-pro-badge">PRO</div>
			<?php endif; ?>

			<div class="frbl-feature-content">
				<div class="frbl-feature-icon">
					<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG shipped with the plugin. ?>
				</div>
				<div class="frbl-feature-info">
					<h3 class="frbl-feature-title">
						<?php echo esc_html( $field['title'] ); ?>
					</h3>
					<?php if ( $desc ) : ?>
						<p class="frbl-feature-description">
							<?php echo esc_html( $desc ); ?>
						</p>
					<?php endif; ?>
				</div>
				<div class="frbl-feature-toggle">
					<?php call_user_func( $field['callback'], $field['args'] ); ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Get icon SVG for a feature.
	 *
	 * @param string $field_id Field ID.
	 * @return string SVG icon markup.
	 */
	private function get_feature_icon( $field_id ) {
		// Map field IDs to icon file names.
		$icon_map = array(
			$this->option_enable_testimonials           => 'testimonials',
			$this->option_enable_reading_progress       => 'reading-progress',
			$this->option_enable_back_button            => 'back-button',
			$this->option_enable_scroll_top             => 'scroll-top',
			$this->option_enable_events                 => 'events',
			$this->option_enable_fluid_typography       => 'fluid-typography',
			$this->option_enable_popups                 => 'popups',
			$this->option_enable_gutenberg              => 'gutenberg',
			$this->option_enable_simple_prices_variable_products => 'simple-prices',
			$this->option_enable_after_add_to_cart      => 'after-add-to-cart',
			$this->option_deactivate_short_description  => 'deactivate-description',
			$this->option_move_content_to_short_description => 'move-content',
			$this->option_disable_zoom_images           => 'disable-zoom',
			$this->option_add_share_buttons             => 'share-buttons',
			$this->option_deactivate_product_tabs       => 'deactivate-tabs',
			$this->option_horizontal_product_form       => 'horizontal-form',
			$this->option_enable_variant_display_mode   => 'default',
			$this->option_enable_fullpage_scroll        => 'fullpage-scroll',
			$this->option_enable_language_banner        => 'language-banner',
			$this->option_checkout_inline               => 'horizontal-form',
			$this->option_disable_zoom_images           => 'disable-zoom',
			$this->option_add_share_buttons             => 'share-buttons',
			$this->option_deactivate_product_tabs       => 'deactivate-tabs',
			$this->option_horizontal_product_form       => 'horizontal-form',
			$this->option_enable_fullpage_scroll        => 'fullpage-scroll',
			$this->option_enable_language_banner        => 'language-banner',
			$this->option_disable_cart_coupon           => 'default',
			$this->option_disable_cart_cross_sells      => 'default',
			$this->option_disable_checkout_coupon       => 'default',
			$this->option_disable_checkout_order_notes  => 'default',
			$this->option_disable_checkout_login_prompt => 'default',
		);

		$icon_name = $icon_map[ $field_id ] ?? 'default';
		$icon_path = FRBL_PLUGIN_PATH . 'assets/admin/icons/' . $icon_name . '.svg';

		if ( file_exists( $icon_path ) ) {
			$svg_content = file_get_contents( $icon_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- reads a local file shipped with the plugin, not a remote URL.
			return $svg_content ? $svg_content : '';
		}

		return '';
	}

	/**
	 * PRO Features section description.
	 *
	 * @return void
	 */
	public function section_woo_features_callback() {
		if ( ! frbl_is_pro_active() ) {
			echo '<div class="tw:bg-blue-50 tw:border-l-4 tw:border-blue-400 tw:p-4 tw:mb-4">';
			echo '<div class="tw:flex">';
			echo '<div class="tw:flex-shrink-0">';
			echo '<svg class="tw:h-5 tw:w-5 tw:text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>';
			echo '</div>';
			echo '<div class="tw:ml-3">';
			echo '<p class="tw:text-sm tw:text-blue-700">';
			printf(
				/* translators: %s: FrontBlocks PRO link */
				esc_html__( 'These features require %s. Upgrade to unlock advanced functionality.', 'frontblocks' ),
				'<a href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings" target="_blank" class="tw:font-medium tw:underline">FrontBlocks PRO</a>'
			);
			echo '</p>';
			echo '</div>';
			echo '</div>';
			echo '</div>';
		} elseif ( ! $this->is_license_valid ) {
			echo '<div class="tw:bg-yellow-50 tw:border-l-4 tw:border-yellow-400 tw:p-4 tw:mb-4">';
			echo '<div class="tw:flex">';
			echo '<div class="tw:flex-shrink-0">';
			echo '<svg class="tw:h-5 tw:w-5 tw:text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>';
			echo '</div>';
			echo '<div class="tw:ml-3">';
			echo '<p class="tw:text-sm tw:text-yellow-700">';
			printf(
				/* translators: %s: License section link */
				esc_html__( 'License is not activated. Please activate your license in the %s section below to enable these features.', 'frontblocks' ),
				'<a href="#frontblocks_section_license" class="tw:font-medium tw:underline">' . esc_html__( 'License', 'frontblocks' ) . '</a>'
			);
			echo '</p>';
			echo '</div>';
			echo '</div>';
			echo '</div>';
		} else {
			?>
			<p class="tw:text-sm tw:text-gray-600 tw:mt-0 tw:mb-4">
				<?php echo esc_html__( 'Advanced features for WooCommerce and more.', 'frontblocks' ); ?>
			</p>
			<?php
		}
	}

	/**
	 * Render toggle field for enable testimonials.
	 *
	 * @return void
	 */
	public function field_enable_testimonials() {
		$options = get_option( 'frontblocks_settings', array() );
		$enabled = (bool) ( $options[ $this->option_enable_testimonials ] ?? false );
		?>
		<label class="frbl-toggle">
			<input type="checkbox" 
				id="<?php echo esc_attr( $this->option_enable_testimonials ); ?>" 
				name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_testimonials ); ?>]" 
				value="1" 
				<?php checked( true, $enabled ); ?>
			/>
			<span></span>
		</label>
		<?php
	}

	/**
	 * Render toggle field for enable reading progress bar.
	 *
	 * @return void
	 */
	public function field_enable_reading_progress() {
		$options = get_option( 'frontblocks_settings', array() );
		$enabled = (bool) ( $options[ $this->option_enable_reading_progress ] ?? false );
		?>
		<label class="frbl-toggle">
			<input type="checkbox"
				id="<?php echo esc_attr( $this->option_enable_reading_progress ); ?>"
				name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_reading_progress ); ?>]"
				value="1"
				<?php checked( true, $enabled ); ?>
			/>
			<span></span>
		</label>
		<?php
	}

	/**
	 * Render toggle field for enable back button.
	 *
	 * @return void
	 */
	public function field_enable_back_button() {
		$options = get_option( 'frontblocks_settings', array() );
		$enabled = (bool) ( $options[ $this->option_enable_back_button ] ?? false );
		?>
		<label class="frbl-toggle">
			<input type="checkbox" 
				id="<?php echo esc_attr( $this->option_enable_back_button ); ?>" 
				name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_back_button ); ?>]" 
				value="1" 
				<?php checked( true, $enabled ); ?>
			/>
			<span></span>
		</label>
		<?php
	}

	/**
	 * Render toggle field and sub-settings for scroll to top.
	 *
	 * @return void
	 */
	public function field_enable_scroll_top() {
		$options  = get_option( 'frontblocks_settings', array() );
		$enabled  = (bool) ( $options[ $this->option_enable_scroll_top ] ?? false );
		$position = sanitize_text_field( $options[ $this->option_scroll_top_position ] ?? 'bottom-right' );
		$icon_url = esc_url( $options[ $this->option_scroll_top_icon_url ] ?? '' );
		?>
		<label class="frbl-toggle">
			<input type="checkbox"
				id="<?php echo esc_attr( $this->option_enable_scroll_top ); ?>"
				name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_scroll_top ); ?>]"
				value="1"
				<?php checked( true, $enabled ); ?>
			/>
			<span></span>
		</label>

		<!-- Sub-settings - moved below the card by JavaScript -->
		<div id="scroll-top-settings-wrapper" style="<?php echo $enabled ? '' : 'display: none;'; ?>">
			<div class="tw-mb-4">
				<label for="<?php echo esc_attr( $this->option_scroll_top_position ); ?>" class="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
					<?php echo esc_html__( 'Position', 'frontblocks' ); ?>
				</label>
				<select
					id="<?php echo esc_attr( $this->option_scroll_top_position ); ?>"
					name="frontblocks_settings[<?php echo esc_attr( $this->option_scroll_top_position ); ?>]"
					class="tw-block tw-pl-3 tw-pr-8 tw-py-2 tw-border tw-border-gray-300 tw-rounded-lg tw-text-sm focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-primary-500 focus:tw-border-transparent"
				>
					<option value="bottom-right" <?php selected( $position, 'bottom-right' ); ?>>
						<?php echo esc_html__( 'Bottom right', 'frontblocks' ); ?>
					</option>
					<option value="bottom-left" <?php selected( $position, 'bottom-left' ); ?>>
						<?php echo esc_html__( 'Bottom left', 'frontblocks' ); ?>
					</option>
				</select>
			</div>

			<div>
				<label class="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
					<?php echo esc_html__( 'Custom icon (optional)', 'frontblocks' ); ?>
				</label>
				<div id="scroll-top-icon-preview" class="tw-mb-2" style="<?php echo $icon_url ? '' : 'display: none;'; ?>">
					<img id="scroll-top-icon-img" src="<?php echo esc_url( $icon_url ); ?>" alt="" style="width: 48px; height: 48px; object-fit: contain; border: 1px solid #e5e7eb; border-radius: 0.375rem; padding: 4px;" />
				</div>
				<input type="hidden" id="scroll_top_icon_url" name="frontblocks_settings[<?php echo esc_attr( $this->option_scroll_top_icon_url ); ?>]" value="<?php echo esc_attr( $icon_url ); ?>" />
				<div class="tw-flex tw-gap-2 tw-items-center">
					<button type="button" id="scroll-top-icon-upload" class="tw-px-3 tw-py-1.5 tw-text-sm tw-border tw-border-gray-300 tw-rounded-lg tw-bg-white hover:tw-bg-gray-50 tw-text-gray-700 tw-transition-colors">
						<?php echo esc_html__( 'Select image', 'frontblocks' ); ?>
					</button>
					<button type="button" id="scroll-top-icon-remove" class="tw-px-3 tw-py-1.5 tw-text-sm tw-border tw-border-red-200 tw-rounded-lg tw-bg-white hover:tw-bg-red-50 tw-text-red-600 tw-transition-colors" style="<?php echo $icon_url ? '' : 'display: none;'; ?>">
						<?php echo esc_html__( 'Remove', 'frontblocks' ); ?>
					</button>
				</div>
				<p class="tw-text-xs tw-text-gray-500 tw-mt-2">
					<?php echo esc_html__( 'Upload an SVG, PNG or any image. Leave empty to use the default arrow icon.', 'frontblocks' ); ?>
				</p>
			</div>
		</div>
		<?php
	}

	/**
	 * Render toggle field for enable events.
	 *
	 * @return void
	 */
	public function field_enable_events() {
		$options     = get_option( 'frontblocks_settings', array() );
		$enabled     = (bool) ( $options[ $this->option_enable_events ] ?? false );
		$events_type = sanitize_text_field( $options[ $this->option_events_type ] ?? 'cpt' );
		?>
		<!-- Toggle - stays in horizontal layout with icon and text -->
		<label class="frbl-toggle">
			<input type="checkbox" 
				id="<?php echo esc_attr( $this->option_enable_events ); ?>" 
				name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_events ); ?>]" 
				value="1" 
				<?php checked( true, $enabled ); ?>
			/>
			<span></span>
		</label>
		
		<!-- Select and description - will be moved below the card by JavaScript -->
		<div id="events-type-wrapper" class="tw:mt-4" style="<?php echo $enabled ? 'width: 100%; min-width: 100%; display: block;' : 'display: none;'; ?>">
			<label for="<?php echo esc_attr( $this->option_events_type ); ?>" class="tw:block tw:text-sm tw:font-medium tw:text-gray-700 tw:mb-2">
				<?php echo esc_html__( 'Event type', 'frontblocks' ); ?>
			</label>
			<select 
				id="<?php echo esc_attr( $this->option_events_type ); ?>" 
				name="frontblocks_settings[<?php echo esc_attr( $this->option_events_type ); ?>]"
				class="tw:block tw:w-full tw:px-3 tw:py-2 tw:border tw:border-gray-300 tw:rounded-lg tw:text-base tw:focus:outline-none tw:focus:ring-2 tw:focus:ring-primary-500 tw:focus:border-transparent"
				style="width: 100%; min-width: 100%; max-width: 100%; box-sizing: border-box;"
			>
				<option value="cpt" <?php selected( $events_type, 'cpt' ); ?>>
					<?php echo esc_html__( 'Custom Post Type (CPT)', 'frontblocks' ); ?>
				</option>
				<option value="posts" <?php selected( $events_type, 'posts' ); ?>>
					<?php echo esc_html__( 'Blog posts', 'frontblocks' ); ?>
				</option>
			</select>
			<p class="tw:text-xs tw:text-gray-500 tw:mt-2">
				<?php echo esc_html__( 'Choose whether events will be created in a dedicated CPT or in regular blog posts.', 'frontblocks' ); ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Render toggle field for enable fluid typography.
	 *
	 * @return void
	 */
	public function field_enable_fluid_typography() {
		$options = get_option( 'frontblocks_settings', array() );
		$enabled = (bool) ( $options[ $this->option_enable_fluid_typography ] ?? true );
		?>
		<label class="frbl-toggle">
			<input type="checkbox" 
				id="<?php echo esc_attr( $this->option_enable_fluid_typography ); ?>" 
				name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_fluid_typography ); ?>]" 
				value="1" 
				<?php checked( true, $enabled ); ?>
			/>
			<span></span>
		</label>
		<?php
	}

	/**
	 * Render toggle field for enable maintenance mode.
	 *
	 * @return void
	 */
	public function field_enable_maintenance() {
		$options   = get_option( 'frontblocks_settings', array() );
		$enabled   = (bool) ( $options[ $this->option_enable_maintenance ] ?? false );
		$title     = (string) ( $options[ $this->option_maintenance_title ] ?? '' );
		$image_id  = (int) ( $options[ $this->option_maintenance_image ] ?? 0 );
		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
		?>
		<div class="frbl-maintenance-wrapper">
			<div class="tw:flex tw:items-center tw:justify-between tw:mb-4">
				<label for="<?php echo esc_attr( $this->option_enable_maintenance ); ?>" class="tw:text-base tw:font-medium tw:text-gray-900">
					<?php echo esc_html__( 'Enable Maintenance Mode', 'frontblocks' ); ?>
				</label>
				<label class="frbl-toggle">
					<input type="checkbox"
						id="<?php echo esc_attr( $this->option_enable_maintenance ); ?>"
						name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_maintenance ); ?>]"
						value="1"
						<?php checked( true, $enabled ); ?>
					/>
					<span></span>
				</label>
			</div>

			<div id="maintenance-fields-wrapper" style="<?php echo $enabled ? '' : 'display: none;'; ?>">
				<div class="tw:p-4 tw:bg-gray-50 tw:rounded-lg tw:border tw:border-gray-200">
					<label for="<?php echo esc_attr( $this->option_maintenance_title ); ?>" class="tw:block tw:text-sm tw:font-medium tw:text-gray-700 tw:mb-2">
						<?php echo esc_html__( 'Maintenance page title', 'frontblocks' ); ?>
					</label>
					<input
						type="text"
						id="<?php echo esc_attr( $this->option_maintenance_title ); ?>"
						name="frontblocks_settings[<?php echo esc_attr( $this->option_maintenance_title ); ?>]"
						value="<?php echo esc_attr( $title ); ?>"
						placeholder="<?php echo esc_attr__( 'We are currently performing maintenance', 'frontblocks' ); ?>"
						class="tw:block tw:w-full tw:px-3 tw:py-2 tw:border tw:border-gray-300 tw:rounded-lg tw:text-base tw:focus:outline-none tw:focus:ring-2 tw:focus:ring-primary-500 tw:focus:border-transparent"
					/>

					<label class="tw:block tw:text-sm tw:font-medium tw:text-gray-700 tw:mt-4 tw:mb-2">
						<?php echo esc_html__( 'Background image', 'frontblocks' ); ?>
					</label>
					<input type="hidden" id="<?php echo esc_attr( $this->option_maintenance_image ); ?>" name="frontblocks_settings[<?php echo esc_attr( $this->option_maintenance_image ); ?>]" value="<?php echo esc_attr( $image_id ); ?>" />
					<div class="frbl-maintenance-image-preview tw:mb-2" style="<?php echo $image_url ? '' : 'display:none;'; ?>">
						<img src="<?php echo esc_url( $image_url ? $image_url : '' ); ?>" alt="" style="max-width: 200px; height: auto; border-radius: 8px; display: block;" />
					</div>
					<div class="tw:flex tw:gap-2">
						<button type="button" class="button frbl-maintenance-select-image">
							<?php echo esc_html__( 'Select image', 'frontblocks' ); ?>
						</button>
						<button type="button" class="button frbl-maintenance-remove-image" style="<?php echo $image_url ? '' : 'display:none;'; ?>">
							<?php echo esc_html__( 'Remove image', 'frontblocks' ); ?>
						</button>
					</div>
					<p class="tw:text-xs tw:text-gray-500 tw:mt-2 tw:mb-0">
						<?php echo esc_html__( 'Shown as the full-screen background while maintenance mode is active. Recommended size: 1920×1080px.', 'frontblocks' ); ?>
					</p>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Staging mode section callback.
	 *
	 * @return void
	 */
	private function section_staging_callback() {
		?>
		<p class="tw:text-sm tw:text-gray-600 tw:mt-0 tw:mb-4">
			<?php echo esc_html__( 'Safety measures for staging and copy environments: no indexing, no real emails, no real side effects, and a clear STAGING label for anyone using the site.', 'frontblocks' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the staging mode toggle, its status and its safety measures.
	 *
	 * @return void
	 */
	public function field_enable_staging() {
		$options  = get_option( 'frontblocks_settings', array() );
		$manual   = (bool) ( $options[ $this->option_enable_staging ] ?? false );
		$state    = Staging::get_state();
		$locked   = $state['active'] && ! empty( array_diff( (array) $state['reasons'], array( Staging::REASON_MANUAL ) ) );
		$redirect = (string) ( $options[ $this->option_staging_redirect_email ] ?? '' );
		$hosts    = (string) ( $options[ $this->option_staging_blocked_hosts ] ?? '' );
		$input    = 'tw:block tw:w-full tw:px-3 tw:py-2 tw:border tw:border-gray-300 tw:rounded-lg tw:text-base';

		$measures = array(
			'staging_noindex'         => array(
				'staging_noindex',
				__( 'Prevent indexing', 'frontblocks' ),
				__( 'Sends noindex and nofollow (meta tag and X-Robots-Tag header), serves a closed robots.txt and disables the sitemaps. The "Search engine visibility" setting is not changed.', 'frontblocks' ),
			),
			'staging_block_email'     => array(
				'staging_email',
				__( 'Block outgoing email', 'frontblocks' ),
				__( 'wp_mail() never sends, and the SendGrid, Mailgun, Brevo, Postmark, Amazon SES, SparkPost and Mailjet APIs are blocked. Blocked emails are listed below.', 'frontblocks' ),
			),
			'staging_indicators'      => array(
				'staging_indicators',
				__( 'Visual indicators', 'frontblocks' ),
				__( 'STAGING node in the admin bar, [STAGING] prefix in the browser tab title and an admin notice on the dashboard and this screen.', 'frontblocks' ),
			),
			'staging_top_bar'         => array(
				'staging_top_bar',
				__( 'Frontend top bar', 'frontblocks' ),
				__( 'Shows "Staging site — changes here are not live" at the top of the frontend to logged-in users.', 'frontblocks' ),
			),
			'staging_woocommerce'     => array(
				'staging_woocommerce',
				__( 'WooCommerce safety', 'frontblocks' ),
				__( 'Test site notice on cart and checkout, Subscriptions renewals forced to manual so customers are not charged twice, and WooCommerce webhooks paused. Only applies when WooCommerce is active.', 'frontblocks' ),
			),
			'staging_pause_cron'      => array(
				'staging_pause',
				__( 'Pause background tasks', 'frontblocks' ),
				__( 'Pauses WP-Cron and Action Scheduler, so scheduled posts, renewals and syncs do not run on the copy.', 'frontblocks' ),
			),
			'staging_block_http'      => array(
				'staging_hosts',
				__( 'Block outgoing requests to selected hosts', 'frontblocks' ),
				__( 'Requests to the hosts listed below fail on staging. Use it for CRMs, ERPs and automation webhooks (Zapier, Make).', 'frontblocks' ),
			),
			'staging_block_analytics' => array(
				'staging_tracking',
				__( 'Remove tracking', 'frontblocks' ),
				__( 'Removes Google Analytics and Google Tag Manager snippets (and stops FrontConsent from loading them) so test traffic does not pollute production data.', 'frontblocks' ),
			),
		);
		?>
		<div class="frbl-staging-wrapper">
			<div class="tw:p-4 tw:bg-gray-50 tw:rounded-lg tw:border tw:border-gray-200 tw:mb-4">
				<p class="tw:text-sm tw:font-medium tw:text-gray-900 tw:mt-0 tw:mb-2">
					<?php echo esc_html( $state['active'] ? __( 'Staging mode is active on this site.', 'frontblocks' ) : __( 'Staging mode is not active on this site.', 'frontblocks' ) ); ?>
				</p>
				<?php foreach ( Staging::describe_reasons( $state ) as $reason ) : ?>
					<p class="tw:text-sm tw:text-gray-600 tw:mt-0 tw:mb-0"><?php echo esc_html( $reason ); ?></p>
				<?php endforeach; ?>
			</div>

			<div class="tw:flex tw:items-center tw:justify-between tw:mb-4">
				<label for="<?php echo esc_attr( $this->option_enable_staging ); ?>" class="tw:text-base tw:font-medium tw:text-gray-900">
					<?php echo esc_html__( 'Enable staging mode', 'frontblocks' ); ?>
				</label>
				<label class="frbl-toggle">
					<?php if ( $locked ) : ?>
						<?php // A disabled checkbox is not submitted: keep the saved manual value. ?>
						<input type="hidden" name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_staging ); ?>]" value="<?php echo $manual ? '1' : ''; ?>" />
					<?php endif; ?>
					<input type="checkbox"
						id="<?php echo esc_attr( $this->option_enable_staging ); ?>"
						<?php if ( ! $locked ) : ?>
						name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_staging ); ?>]"
						<?php endif; ?>
						value="1"
						<?php checked( true, $state['active'] ); ?>
						<?php disabled( true, $locked ); ?>
					/>
					<span></span>
				</label>
			</div>
			<p class="tw:text-xs tw:text-gray-500 tw:mt-0 tw:mb-4">
				<?php
				if ( $locked ) {
					echo esc_html__( 'Staging mode is on because of the environment (a "beta." domain, the environment type or FRBL_STAGING in wp-config.php), so this toggle cannot be switched off here. FRBL_STAGING = false forces it off.', 'frontblocks' );
				} else {
					echo esc_html__( 'Turns staging mode on for any domain. It is also activated automatically on domains starting with "beta.", when the environment type is staging or development, and with FRBL_STAGING = true in wp-config.php (FRBL_STAGING = false forces it off). Only this toggle is saved in the database, so copying the database to production does not carry staging mode over.', 'frontblocks' );
				}
				?>
			</p>

			<p class="tw:text-sm tw:font-medium tw:text-gray-700 tw:mt-0 tw:mb-3">
				<?php echo esc_html__( 'Safety measures applied while staging mode is active', 'frontblocks' ); ?>
			</p>
			<div class="frbl-features-grid tw:mb-4">
				<?php foreach ( $measures as $measure ) : ?>
					<?php UI::show_info_card( $measure[0], $measure[1], $measure[2] ); ?>
				<?php endforeach; ?>
			</div>

			<div class="tw:flex tw:items-center tw:justify-between tw:mb-4">
				<label for="<?php echo esc_attr( Staging::RESTRICT_ACCESS ); ?>" class="tw:text-base tw:font-medium tw:text-gray-900">
					<?php echo esc_html__( 'Restrict access', 'frontblocks' ); ?>
				</label>
				<label class="frbl-toggle">
					<input type="checkbox"
						id="<?php echo esc_attr( Staging::RESTRICT_ACCESS ); ?>"
						name="frontblocks_settings[<?php echo esc_attr( Staging::RESTRICT_ACCESS ); ?>]"
						value="1"
						<?php checked( true, Staging::is_measure_enabled( Staging::RESTRICT_ACCESS ) ); ?>
					/>
					<span></span>
				</label>
			</div>
			<p class="tw:text-xs tw:text-gray-500 tw:mt-0 tw:mb-4">
				<?php echo esc_html__( 'Optional. Only logged-in users can view the frontend, and visitors see a "Private staging site" page. It is the one measure that is off by default, so clients can review a beta site without logging in.', 'frontblocks' ); ?>
			</p>

			<div class="tw:p-4 tw:bg-gray-50 tw:rounded-lg tw:border tw:border-gray-200">
				<label for="<?php echo esc_attr( $this->option_staging_redirect_email ); ?>" class="tw:block tw:text-sm tw:font-medium tw:text-gray-700 tw:mt-4 tw:mb-2">
					<?php echo esc_html__( 'Redirect emails to', 'frontblocks' ); ?>
				</label>
				<input
					type="email"
					id="<?php echo esc_attr( $this->option_staging_redirect_email ); ?>"
					name="frontblocks_settings[<?php echo esc_attr( $this->option_staging_redirect_email ); ?>]"
					value="<?php echo esc_attr( $redirect ); ?>"
					class="<?php echo esc_attr( $input ); ?>"
				/>
				<p class="tw:text-xs tw:text-gray-500 tw:mt-2 tw:mb-0">
					<?php echo esc_html__( 'Optional. When set, every email is sent to this address instead of being blocked, with the original recipients in the message. Copies (Cc and Bcc) are removed.', 'frontblocks' ); ?>
				</p>

				<label for="<?php echo esc_attr( $this->option_staging_blocked_hosts ); ?>" class="tw:block tw:text-sm tw:font-medium tw:text-gray-700 tw:mt-4 tw:mb-2">
					<?php echo esc_html__( 'Hosts to block', 'frontblocks' ); ?>
				</label>
				<textarea
					id="<?php echo esc_attr( $this->option_staging_blocked_hosts ); ?>"
					name="frontblocks_settings[<?php echo esc_attr( $this->option_staging_blocked_hosts ); ?>]"
					rows="4"
					class="<?php echo esc_attr( $input ); ?>"
				><?php echo esc_textarea( $hosts ); ?></textarea>
				<p class="tw:text-xs tw:text-gray-500 tw:mt-2 tw:mb-0">
					<?php echo esc_html__( 'Optional. External servers this site must not talk to while it is staging, so tests never write to live systems (CRM, ERP, Zapier or Make webhooks, shipping or invoicing APIs). One host per line, for example hooks.zapier.com. A host also blocks its subdomains. Leave it empty if you do not use any.', 'frontblocks' ); ?>
				</p>
			</div>

			<?php $this->render_staging_email_log(); ?>
		</div>
		<?php
	}

	/**
	 * Render the locked preview of the PRO staging options.
	 *
	 * @return void
	 */
	public function field_staging_pro_teaser() {
		$features = array(
			__( 'Payment gateways in test mode: Stripe, WooPayments, Redsys and PayPal switch to sandbox at runtime, and live-only gateways are hidden.', 'frontblocks' ),
			__( 'Pause WP-Cron and Action Scheduler, with an allow-list of hooks that may still run.', 'frontblocks' ),
			__( 'Cut external connections by category: ERP/CRM, email marketing, automation webhooks, ad conversions, shipping and invoicing, with a log.', 'frontblocks' ),
			__( 'Disable selected plugins only on staging, without touching the active plugins saved in the database.', 'frontblocks' ),
			__( 'Email routing to a test inbox or an allow-list of team addresses.', 'frontblocks' ),
			__( 'Expiring client share links to view a restricted staging site without a WordPress user.', 'frontblocks' ),
			__( 'Self-test of every protection, an early email guard and WP-CLI commands for deploy scripts.', 'frontblocks' ),
		);
		?>
		<div class="frbl-feature-card frbl-feature-pro tw:mt-4">
			<div class="frbl-pro-badge">PRO</div>
			<div class="frbl-feature-content">
				<div class="frbl-feature-info">
					<h3 class="frbl-feature-title"><?php echo esc_html__( 'Staging Mode PRO', 'frontblocks' ); ?></h3>
					<p class="frbl-feature-description"><?php echo esc_html__( 'Advanced protections for payments, integrations and client workflows.', 'frontblocks' ); ?></p>
					<ul class="tw:text-sm tw:text-gray-600">
						<?php foreach ( $features as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a
						href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings-staging"
						target="_blank"
						rel="noopener noreferrer"
						class="button button-primary"
					>
						<?php echo esc_html__( 'Get FrontBlocks PRO', 'frontblocks' ); ?>
					</a>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render the log of blocked emails.
	 *
	 * @return void
	 */
	private function render_staging_email_log() {
		$log = Staging::get_email_log();

		$types = array(
			'blocked'    => __( 'Blocked', 'frontblocks' ),
			'redirected' => __( 'Redirected', 'frontblocks' ),
			'api'        => __( 'Email API blocked', 'frontblocks' ),
		);
		?>
		<p class="tw:text-sm tw:font-medium tw:text-gray-700 tw:mt-4 tw:mb-2">
			<?php
			/* translators: %d: maximum number of log entries. */
			echo esc_html( sprintf( __( 'Blocked emails (last %d)', 'frontblocks' ), Staging::LOG_LIMIT ) );
			?>
		</p>
		<?php if ( ! $log ) : ?>
			<p class="tw:text-xs tw:text-gray-500 tw:mt-0 tw:mb-0"><?php echo esc_html__( 'No emails have been blocked yet.', 'frontblocks' ); ?></p>
		<?php else : ?>
		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php echo esc_html__( 'Time', 'frontblocks' ); ?></th>
					<th><?php echo esc_html__( 'Result', 'frontblocks' ); ?></th>
					<th><?php echo esc_html__( 'Recipient', 'frontblocks' ); ?></th>
					<th><?php echo esc_html__( 'Subject', 'frontblocks' ); ?></th>
					<th><?php echo esc_html__( 'Triggered by', 'frontblocks' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $log as $entry ) : ?>
					<tr>
						<td><?php echo esc_html( wp_date( 'Y-m-d H:i:s', (int) ( $entry['time'] ?? 0 ) ) ); ?></td>
						<td><?php echo esc_html( $types[ $entry['type'] ?? '' ] ?? '' ); ?></td>
						<td><?php echo esc_html( (string) ( $entry['to'] ?? '' ) ); ?></td>
						<td><?php echo esc_html( (string) ( $entry['subject'] ?? '' ) ); ?></td>
						<td><?php echo esc_html( (string) ( $entry['caller'] ?? '' ) ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php endif; ?>
		<?php
	}

	/**
	 * Render toggle field for enable popups (PRO feature).
	 *
	 * @return void
	 */
	public function field_enable_popups() {
		$this->render_pro_toggle( $this->option_enable_popups );
	}

	/**
	 * Render toggle field for enable Gutenberg in products (PRO).
	 *
	 * @return void
	 */
	public function field_enable_gutenberg() {
		$this->render_pro_toggle( $this->option_enable_gutenberg );
	}

	/**
	 * Render toggle field for enable Simple Prices Variable Products (PRO).
	 *
	 * @return void
	 */
	public function field_enable_simple_prices_variable_products() {
		$this->render_pro_toggle( $this->option_enable_simple_prices_variable_products );
	}

	/**
	 * Render After Add to Cart Block field.
	 *
	 * @return void
	 */
	public function field_enable_after_add_to_cart() {
		$this->render_pro_toggle( $this->option_enable_after_add_to_cart );
	}

	/**
	 * Render Deactivate Short Description field.
	 *
	 * @return void
	 */
	public function field_deactivate_short_description() {
		$this->render_pro_toggle( $this->option_deactivate_short_description );
	}

	/**
	 * Render Move Content to Short Description field.
	 *
	 * @return void
	 */
	public function field_move_content_to_short_description() {
		$this->render_pro_toggle( $this->option_move_content_to_short_description );
	}

	/**
	 * Render Disable Zoom in Product Images field.
	 *
	 * @return void
	 */
	public function field_disable_zoom_images() {
		$this->render_pro_toggle( $this->option_disable_zoom_images );
	}

	/**
	 * Render Add Share Buttons in Product Page field.
	 *
	 * @return void
	 */
	public function field_add_share_buttons() {
		$this->render_pro_toggle( $this->option_add_share_buttons );
	}

	/**
	 * Render Deactivate Product Tabs field.
	 *
	 * @return void
	 */
	public function field_deactivate_product_tabs() {
		$this->render_pro_toggle( $this->option_deactivate_product_tabs );
	}

	/**
	 * Render Horizontal Product Form Layout field.
	 *
	 * @return void
	 */
	public function field_horizontal_product_form() {
		$this->render_pro_toggle( $this->option_horizontal_product_form );
	}

	/**
	 * Render Variant Display Mode toggle field.
	 *
	 * @return void
	 */
	public function field_enable_variant_display_mode() {
		$this->render_pro_toggle( $this->option_enable_variant_display_mode );
	}

	/**
	 * Render Disable Coupon Field in Cart field.
	 *
	 * @return void
	 */
	public function field_disable_cart_coupon() {
		$this->render_pro_toggle( $this->option_disable_cart_coupon );
	}

	/**
	 * Render Disable Cross-Sells in Cart field.
	 *
	 * @return void
	 */
	public function field_disable_cart_cross_sells() {
		$this->render_pro_toggle( $this->option_disable_cart_cross_sells );
	}

	/**
	 * Render Disable Coupon Field in Checkout field.
	 *
	 * @return void
	 */
	public function field_disable_checkout_coupon() {
		$this->render_pro_toggle( $this->option_disable_checkout_coupon );
	}

	/**
	 * Render Disable Order Notes in Checkout field.
	 *
	 * @return void
	 */
	public function field_disable_checkout_order_notes() {
		$this->render_pro_toggle( $this->option_disable_checkout_order_notes );
	}

	/**
	 * Render Disable Login Prompt in Checkout field.
	 *
	 * @return void
	 */
	public function field_disable_checkout_login_prompt() {
		$this->render_pro_toggle( $this->option_disable_checkout_login_prompt );
	}

	/**
	 * Render Enable Full Page Scroll field.
	 *
	 * @return void
	 */
	public function field_enable_fullpage_scroll() {
		$this->render_pro_toggle( $this->option_enable_fullpage_scroll );
	}

	/**
	 * Render Enable Language Banner field.
	 *
	 * @return void
	 */
	public function field_enable_language_banner() {
		$this->render_pro_toggle( $this->option_enable_language_banner );
	}

	/**
	 * Render toggle field for checkout inline fields (PRO).
	 *
	 * @return void
	 */
	public function field_checkout_inline() {
		$this->render_pro_toggle( $this->option_checkout_inline );
	}

	/**
	 * Custom Post Types section callback.
	 *
	 * @return void
	 */
	public function section_custom_post_types_callback() {
		if ( ! frbl_is_pro_active() ) {
			echo '<div class="tw:bg-blue-50 tw:border-l-4 tw:border-blue-400 tw:p-4 tw:mb-4">';
			echo '<div class="tw:flex">';
			echo '<div class="tw:flex-shrink-0">';
			echo '<svg class="tw:h-5 tw:w-5 tw:text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>';
			echo '</div>';
			echo '<div class="tw:ml-3">';
			echo '<p class="tw:text-sm tw:text-blue-700">';
			printf(
				/* translators: %s: FrontBlocks PRO link */
				esc_html__( 'This feature requires %s. Upgrade to unlock advanced functionality.', 'frontblocks' ),
				'<a href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings" target="_blank" class="tw:font-medium tw:underline">FrontBlocks PRO</a>'
			);
			echo '</p>';
			echo '</div>';
			echo '</div>';
			echo '</div>';
		} elseif ( ! $this->is_license_valid ) {
			echo '<div class="tw:bg-yellow-50 tw:border-l-4 tw:border-yellow-400 tw:p-4 tw:mb-4">';
			echo '<div class="tw:flex">';
			echo '<div class="tw:flex-shrink-0">';
			echo '<svg class="tw:h-5 tw:w-5 tw:text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>';
			echo '</div>';
			echo '<div class="tw:ml-3">';
			echo '<p class="tw:text-sm tw:text-yellow-700">';
			printf(
				/* translators: %s: License section link */
				esc_html__( 'License is not activated. Please activate your license in the %s section below to enable these features.', 'frontblocks' ),
				'<a href="#frontblocks_section_license" class="tw:font-medium tw:underline">' . esc_html__( 'License', 'frontblocks' ) . '</a>'
			);
			echo '</p>';
			echo '</div>';
			echo '</div>';
			echo '</div>';
		} else {
			?>
			<p class="tw:text-sm tw:text-gray-600 tw:mt-0 tw:mb-4">
				<?php echo esc_html__( 'Create and manage custom post types with advanced configuration options.', 'frontblocks' ); ?>
			</p>
			<?php
		}
	}

	/**
	 * Render toggle field for enable custom post types.
	 *
	 * @return void
	 */
	public function field_enable_custom_post_types() {
		$options    = get_option( 'frontblocks_settings', array() );
		$enabled    = (bool) ( $options[ $this->option_enable_custom_post_types ] ?? false );
		$is_enabled = $this->is_license_valid;
		$disabled   = ! $is_enabled ? 'disabled' : '';
		?>
		<div class="frbl-custom-post-types-wrapper">
			<div class="tw:flex tw:items-center tw:justify-between tw:mb-4">
				<label for="<?php echo esc_attr( $this->option_enable_custom_post_types ); ?>" class="tw:text-base tw:font-medium tw:text-gray-900">
					<?php echo esc_html__( 'Enable Custom Post Types Builder', 'frontblocks' ); ?>
				</label>
				<label class="frbl-toggle">
					<input type="checkbox" 
						id="<?php echo esc_attr( $this->option_enable_custom_post_types ); ?>" 
						name="frontblocks_settings[<?php echo esc_attr( $this->option_enable_custom_post_types ); ?>]" 
						value="1" 
						<?php checked( true, $enabled ); ?>
						<?php echo esc_attr( $disabled ); ?>
					/>
					<span></span>
				</label>
			</div>
			
			<?php if ( $is_enabled ) : ?>
				<div id="frbl-cpt-builder" class="frbl-cpt-builder" style="<?php echo $enabled ? '' : 'display: none;'; ?>">
					<div class="tw:mt-4 tw:p-4 tw:bg-gray-50 tw:rounded-lg tw:border tw:border-gray-200">
						<label for="frbl-cpt-name" class="tw:block tw:text-sm tw:font-medium tw:text-gray-700 tw:mb-2">
							<?php echo esc_html__( 'Post Type Name', 'frontblocks' ); ?>
						</label>
						<div class="tw:flex tw:gap-2">
							<input 
								type="text" 
								id="frbl-cpt-name" 
								class="tw:flex-1 tw:px-3 tw:py-2 tw:border tw:border-gray-300 tw:rounded-lg tw:focus:outline-none tw:focus:ring-2 tw:focus:ring-primary-500 tw:focus:border-transparent" 
								placeholder="<?php echo esc_attr__( 'e.g., Portfolio, Team, Services', 'frontblocks' ); ?>"
							/>
							<button 
								type="button" 
								id="frbl-create-cpt-btn" 
								class="tw:px-4 tw:py-2 tw:bg-primary-500 tw:text-white tw:rounded-lg tw:hover:bg-primary-600 tw:focus:outline-none tw:focus:ring-2 tw:focus:ring-primary-500 tw:transition-colors"
							>
								<?php echo esc_html__( 'Create', 'frontblocks' ); ?>
							</button>
						</div>
						<p class="tw:text-xs tw:text-gray-500 tw:mt-2">
							<?php echo esc_html__( 'Enter a singular name for your custom post type (e.g., "Portfolio" will create "portfolio" post type).', 'frontblocks' ); ?>
						</p>
					</div>

					<?php do_action( 'frontblocks_render_existing_cpts' ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render PRO features section after the main form.
	 * Shows when frbl_pro_blocks filter returns blocks and license is not active.
	 *
	 * @return void
	 */
	/**
	 * Default PRO blocks list — shown as promotional cards when PRO is not installed.
	 * The frbl_pro_blocks filter lets the PRO plugin override this list.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function get_default_pro_blocks(): array {
		return array(
			array(
				'icon'  => 'meta-fields',
				'title' => __( 'Dynamic Meta Fields', 'frontblocks' ),
				'desc'  => __( 'Bind any paragraph or heading to a custom post meta field, editable from the block editor.', 'frontblocks' ),
			),
			array(
				'icon'  => 'user-text',
				'title' => __( 'User Data Block', 'frontblocks' ),
				'desc'  => __( 'Display logged-in user data with placeholders like {nombre}, {email}, {username}.', 'frontblocks' ),
			),
			array(
				'icon'  => 'fullpage-scroll',
				'title' => __( 'Full Page Scroll', 'frontblocks' ),
				'desc'  => __( 'Full-page scroll navigation between sections with smooth transitions.', 'frontblocks' ),
			),
			array(
				'icon'  => 'language-banner',
				'title' => __( 'Language Banner', 'frontblocks' ),
				'desc'  => __( 'Detect visitor language and show a recommendation banner (WPML/Polylang).', 'frontblocks' ),
			),
			array(
				'icon'  => 'gutenberg',
				'title' => __( 'Gutenberg in Products', 'frontblocks' ),
				'desc'  => __( 'Use the full block editor to build WooCommerce product descriptions.', 'frontblocks' ),
			),
			array(
				'icon'  => 'after-add-to-cart',
				'title' => __( 'After Add to Cart Block', 'frontblocks' ),
				'desc'  => __( 'Insert custom block content right after the Add to Cart button.', 'frontblocks' ),
			),
			array(
				'icon'  => 'simple-prices',
				'title' => __( 'Simple Prices Variable Products', 'frontblocks' ),
				'desc'  => __( 'Simplified price display for variable WooCommerce products.', 'frontblocks' ),
			),
			array(
				'icon'  => 'horizontal-form',
				'title' => __( 'Horizontal Product Form', 'frontblocks' ),
				'desc'  => __( 'Switch the WooCommerce product form to a horizontal layout.', 'frontblocks' ),
			),
			array(
				'icon'  => 'deactivate-tabs',
				'title' => __( 'Deactivate Product Tabs', 'frontblocks' ),
				'desc'  => __( 'Remove the default tabs from WooCommerce product pages.', 'frontblocks' ),
			),
			array(
				'icon'  => 'disable-zoom',
				'title' => __( 'Disable Product Image Zoom', 'frontblocks' ),
				'desc'  => __( 'Remove zoom effect on WooCommerce product images.', 'frontblocks' ),
			),
			array(
				'icon'  => 'share-buttons',
				'title' => __( 'Share Buttons', 'frontblocks' ),
				'desc'  => __( 'Add social share buttons to WooCommerce product pages.', 'frontblocks' ),
			),
			array(
				'icon'  => 'deactivate-description',
				'title' => __( 'Manage Short Description', 'frontblocks' ),
				'desc'  => __( 'Deactivate or move the WooCommerce product short description.', 'frontblocks' ),
			),
			array(
				'icon'  => 'default',
				'title' => __( 'Custom Post Types Builder', 'frontblocks' ),
				'desc'  => __( 'Create and manage custom post types directly from the admin panel.', 'frontblocks' ),
			),
			array(
				'icon'  => 'horizontal-form',
				'title' => __( 'Checkout Inline Fields', 'frontblocks' ),
				'desc'  => __( 'Display address, email and phone fields side by side in the WooCommerce checkout.', 'frontblocks' ),
			),
			array(
				'icon'  => 'popups',
				'title' => __( 'Popups', 'frontblocks' ),
				'desc'  => __( 'Create popups with the block editor and configure when and where they appear.', 'frontblocks' ),
			),
		);
	}

	/**
	 * Render PRO features section after the main form.
	 *
	 * @return void
	 */
	private function render_pro_section(): void {
		$pro_blocks    = apply_filters( 'frbl_pro_blocks', $this->get_default_pro_blocks() );
		$license_valid = function_exists( 'frblp_is_license_valid' ) && frblp_is_license_valid();

		if ( empty( $pro_blocks ) || $license_valid ) {
			return;
		}

		?>
		<div class="frbl-section-wrapper tw:mt-6">
			<div class="frbl-section-header">
				<h2 class="tw:text-2xl tw:font-bold tw:text-gray-900 tw:mb-0">
					<?php echo esc_html__( 'FrontBlocks PRO Features', 'frontblocks' ); ?>
				</h2>
				<div class="tw:text-sm tw:text-gray-600">
					<p class="tw:mt-0 tw:mb-4">
						<?php
						$anchor = frbl_is_pro_active()
							? '<a href="#frontblocks_section_license" class="tw:font-medium tw:text-red-600 tw:hover:text-red-700 tw:underline">' . esc_html__( 'License', 'frontblocks' ) . '</a>'
							: '<a href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings-pro-showcase" target="_blank" rel="noopener noreferrer" class="tw:font-medium tw:text-red-600 tw:hover:text-red-700 tw:underline">FrontBlocks PRO</a>';
						printf(
							frbl_is_pro_active()
								/* translators: %s: license section link */
								? esc_html__( 'Activate your license in the %s section below to unlock all features.', 'frontblocks' )
								/* translators: %s: FrontBlocks PRO link */
								: esc_html__( 'Unlock these features with %s.', 'frontblocks' ),
							$anchor // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- link markup built above from hard-coded HTML.
						);
						?>
					</p>
				</div>
			</div>

			<div class="frbl-features-grid">
				<?php foreach ( $pro_blocks as $block ) : ?>
					<?php UI::show_pro_info_card( $block['icon'], $block['title'], $block['desc'] ); ?>
				<?php endforeach; ?>
			</div>

			<?php if ( ! frbl_is_pro_active() ) : ?>
			<div class="tw:mt-6 tw:text-center">
				<a
					href="https://close.technology/wordpress-plugins/frontblocks-pro/?utm_source=frontblocks&utm_medium=plugin&utm_campaign=settings-pro-cta"
					target="_blank"
					rel="noopener noreferrer"
					class="tw:inline-flex tw:items-center tw:px-6 tw:py-3 tw:border tw:border-transparent tw:text-base tw:font-medium tw:rounded-lg tw:shadow-sm tw:transition-colors tw:duration-200"
					style="background-color: #ef4444; color: #fff;"
					onmouseover="this.style.backgroundColor='#dc2626'"
					onmouseout="this.style.backgroundColor='#ef4444'"
				>
					<?php echo esc_html__( 'Get FrontBlocks PRO', 'frontblocks' ); ?> →
				</a>
			</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render license section (separate from main form).
	 *
	 * @return void
	 */
	private function render_license_section() {
		global $frblp_license;

		?>
		<div class="tw:mt-6">
			<?php
			// Check if license instance exists.
			if ( ! $frblp_license ) {
				?>
				<div class="tw:p-4 tw:rounded-lg tw:bg-red-50 tw:border tw:border-red-200">
					<p class="tw:text-sm tw:text-red-700">
						<?php echo esc_html__( 'License manager not initialized.', 'frontblocks' ); ?>
					</p>
				</div>
				<?php
				return;
			}

			// Check if License class exists (requires FrontBlocks PRO).
			if ( ! class_exists( '\Closemarketing\WPLicenseManager\License' ) ) {
				?>
				<div class="tw:p-4 tw:rounded-lg tw:bg-yellow-50 tw:border tw:border-yellow-200">
					<p class="tw:text-sm tw:text-yellow-700">
						<?php echo esc_html__( 'License management requires FrontBlocks PRO to be installed and active.', 'frontblocks' ); ?>
					</p>
				</div>
				<?php
				return;
			}

			// Render license settings inline.
			$this->render_inline_license_settings( $frblp_license );
			?>
		</div>
		<?php
	}

	/**
	 * Render inline license settings.
	 *
	 * @param \Closemarketing\WPLicenseManager\License $license License instance.
	 * @return void
	 */
	private function render_inline_license_settings( $license ) {
		// Get license data.
		$license_key    = $license->get_option_value( 'apikey' );
		$is_active      = $license->is_license_active();
		$license_status = get_option( 'frontblocks-pro_license_activated', 'Deactivated' );

		?>
		<div class="formscrm-license-wrapper">
			<!-- Main Card -->
			<div class="formscrm-card">
				<!-- Header -->
				<div class="formscrm-card-header">
					<h2><?php echo esc_html__( 'FrontBlocks PRO License', 'frontblocks' ); ?></h2>
					<p><?php echo esc_html__( 'Manage your license to receive automatic updates and support.', 'frontblocks' ); ?></p>
				</div>

				<!-- License Status -->
				<div class="formscrm-form-group">
					<?php if ( $is_active ) : ?>
						<div class="formscrm-status-box formscrm-status-active">
							<span class="formscrm-status-icon">
								<svg class="formscrm-icon" fill="currentColor" viewBox="0 0 20 20">
									<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
								</svg>
							</span>
							<span class="formscrm-status-text"><?php echo esc_html__( 'License Active', 'frontblocks' ); ?></span>
						</div>
					<?php else : ?>
						<div class="formscrm-status-box formscrm-status-inactive">
							<span class="formscrm-status-icon">
								<svg class="formscrm-icon" fill="currentColor" viewBox="0 0 20 20">
									<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
								</svg>
							</span>
							<span class="formscrm-status-text"><?php echo esc_html__( 'License Inactive', 'frontblocks' ); ?></span>
						</div>
					<?php endif; ?>
				</div>

				<!-- License Form -->
				<form method="post" action="options.php" class="formscrm-license-form">
					<?php settings_fields( 'frontblocks-pro_license' ); ?>
					<?php wp_nonce_field( 'Update_License_Options', 'license_nonce' ); ?>

					<!-- License Key Field -->
					<div class="formscrm-form-group">
						<label class="formscrm-label" for="frontblocks-pro_license_apikey">
							<?php echo esc_html__( 'License Key', 'frontblocks' ); ?>
						</label>
						<div class="formscrm-input-group">
							<input 
								type="text" 
								id="frontblocks-pro_license_apikey" 
								name="frontblocks-pro_license_apikey" 
								value="<?php echo esc_attr( $license_key ); ?>" 
								class="formscrm-input"
								placeholder="<?php echo esc_attr__( 'CTECH-XXXXX-XXXXX-XXXXX-XXXXX', 'frontblocks' ); ?>"
								<?php echo $is_active ? 'readonly' : ''; ?>
							/>
							<?php if ( $is_active ) : ?>
								<label class="formscrm-deactivate-label">
									<input type="checkbox" name="frontblocks-pro_license_deactivate_checkbox" value="on" />
									<span><?php echo esc_html__( 'Deactivate', 'frontblocks' ); ?></span>
								</label>
							<?php endif; ?>
						</div>
						<p class="formscrm-help-text">
							<?php
							printf(
								/* translators: %s: Purchase URL */
								esc_html__( 'Enter your license key. You can find it in %s.', 'frontblocks' ),
								'<a href="https://close.technology/my-account/" target="_blank">' . esc_html__( 'your account', 'frontblocks' ) . '</a>'
							);
							?>
						</p>
					</div>

					<!-- License Status -->
					<div class="formscrm-form-group">
						<label class="formscrm-label"><?php echo esc_html__( 'License Status', 'frontblocks' ); ?></label>
						<div class="formscrm-status-box <?php echo $is_active ? 'formscrm-status-active' : 'formscrm-status-inactive'; ?>">
							<span class="formscrm-status-icon">
								<?php if ( $is_active ) : ?>
									<svg class="formscrm-icon" fill="currentColor" viewBox="0 0 20 20">
										<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
									</svg>
								<?php else : ?>
									<svg class="formscrm-icon" fill="currentColor" viewBox="0 0 20 20">
										<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
									</svg>
								<?php endif; ?>
							</span>
							<span class="formscrm-status-text">
								<?php echo $is_active ? esc_html__( 'Active', 'frontblocks' ) : esc_html__( 'Not Activated', 'frontblocks' ); ?>
							</span>
						</div>
					</div>

					<!-- Submit Button -->
					<div class="formscrm-form-actions">
						<button type="submit" name="submit_license" class="formscrm-button formscrm-button-primary">
							<?php echo $is_active ? esc_html__( 'Update License', 'frontblocks' ) : esc_html__( 'Activate License', 'frontblocks' ); ?>
						</button>
					</div>
				</form>
			</div>

			<!-- Sidebar Info -->
			<div class="formscrm-info-card">
				<h3><?php echo esc_html__( 'License Benefits', 'frontblocks' ); ?></h3>
				<p><?php echo esc_html__( 'An active license provides the following benefits:', 'frontblocks' ); ?></p>
				
				<ul class="formscrm-benefits-list">
					<li><?php echo esc_html__( 'Automatic plugin updates', 'frontblocks' ); ?></li>
					<li><?php echo esc_html__( 'Access to new features', 'frontblocks' ); ?></li>
					<li><?php echo esc_html__( 'Priority support', 'frontblocks' ); ?></li>
					<li><?php echo esc_html__( 'Security patches', 'frontblocks' ); ?></li>
				</ul>

				<hr style="margin: 20px 0; border: none; border-top: 1px solid #e2e8f0;">

				<div style="font-size: 0.875rem; color: #64748b;">
					<p style="margin-bottom: 8px;">
						<strong><?php echo esc_html__( 'Need Help?', 'frontblocks' ); ?></strong>
					</p>
					<p style="margin-bottom: 8px;">
						<a href="https://close.technology/wordpress-plugins/frontblocks-pro/" target="_blank" style="color: #8b5cf6; text-decoration: none;">
							<?php echo esc_html__( 'Purchase License', 'frontblocks' ); ?> →
						</a>
					</p>
					<p style="margin-bottom: 8px;">
						<a href="https://close.technology/my-account/" target="_blank" style="color: #8b5cf6; text-decoration: none;">
							<?php echo esc_html__( 'My Account', 'frontblocks' ); ?> →
						</a>
					</p>
					<p>
						<a href="https://close.technology/support/" target="_blank" style="color: #8b5cf6; text-decoration: none;">
							<?php echo esc_html__( 'Support', 'frontblocks' ); ?> →
						</a>
					</p>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Helper method to render PRO toggle fields.
	 *
	 * @param string $option_key Option key.
	 * @return void
	 */
	private function render_pro_toggle( $option_key ) {
		$options    = get_option( 'frontblocks_settings', array() );
		$enabled    = (bool) ( $options[ $option_key ] ?? false );
		$is_enabled = $this->is_license_valid;
		$disabled   = ! $is_enabled ? 'disabled' : '';
		?>
		<label class="frbl-toggle">
			<input type="checkbox" 
				id="<?php echo esc_attr( $option_key ); ?>" 
				name="frontblocks_settings[<?php echo esc_attr( $option_key ); ?>]" 
				value="1" 
				<?php checked( true, $enabled ); ?>
				<?php echo esc_attr( $disabled ); ?>
			/>
			<span></span>
		</label>
		<?php
	}

	/**
	 * Keys of the boolean (checkbox) settings stored in `frontblocks_settings`.
	 *
	 * Shared with the settings export/import, so both agree on which settings are toggles.
	 *
	 * @since 1.5.6
	 * @return string[]
	 */
	public static function get_boolean_option_keys() {
		return array(
			'enable_testimonials',
			'enable_reading_progress',
			'enable_back_button',
			'enable_scroll_top',
			'enable_events',
			'enable_fluid_typography',
			'enable_maintenance',
			'enable_staging',
			Staging::RESTRICT_ACCESS,
			'enable_gutenberg',
			'enable_simple_prices_variable_products',
			'enable_after_add_to_cart',
			'deactivate_short_description',
			'move_content_to_short_description',
			'disable_zoom_images',
			'add_share_buttons',
			'deactivate_product_tabs',
			'horizontal_product_form',
			'enable_variant_display_mode',
			'enable_custom_post_types',
			'enable_fullpage_scroll',
			'enable_language_banner',
			'enable_popups',
			'checkout_inline',
			'disable_cart_coupon',
			'disable_cart_cross_sells',
			'disable_checkout_coupon',
			'disable_checkout_order_notes',
			'disable_checkout_login_prompt',
		);
	}

	/**
	 * Sanitize settings array.
	 *
	 * @param array $value Raw value.
	 * @return array
	 */
	public function sanitize_settings( $value ) {
		// A settings import validates every value itself and has no form nonce.
		if ( class_exists( __NAMESPACE__ . '\\SettingsTransfer' ) && SettingsTransfer::is_importing( $value ) ) {
			return $value;
		}

		// Nonce verification.
		$nonce = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- this reads the nonce that is verified right below.
		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'frontblocks_settings-options' ) ) {
			add_settings_error( 'frontblocks_settings', 'frontblocks_settings_nonce', esc_html__( 'Security check failed. Please try again.', 'frontblocks' ), 'error' );

			return get_option( 'frontblocks_settings', array() );
		}

		if ( ! is_array( $value ) ) {
			return array();
		}

		// Get current options to preserve unchecked checkboxes.
		$current_options = get_option( 'frontblocks_settings', array() );

		// Initialize sanitized array with current values.
		$sanitized = $current_options;

		// List of all boolean options (checkboxes).
		$boolean_options = self::get_boolean_option_keys();

		// Initialize all boolean options to false (unchecked checkboxes are not submitted).
		foreach ( $boolean_options as $option ) {
			$sanitized[ $option ] = false;
		}

		// Process submitted values.
		foreach ( $value as $key => $val ) {
			if ( in_array( $key, $boolean_options, true ) ) {
				$sanitized[ $key ] = (bool) $val;
			} elseif ( $this->option_events_type === $key ) {
				// Sanitize events type: only allow 'cpt' or 'posts'.
				$sanitized[ $key ] = in_array( $val, array( 'cpt', 'posts' ), true ) ? $val : 'cpt';
			} elseif ( $this->option_scroll_top_position === $key ) {
				$sanitized[ $key ] = in_array( $val, array( 'bottom-right', 'bottom-left' ), true ) ? $val : 'bottom-right';
			} elseif ( $this->option_scroll_top_icon_url === $key ) {
				$sanitized[ $key ] = esc_url_raw( $val );
			} elseif ( $this->option_maintenance_title === $key ) {
				$sanitized[ $key ] = sanitize_text_field( $val );
			} elseif ( $this->option_maintenance_image === $key ) {
				$sanitized[ $key ] = absint( $val );
			} elseif ( $this->option_staging_redirect_email === $key ) {
				$sanitized[ $key ] = is_email( sanitize_email( (string) $val ) ) ? sanitize_email( (string) $val ) : '';
			} elseif ( $this->option_staging_blocked_hosts === $key ) {
				$sanitized[ $key ] = implode( "\n", Staging::parse_hosts( (string) $val ) );
			}
		}

		// Ensure mutual exclusion: if both description options are enabled, keep only the last one changed.
		if ( ! empty( $sanitized[ $this->option_deactivate_short_description ] ) && ! empty( $sanitized[ $this->option_move_content_to_short_description ] ) ) {
			// Get current saved values to determine which one was just changed.
			$current_deactivate = ! empty( $current_options[ $this->option_deactivate_short_description ] );
			$current_move       = ! empty( $current_options[ $this->option_move_content_to_short_description ] );

			// If deactivate was already on, turn it off (move is the new one).
			if ( $current_deactivate ) {
				$sanitized[ $this->option_deactivate_short_description ] = false;
			} else {
				// Otherwise turn off move (deactivate is the new one).
				$sanitized[ $this->option_move_content_to_short_description ] = false;
			}
		}

		do_action( 'frontblocks_sanitize_settings', $sanitized );

		return $sanitized;
	}
}
