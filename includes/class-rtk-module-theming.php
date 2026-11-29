<?php
/**
 * Main ReAtrium Module: ReAtrium Theme Kit.
 *
 * Hooks into ReAtrium's portal shell, WordPress Admin, wp-login.php,
 * Gutenberg Blocks, Page Templates, and Block Bindings metadata.
 *
 * @package ReAtrium_Theme_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RTK_Module_Theming extends ReAtrium_Abstract_Module {

	public function id(): string {
		return 'theme_kit';
	}

	public function name(): string {
		return __( 'ReAtrium Theme Kit & Components', 'reatrium-theme-kit' );
	}

	public function description(): string {
		return __( 'Color themes, dark/light/auto mode, auto-generated palettes, WP Admin & login branding, custom Gutenberg blocks, and intranet page templates.', 'reatrium-theme-kit' );
	}

	public function icon(): string {
		return '🎨';
	}

	public function version(): string {
		return RTK_VERSION;
	}

	public function zone(): string {
		return 'hybrid';
	}

	public function register( ReAtrium_Loader $loader ): void {
		// Portal theming hooks.
		$loader->add_action( 'reatrium_portal_head', $this, 'render_portal_head' );
		$loader->add_action( 'reatrium_portal_sidebar_after_nav', $this, 'render_mode_toggle' );

		// Optional WP Admin & Login theming.
		$loader->add_action( 'admin_head', $this, 'maybe_render_admin_css' );
		$loader->add_action( 'login_head', $this, 'maybe_render_login_css' );

		// Components: Dynamic Gutenberg blocks, Block Bindings meta, and Intranet Page Templates.
		( new RTK_Blocks() )->register( $loader );
		( new RTK_Page_Templates() )->register( $loader );

		// Admin settings page under ReAtrium menu.
		if ( is_admin() ) {
			$loader->add_action( 'admin_menu', $this, 'register_submenu', 20 );
		}
	}

	public function register_submenu(): void {
		add_submenu_page(
			'reatrium-settings',
			__( 'Theme Kit', 'reatrium-theme-kit' ),
			__( 'Theme Kit', 'reatrium-theme-kit' ),
			'manage_options',
			'reatrium-theme-kit',
			[ $this, 'render_admin_page' ]
		);
	}

	public function render_portal_head(): void {
		$settings = RTK_Palette_Engine::get_settings();
		$css      = RTK_Palette_Engine::build_portal_css( $settings );

		echo "<style id=\"reatrium-theme-kit-css\">\n" . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( ! empty( $settings['allow_user_toggle'] ) ) {
			// Apply saved user preference immediately before first paint to prevent flash.
			echo '<script>(function(){try{var t=localStorage.getItem("reatrium_theme_mode");if(t==="light"||t==="dark"){document.documentElement.setAttribute("data-ra-theme",t);}}catch(e){}})();</script>' . "\n";
		}
	}

	public function render_mode_toggle(): void {
		$settings = RTK_Palette_Engine::get_settings();
		if ( empty( $settings['allow_user_toggle'] ) ) {
			return;
		}
		?>
		<button type="button" class="reatrium-btn rtk-mode-toggle" id="rtk-theme-toggle" aria-label="<?php esc_attr_e( 'Toggle light or dark mode', 'reatrium-theme-kit' ); ?>">
			🌗 <span><?php esc_html_e( 'Switch Theme', 'reatrium-theme-kit' ); ?></span>
		</button>
		<script>
		(function(){
			var btn = document.getElementById('rtk-theme-toggle');
			if (!btn) return;
			btn.addEventListener('click', function(){
				var root = document.documentElement;
				var cur  = root.getAttribute('data-ra-theme');
				if (!cur) {
					cur = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
				}
				var next = cur === 'dark' ? 'light' : 'dark';
				root.setAttribute('data-ra-theme', next);
				try { localStorage.setItem('reatrium_theme_mode', next); } catch(e) {}
			});
		})();
		</script>
		<?php
	}

	public function maybe_render_admin_css(): void {
		$settings = RTK_Palette_Engine::get_settings();
		if ( empty( $settings['apply_wp_admin'] ) ) {
			return;
		}
		echo "<style id=\"reatrium-tk-admin-css\">\n" . RTK_Palette_Engine::build_admin_css( $settings ) . "\n</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( ! empty( $settings['allow_user_toggle'] ) ) {
			echo '<script>(function(){try{var t=localStorage.getItem("reatrium_theme_mode");if(t==="light"||t==="dark"){document.documentElement.setAttribute("data-ra-theme",t);}}catch(e){}})();</script>' . "\n";
		}
	}

	public function maybe_render_login_css(): void {
		$settings = RTK_Palette_Engine::get_settings();
		if ( empty( $settings['brand_login'] ) ) {
			return;
		}
		echo "<style id=\"reatrium-tk-login-css\">\n" . RTK_Palette_Engine::build_login_css( $settings ) . "\n</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function render_admin_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'reatrium-theme-kit' ) );
		}

		$presets = RTK_Palette_Engine::get_presets();
		$notice  = '';
		$error   = '';

		// Handle Theme Settings save.
		if ( isset( $_POST['rtk_save_theme'] ) && check_admin_referer( 'rtk_theme_nonce' ) ) {
			$preset = sanitize_key( wp_unslash( $_POST['rtk_preset'] ?? 'reatrium' ) );
			if ( ! isset( $presets[ $preset ] ) ) {
				$preset = 'reatrium';
			}

			$mode = sanitize_key( wp_unslash( $_POST['rtk_mode'] ?? 'auto' ) );
			if ( ! in_array( $mode, [ 'light', 'dark', 'auto' ], true ) ) {
				$mode = 'auto';
			}

			$radius = sanitize_key( wp_unslash( $_POST['rtk_radius'] ?? 'rounded' ) );
			if ( ! in_array( $radius, [ 'sharp', 'rounded', 'soft' ], true ) ) {
				$radius = 'rounded';
			}

			$density = sanitize_key( wp_unslash( $_POST['rtk_density'] ?? 'comfortable' ) );
			if ( ! in_array( $density, [ 'compact', 'comfortable' ], true ) ) {
				$density = 'comfortable';
			}

			$font = sanitize_key( wp_unslash( $_POST['rtk_font_stack'] ?? 'system' ) );
			if ( ! in_array( $font, [ 'system', 'humanist', 'editorial', 'mono' ], true ) ) {
				$font = 'system';
			}

			$settings = [
				'preset'            => $preset,
				'mode'              => $mode,
				'allow_user_toggle' => ! empty( $_POST['rtk_allow_user_toggle'] ),
				'auto_generate'     => ! empty( $_POST['rtk_auto_generate'] ),
				'highlight_color'   => sanitize_hex_color( wp_unslash( $_POST['rtk_highlight_color'] ?? '#e8420a' ) ) ?: '#e8420a',
				'radius'            => $radius,
				'density'           => $density,
				'font_stack'        => $font,
				'apply_wp_admin'    => ! empty( $_POST['rtk_apply_wp_admin'] ),
				'brand_login'       => ! empty( $_POST['rtk_brand_login'] ),
				'custom_css'        => wp_strip_all_tags( (string) wp_unslash( $_POST['rtk_custom_css'] ?? '' ) ),
			];

			update_option( 'reatrium_tk_settings', $settings );
			$notice = __( 'Theme settings saved.', 'reatrium-theme-kit' );
		}

		// Handle JSON Theme Import.
		if ( isset( $_POST['rtk_import_json'] ) && check_admin_referer( 'rtk_theme_nonce' ) ) {
			$raw     = trim( (string) wp_unslash( $_POST['rtk_json_payload'] ?? '' ) );
			$decoded = json_decode( $raw, true );
			if ( ! is_array( $decoded ) ) {
				$error = __( 'Invalid JSON theme preset.', 'reatrium-theme-kit' );
			} else {
				$current = RTK_Palette_Engine::get_settings();
				$allowed = array_intersect_key( $decoded, $current );
				$merged  = array_merge( $current, $allowed );

				$merged['preset']            = isset( $presets[ $merged['preset'] ] ) ? $merged['preset'] : 'reatrium';
				$merged['mode']              = in_array( $merged['mode'], [ 'light', 'dark', 'auto' ], true ) ? $merged['mode'] : 'auto';
				$merged['radius']            = in_array( $merged['radius'], [ 'sharp', 'rounded', 'soft' ], true ) ? $merged['radius'] : 'rounded';
				$merged['density']           = in_array( $merged['density'], [ 'compact', 'comfortable' ], true ) ? $merged['density'] : 'comfortable';
				$merged['font_stack']        = in_array( $merged['font_stack'], [ 'system', 'humanist', 'editorial', 'mono' ], true ) ? $merged['font_stack'] : 'system';
				$merged['highlight_color']   = sanitize_hex_color( (string) $merged['highlight_color'] ) ?: '#e8420a';
				$merged['custom_css']        = wp_strip_all_tags( (string) $merged['custom_css'] );
				$merged['allow_user_toggle'] = (bool) $merged['allow_user_toggle'];
				$merged['auto_generate']     = (bool) $merged['auto_generate'];
				$merged['apply_wp_admin']    = (bool) $merged['apply_wp_admin'];
				$merged['brand_login']       = (bool) $merged['brand_login'];

				update_option( 'reatrium_tk_settings', $merged );
				$notice = __( 'Theme JSON preset imported successfully.', 'reatrium-theme-kit' );
			}
		}

		$settings = RTK_Palette_Engine::get_settings();
		$tokens   = RTK_Palette_Engine::resolve_tokens( $settings );

		include RTK_PLUGIN_DIR . 'admin/views/theme-settings.php';
	}
}
