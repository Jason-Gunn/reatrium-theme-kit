<?php
/**
 * Theme Preset Registry, Auto-Generated Complementary Palette Engine,
 * and CSS Token Generator for ReAtrium Theme Kit.
 *
 * Third-party theme creators can register additional presets via:
 *
 *     add_filter( 'reatrium_register_themes', function ( array $themes ) {
 *         $themes['my_brand'] = [ 'label' => 'My Brand', 'light' => [...], 'dark' => [...] ];
 *         return $themes;
 *     } );
 *
 * @package ReAtrium_Theme_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RTK_Palette_Engine {

	/**
	 * Return default Theme Kit settings merged with saved options.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_settings(): array {
		$defaults = [
			'preset'            => 'reatrium',
			'mode'              => 'auto',      // 'light' | 'dark' | 'auto'
			'allow_user_toggle' => true,
			'auto_generate'     => false,
			'highlight_color'   => '#e8420a',
			'radius'            => 'rounded',   // 'sharp' | 'rounded' | 'soft'
			'density'           => 'comfortable', // 'compact' | 'comfortable'
			'font_stack'        => 'system',    // 'system' | 'humanist' | 'editorial' | 'mono'
			'apply_wp_admin'    => false,
			'brand_login'       => false,
			'custom_css'        => '',
		];

		$saved = get_option( 'reatrium_tk_settings', [] );
		return is_array( $saved ) ? array_merge( $defaults, $saved ) : $defaults;
	}

	/**
	 * Return all built-in and third-party registered theme presets.
	 *
	 * @return array<string, array{label:string, description:string, light:array<string,string>, dark:array<string,string>}>
	 */
	public static function get_presets(): array {
		$presets = [
			'reatrium' => [
				'label'       => __( 'ReAtrium Vermilion (Default)', 'reatrium-theme-kit' ),
				'description' => __( 'Crisp neutral workspace with ReAtrium vermilion accents.', 'reatrium-theme-kit' ),
				'light'       => [
					'bg'          => '#f4f6f9',
					'surface'     => '#ffffff',
					'border'      => '#e2e8f0',
					'text'        => '#0b111f',
					'muted'       => '#64748b',
					'accent'      => '#e8420a',
					'accent-soft' => '#fff4f0',
					'secondary'   => '#0ea5e9',
					'ok-bg'       => '#dcfce7',
					'ok-fg'       => '#166534',
					'warn-bg'     => '#fef3c7',
					'warn-fg'     => '#92400e',
				],
				'dark'        => [
					'bg'          => '#0b111f',
					'surface'     => '#131c31',
					'border'      => '#24314f',
					'text'        => '#f1f5f9',
					'muted'       => '#94a3b8',
					'accent'      => '#ff5c26',
					'accent-soft' => '#2b1915',
					'secondary'   => '#38bdf8',
					'ok-bg'       => '#0f2f1e',
					'ok-fg'       => '#86efac',
					'warn-bg'     => '#33240d',
					'warn-fg'     => '#fcd34d',
				],
			],
			'slate' => [
				'label'       => __( 'Slate Enterprise', 'reatrium-theme-kit' ),
				'description' => __( 'Cool indigo-slate palette suited for consulting and finance teams.', 'reatrium-theme-kit' ),
				'light'       => [
					'bg'          => '#f1f5f9',
					'surface'     => '#ffffff',
					'border'      => '#cbd5e1',
					'text'        => '#0f172a',
					'muted'       => '#475569',
					'accent'      => '#3b5bdb',
					'accent-soft' => '#edf2ff',
					'secondary'   => '#d97706',
					'ok-bg'       => '#dcfce7',
					'ok-fg'       => '#166534',
					'warn-bg'     => '#fef3c7',
					'warn-fg'     => '#92400e',
				],
				'dark'        => [
					'bg'          => '#0f172a',
					'surface'     => '#1e293b',
					'border'      => '#334155',
					'text'        => '#f8fafc',
					'muted'       => '#94a3b8',
					'accent'      => '#6c8cff',
					'accent-soft' => '#1e2847',
					'secondary'   => '#f59e0b',
					'ok-bg'       => '#0f2f1e',
					'ok-fg'       => '#86efac',
					'warn-bg'     => '#33240d',
					'warn-fg'     => '#fcd34d',
				],
			],
			'forest' => [
				'label'       => __( 'Forest Calm', 'reatrium-theme-kit' ),
				'description' => __( 'Warm stone surfaces with grounded emerald accents.', 'reatrium-theme-kit' ),
				'light'       => [
					'bg'          => '#f5f6f3',
					'surface'     => '#ffffff',
					'border'      => '#dfe3dc',
					'text'        => '#14221a',
					'muted'       => '#55665b',
					'accent'      => '#15803d',
					'accent-soft' => '#ecfdf5',
					'secondary'   => '#b45309',
					'ok-bg'       => '#dcfce7',
					'ok-fg'       => '#166534',
					'warn-bg'     => '#fef3c7',
					'warn-fg'     => '#92400e',
				],
				'dark'        => [
					'bg'          => '#0e1712',
					'surface'     => '#16241d',
					'border'      => '#283d32',
					'text'        => '#ecfdf5',
					'muted'       => '#9ab0a2',
					'accent'      => '#22c55e',
					'accent-soft' => '#132d1f',
					'secondary'   => '#f59e0b',
					'ok-bg'       => '#0f2f1e',
					'ok-fg'       => '#86efac',
					'warn-bg'     => '#33240d',
					'warn-fg'     => '#fcd34d',
				],
			],
			'oceanic' => [
				'label'       => __( 'Oceanic Teal', 'reatrium-theme-kit' ),
				'description' => __( 'Airy coastal neutrals with crisp deep-teal highlights.', 'reatrium-theme-kit' ),
				'light'       => [
					'bg'          => '#f0f7f9',
					'surface'     => '#ffffff',
					'border'      => '#d4e6ec',
					'text'        => '#0c222b',
					'muted'       => '#4b6b78',
					'accent'      => '#0f766e',
					'accent-soft' => '#f0fdfa',
					'secondary'   => '#e11d48',
					'ok-bg'       => '#dcfce7',
					'ok-fg'       => '#166534',
					'warn-bg'     => '#fef3c7',
					'warn-fg'     => '#92400e',
				],
				'dark'        => [
					'bg'          => '#08181f',
					'surface'     => '#102630',
					'border'      => '#1e3e4d',
					'text'        => '#ecfeff',
					'muted'       => '#8cb0be',
					'accent'      => '#2dd4bf',
					'accent-soft' => '#103133',
					'secondary'   => '#fb7185',
					'ok-bg'       => '#0f2f1e',
					'ok-fg'       => '#86efac',
					'warn-bg'     => '#33240d',
					'warn-fg'     => '#fcd34d',
				],
			],
			'high_contrast' => [
				'label'       => __( 'High Contrast', 'reatrium-theme-kit' ),
				'description' => __( 'Maximum legibility with crisp borders and AAA-friendly contrast.', 'reatrium-theme-kit' ),
				'light'       => [
					'bg'          => '#ffffff',
					'surface'     => '#ffffff',
					'border'      => '#0f172a',
					'text'        => '#000000',
					'muted'       => '#334155',
					'accent'      => '#0000ee',
					'accent-soft' => '#eef2ff',
					'secondary'   => '#9a3412',
					'ok-bg'       => '#dcfce7',
					'ok-fg'       => '#052e16',
					'warn-bg'     => '#fef08a',
					'warn-fg'     => '#422006',
				],
				'dark'        => [
					'bg'          => '#000000',
					'surface'     => '#0a0a0a',
					'border'      => '#e2e8f0',
					'text'        => '#ffffff',
					'muted'       => '#cbd5e1',
					'accent'      => '#60a5fa',
					'accent-soft' => '#172554',
					'secondary'   => '#fbbf24',
					'ok-bg'       => '#052e16',
					'ok-fg'       => '#bbf7d0',
					'warn-bg'     => '#422006',
					'warn-fg'     => '#fef08a',
				],
			],
		];

		/**
		 * Filter registered ReAtrium theme presets.
		 *
		 * @param array $presets Theme presets keyed by slug.
		 */
		return (array) apply_filters( 'reatrium_register_themes', $presets );
	}

	/**
	 * Auto-generate a cohesive Light + Dark token palette from a single hex highlight color,
	 * including a complementary secondary hue (+180deg) and subtly tinted neutrals.
	 *
	 * @return array{light:array<string,string>, dark:array<string,string>}
	 */
	public static function generate_from_hex( string $hex ): array {
		$hex = sanitize_hex_color( $hex ) ?: '#e8420a';
		[ $h, $s, $l ] = self::hex_to_hsl( $hex );

		$comp_h   = fmod( $h + 180.0, 360.0 );
		$light_ac = self::hsl_to_hex( $h, min( 90.0, max( 45.0, $s ) ), min( 50.0, max( 35.0, $l ) ) );
		$dark_ac  = self::hsl_to_hex( $h, min( 95.0, max( 55.0, $s ) ), min( 68.0, max( 56.0, $l + 12.0 ) ) );

		return [
			'light' => [
				'bg'          => self::hsl_to_hex( $h, 16.0, 96.5 ),
				'surface'     => '#ffffff',
				'border'      => self::hsl_to_hex( $h, 14.0, 88.0 ),
				'text'        => self::hsl_to_hex( $h, 28.0, 10.0 ),
				'muted'       => self::hsl_to_hex( $h, 12.0, 42.0 ),
				'accent'      => $light_ac,
				'accent-soft' => self::hsl_to_hex( $h, 85.0, 96.0 ),
				'secondary'   => self::hsl_to_hex( $comp_h, 68.0, 42.0 ),
				'ok-bg'       => '#dcfce7',
				'ok-fg'       => '#166534',
				'warn-bg'     => '#fef3c7',
				'warn-fg'     => '#92400e',
			],
			'dark'  => [
				'bg'          => self::hsl_to_hex( $h, 24.0, 8.0 ),
				'surface'     => self::hsl_to_hex( $h, 22.0, 13.0 ),
				'border'      => self::hsl_to_hex( $h, 18.0, 23.0 ),
				'text'        => self::hsl_to_hex( $h, 15.0, 95.0 ),
				'muted'       => self::hsl_to_hex( $h, 14.0, 66.0 ),
				'accent'      => $dark_ac,
				'accent-soft' => self::hsl_to_hex( $h, 40.0, 17.0 ),
				'secondary'   => self::hsl_to_hex( $comp_h, 75.0, 62.0 ),
				'ok-bg'       => '#0f2f1e',
				'ok-fg'       => '#86efac',
				'warn-bg'     => '#33240d',
				'warn-fg'     => '#fcd34d',
			],
		];
	}

	/**
	 * Resolve the active Light + Dark token arrays based on current settings.
	 *
	 * @return array{light:array<string,string>, dark:array<string,string>}
	 */
	public static function resolve_tokens( ?array $settings = null ): array {
		$settings = $settings ?? self::get_settings();

		if ( ! empty( $settings['auto_generate'] ) && ! empty( $settings['highlight_color'] ) ) {
			return self::generate_from_hex( (string) $settings['highlight_color'] );
		}

		$presets = self::get_presets();
		$slug    = (string) ( $settings['preset'] ?? 'reatrium' );
		$chosen  = $presets[ $slug ] ?? $presets['reatrium'];

		return [
			'light' => $chosen['light'],
			'dark'  => $chosen['dark'],
		];
	}

	/**
	 * Return CSS font-family stack for the chosen typography preset.
	 */
	public static function font_family_css( string $stack ): string {
		return match ( $stack ) {
			'humanist'  => '"Segoe UI", "Trebuchet MS", Candara, system-ui, sans-serif',
			'editorial' => 'Georgia, "Iowan Old Style", "Palatino Linotype", serif',
			'mono'      => 'ui-monospace, SFMono-Regular, Menlo, Consolas, monospace',
			default     => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
		};
	}

	/**
	 * Build complete portal CSS overrides (tokens, dark/light/auto mode, radius, density, font, custom CSS).
	 */
	public static function build_portal_css( ?array $settings = null ): string {
		$s      = $settings ?? self::get_settings();
		$tokens = self::resolve_tokens( $s );
		$mode   = (string) ( $s['mode'] ?? 'auto' );

		$radius_px = match ( $s['radius'] ?? 'rounded' ) {
			'sharp' => '4px',
			'soft'  => '16px',
			default => '10px',
		};
		$card_pad = ( $s['density'] ?? 'comfortable' ) === 'compact' ? '14px 16px' : '20px 24px';
		$content_pad = ( $s['density'] ?? 'comfortable' ) === 'compact' ? '18px' : '28px';
		$font     = self::font_family_css( (string) ( $s['font_stack'] ?? 'system' ) );

		$light_vars = self::tokens_to_css( $tokens['light'] );
		$dark_vars  = self::tokens_to_css( $tokens['dark'] );

		$css  = ":root {\n";
		$css .= ( $mode === 'dark' ? $dark_vars : $light_vars );
		$css .= "\t--ra-radius: {$radius_px};\n";
		$css .= "\t--ra-card-pad: {$card_pad};\n";
		$css .= "\t--ra-content-pad: {$content_pad};\n";
		$css .= "\t--ra-font: {$font};\n";
		$css .= "}\n";

		if ( $mode === 'auto' ) {
			$css .= "@media (prefers-color-scheme: dark) {\n\t:root:not([data-ra-theme=\"light\"]) {\n{$dark_vars}\t}\n}\n";
		}

		// Explicit user toggle overrides (data-ra-theme="light" | "dark").
		$css .= ":root[data-ra-theme=\"light\"] {\n{$light_vars}}\n";
		$css .= ":root[data-ra-theme=\"dark\"] {\n{$dark_vars}}\n";

		// Apply layout, typography, and dark-mode input readability.
		$css .= "body.reatrium-body { font-family: var(--ra-font); }\n";
		$css .= ".reatrium-content { padding: var(--ra-content-pad); }\n";
		$css .= ".reatrium-card { border-radius: var(--ra-radius); padding: var(--ra-card-pad); }\n";
		$css .= ".reatrium-btn, .reatrium-field input[type=\"text\"], .reatrium-field select, .reatrium-field textarea, .reatrium-inline-form input[type=\"text\"] { border-radius: calc(var(--ra-radius) * 0.8); background: var(--ra-surface); color: var(--ra-text); }\n";
		$css .= ".reatrium-btn-primary { background: var(--ra-accent); border-color: var(--ra-accent); color: #ffffff; }\n";
		$css .= ".rtk-mode-toggle { width: 100%; justify-content: center; margin-bottom: 10px; }\n";

		$custom = trim( (string) ( $s['custom_css'] ?? '' ) );
		if ( $custom !== '' ) {
			$css .= "\n/* Custom ReAtrium Theme CSS */\n" . wp_strip_all_tags( $custom ) . "\n";
		}

		return $css;
	}

	/**
	 * Build lightweight WP Admin CSS when "Apply theme to WP Admin" is enabled.
	 */
	public static function build_admin_css( ?array $settings = null ): string {
		$s      = $settings ?? self::get_settings();
		$tokens = self::resolve_tokens( $s );
		$mode   = (string) ( $s['mode'] ?? 'auto' );
		$active = $mode === 'dark' ? $tokens['dark'] : $tokens['light'];

		$accent = $active['accent'];
		$soft   = $active['accent-soft'];
		$bg     = $active['bg'];
		$surf   = $active['surface'];
		$text   = $active['text'];
		$border = $active['border'];

		return "
			#wpadminbar { background: {$text}; }
			#adminmenu, #adminmenu .wp-submenu, #adminmenuback, #adminmenuwrap { background: {$text}; }
			#adminmenu li.current a.menu-top, #adminmenu li.wp-has-current-submenu a.wp-has-current-submenu { background: {$accent} !important; color: #fff !important; }
			#adminmenu a:hover, #adminmenu li.menu-top:hover { color: {$accent} !important; }
			.wp-core-ui .button-primary { background: {$accent} !important; border-color: {$accent} !important; color: #fff !important; }
			.wp-core-ui .button-primary:hover { filter: brightness(0.92); }
			body.wp-admin { background: {$bg}; }
			.wrap .card { border-color: {$border}; background: {$surf}; }
			.nav-tab-active, .nav-tab-active:hover { background: {$soft}; border-bottom-color: {$soft}; color: {$accent}; }
		";
	}

	/**
	 * Build branded wp-login.php CSS when "Brand WordPress Login Page" is enabled.
	 */
	public static function build_login_css( ?array $settings = null ): string {
		$s        = $settings ?? self::get_settings();
		$tokens   = self::resolve_tokens( $s );
		$mode     = (string) ( $s['mode'] ?? 'auto' );
		$active   = $mode === 'dark' ? $tokens['dark'] : $tokens['light'];
		$logo_url = esc_url( (string) get_option( 'reatrium_logo_url', '' ) );
		if ( $logo_url === '' && defined( 'REATRIUM_PLUGIN_URL' ) ) {
			$logo_url = esc_url( REATRIUM_PLUGIN_URL . 'assets/img/reatrium-logo.svg' );
		}

		$logo_rule = $logo_url !== ''
			? "#login h1 a { background-image: url('{$logo_url}'); background-size: contain; width: 72px; height: 72px; }"
			: '';

		return "
			body.login { background: {$active['bg']}; color: {$active['text']}; font-family: " . self::font_family_css( (string) $s['font_stack'] ) . "; }
			{$logo_rule}
			.login form { background: {$active['surface']}; border: 1px solid {$active['border']}; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
			.login label { color: {$active['text']}; }
			.login .button-primary { background: {$active['accent']} !important; border-color: {$active['accent']} !important; border-radius: 8px; }
			.login #nav a, .login #backtoblog a { color: {$active['muted']} !important; }
		";
	}

	private static function tokens_to_css( array $tokens ): string {
		$out = '';
		foreach ( $tokens as $key => $val ) {
			$out .= "\t--ra-{$key}: {$val};\n";
		}
		return $out;
	}

	/**
	 * @return array{0:float, 1:float, 2:float} [H (0-360), S (0-100), L (0-100)]
	 */
	private static function hex_to_hsl( string $hex ): array {
		$hex = ltrim( $hex, '#' );
		if ( strlen( $hex ) === 3 ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$r = hexdec( substr( $hex, 0, 2 ) ) / 255.0;
		$g = hexdec( substr( $hex, 2, 2 ) ) / 255.0;
		$b = hexdec( substr( $hex, 4, 2 ) ) / 255.0;

		$max = max( $r, $g, $b );
		$min = min( $r, $g, $b );
		$l   = ( $max + $min ) / 2.0;

		if ( $max === $min ) {
			$h = 0.0;
			$s = 0.0;
		} else {
			$d = $max - $min;
			$s = $l > 0.5 ? $d / ( 2.0 - $max - $min ) : $d / ( $max + $min );
			if ( $max === $r ) {
				$h = ( $g - $b ) / $d + ( $g < $b ? 6.0 : 0.0 );
			} elseif ( $max === $g ) {
				$h = ( $b - $r ) / $d + 2.0;
			} else {
				$h = ( $r - $g ) / $d + 4.0;
			}
			$h *= 60.0;
		}

		return [ $h, $s * 100.0, $l * 100.0 ];
	}

	private static function hsl_to_hex( float $h, float $s, float $l ): string {
		$h = fmod( $h, 360.0 );
		if ( $h < 0 ) {
			$h += 360.0;
		}
		$s = max( 0.0, min( 100.0, $s ) ) / 100.0;
		$l = max( 0.0, min( 100.0, $l ) ) / 100.0;

		$c = ( 1.0 - abs( 2.0 * $l - 1.0 ) ) * $s;
		$x = $c * ( 1.0 - abs( fmod( $h / 60.0, 2.0 ) - 1.0 ) );
		$m = $l - ( $c / 2.0 );

		if ( $h < 60 ) {
			[ $r, $g, $b ] = [ $c, $x, 0.0 ];
		} elseif ( $h < 120 ) {
			[ $r, $g, $b ] = [ $x, $c, 0.0 ];
		} elseif ( $h < 180 ) {
			[ $r, $g, $b ] = [ 0.0, $c, $x ];
		} elseif ( $h < 240 ) {
			[ $r, $g, $b ] = [ 0.0, $x, $c ];
		} elseif ( $h < 300 ) {
			[ $r, $g, $b ] = [ $x, 0.0, $c ];
		} else {
			[ $r, $g, $b ] = [ $c, 0.0, $x ];
		}

		return sprintf(
			'#%02x%02x%02x',
			(int) round( ( $r + $m ) * 255 ),
			(int) round( ( $g + $m ) * 255 ),
			(int) round( ( $b + $m ) * 255 )
		);
	}
}
