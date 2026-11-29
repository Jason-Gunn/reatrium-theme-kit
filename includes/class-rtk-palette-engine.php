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
		$css .= ".reatrium-btn-primary { background: var(--ra-accent); border-color: var(--ra-accent); color: var(--ra-accent-fg, #ffffff); }\n";
		$css .= ".rtk-mode-toggle { width: 100%; justify-content: center; margin-bottom: 10px; }\n";

		$custom = trim( (string) ( $s['custom_css'] ?? '' ) );
		if ( $custom !== '' ) {
			$css .= "\n/* Custom ReAtrium Theme CSS */\n" . wp_strip_all_tags( $custom ) . "\n";
		}

		return $css;
	}

	/**
	 * Build comprehensive WP Admin CSS when "Apply theme to WP Admin" is enabled.
	 *
	 * Uses CSS custom properties with full Light / Dark / Auto (`prefers-color-scheme`)
	 * and `data-ra-theme` user-toggle support, dedicated dark admin chrome tokens
	 * (preventing inverted white-on-white admin bar/sidebar in dark mode), and
	 * excludes the Gutenberg Block Editor / Site Editor canvas from classic overrides.
	 */
	public static function build_admin_css( ?array $settings = null ): string {
		$s      = $settings ?? self::get_settings();
		$tokens = self::resolve_tokens( $s );
		$mode   = (string) ( $s['mode'] ?? 'auto' );

		$radius_px = match ( $s['radius'] ?? 'rounded' ) {
			'sharp' => '4px',
			'soft'  => '12px',
			default => '8px',
		};
		$font = self::font_family_css( (string) ( $s['font_stack'] ?? 'system' ) );

		$light_vars = self::tokens_to_css( $tokens['light'] );
		$dark_vars  = self::tokens_to_css( $tokens['dark'] );

		// Dedicated dark chrome tokens for #wpadminbar and #adminmenu so they
		// remain dark, hue-matched, and legible in both Light and Dark modes.
		$dark            = $tokens['dark'];
		$chrome_bg       = $dark['bg'];
		$chrome_surface  = $dark['surface'];
		$chrome_border   = $dark['border'];
		$chrome_text     = $dark['text'];
		$chrome_muted    = $dark['muted'];
		$chrome_accent   = $dark['accent'];
		$chrome_accentfg = self::contrast_color( $chrome_accent );

		$initial_scheme = $mode === 'dark' ? 'dark' : 'light';

		$css  = ":root {\n";
		$css .= "\tcolor-scheme: {$initial_scheme};\n";
		$css .= ( $mode === 'dark' ? $dark_vars : $light_vars );
		$css .= "\t--ra-radius: {$radius_px};\n";
		$css .= "\t--ra-font: {$font};\n";
		$css .= "\t--ra-chrome-bg: {$chrome_bg};\n";
		$css .= "\t--ra-chrome-surface: {$chrome_surface};\n";
		$css .= "\t--ra-chrome-border: {$chrome_border};\n";
		$css .= "\t--ra-chrome-text: {$chrome_text};\n";
		$css .= "\t--ra-chrome-muted: {$chrome_muted};\n";
		$css .= "\t--ra-chrome-accent: {$chrome_accent};\n";
		$css .= "\t--ra-chrome-accent-fg: {$chrome_accentfg};\n";
		$css .= "}\n";

		if ( $mode === 'auto' ) {
			$css .= "@media (prefers-color-scheme: dark) {\n\t:root:not([data-ra-theme=\"light\"]) {\n\t\tcolor-scheme: dark;\n{$dark_vars}\t}\n}\n";
		}

		$css .= ":root[data-ra-theme=\"light\"] {\n\tcolor-scheme: light;\n{$light_vars}}\n";
		$css .= ":root[data-ra-theme=\"dark\"] {\n\tcolor-scheme: dark;\n{$dark_vars}}\n";

		$css .= <<<'CSS'

/* --- Admin Bar (#wpadminbar) --- */
#wpadminbar {
	background: var(--ra-chrome-bg);
	color: var(--ra-chrome-text);
	border-bottom: 1px solid var(--ra-chrome-border);
}
#wpadminbar a,
#wpadminbar .ab-item,
#wpadminbar > #wp-toolbar span.ab-label,
#wpadminbar > #wp-toolbar span.noticon {
	color: var(--ra-chrome-text);
}
#wpadminbar .ab-icon::before,
#wpadminbar .ab-item::before,
#wpadminbar #adminbarsearch::before {
	color: var(--ra-chrome-muted);
}
#wpadminbar:not(.mobile) .ab-top-menu > li:hover > .ab-item,
#wpadminbar:not(.mobile) .ab-top-menu > li > .ab-item:focus,
#wpadminbar .ab-top-menu > li.hover > .ab-item,
#wpadminbar.nojq .quicklinks .ab-top-menu > li > .ab-item:focus {
	background: var(--ra-chrome-surface);
	color: var(--ra-chrome-accent);
}
#wpadminbar:not(.mobile) > #wp-toolbar li:hover span.ab-label,
#wpadminbar:not(.mobile) > #wp-toolbar li.hover span.ab-label,
#wpadminbar:not(.mobile) > #wp-toolbar a:focus span.ab-label,
#wpadminbar .quicklinks .menupop ul li a:hover,
#wpadminbar .quicklinks .menupop ul li a:focus,
#wpadminbar .quicklinks .menupop ul li a:hover strong,
#wpadminbar .quicklinks .menupop ul li a:focus strong,
#wpadminbar li:hover .ab-icon::before,
#wpadminbar li:hover .ab-item::before,
#wpadminbar li a:focus .ab-icon::before,
#wpadminbar li .ab-item:focus::before {
	color: var(--ra-chrome-accent);
}
#wpadminbar .menupop .ab-sub-wrapper,
#wpadminbar .shortlink-input {
	background: var(--ra-chrome-surface);
	border: 1px solid var(--ra-chrome-border);
	box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
}

/* --- Left Admin Menu (#adminmenu) --- */
#adminmenu,
#adminmenuback,
#adminmenuwrap {
	background: var(--ra-chrome-bg);
}
#adminmenuback {
	border-right: 1px solid var(--ra-chrome-border);
}
#adminmenu a,
#adminmenu div.wp-menu-name {
	color: var(--ra-chrome-text);
}
#adminmenu div.wp-menu-image::before {
	color: var(--ra-chrome-muted);
}
#adminmenu li.menu-top:hover,
#adminmenu li.opensub > a.menu-top,
#adminmenu li > a.menu-top:focus {
	background: var(--ra-chrome-surface);
	color: var(--ra-chrome-accent);
}
#adminmenu li.menu-top:hover div.wp-menu-image::before,
#adminmenu li.opensub > a.menu-top div.wp-menu-image::before,
#adminmenu li > a.menu-top:focus div.wp-menu-image::before {
	color: var(--ra-chrome-accent);
}
#adminmenu li.current a.menu-top,
#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu,
#adminmenu li.wp-has-current-submenu .wp-submenu .wp-submenu-head {
	background: var(--ra-chrome-accent) !important;
	color: var(--ra-chrome-accent-fg) !important;
	font-weight: 600;
}
#adminmenu li.current a.menu-top div.wp-menu-image::before,
#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu div.wp-menu-image::before,
#adminmenu li.current a.menu-top:hover div.wp-menu-image::before,
#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu:hover div.wp-menu-image::before {
	color: var(--ra-chrome-accent-fg) !important;
}
#adminmenu .wp-submenu {
	background: var(--ra-chrome-surface);
}
#adminmenu .wp-submenu a {
	color: var(--ra-chrome-muted);
}
#adminmenu .wp-submenu a:hover,
#adminmenu .wp-submenu a:focus {
	color: var(--ra-chrome-accent);
}
#adminmenu .wp-submenu li.current a,
#adminmenu .wp-submenu li.current a:hover,
#adminmenu .wp-submenu li.current a:focus {
	color: var(--ra-chrome-text);
	font-weight: 600;
}
#adminmenu .awaiting-mod,
#adminmenu .update-plugins {
	background: var(--ra-chrome-accent);
	color: var(--ra-chrome-accent-fg);
}
#collapse-button {
	color: var(--ra-chrome-muted);
}
#collapse-button:hover,
#collapse-button:focus {
	color: var(--ra-chrome-accent);
}

/* --- Classic WP Admin Canvas & Typography (excludes Block/Site Editor) --- */
body.wp-admin:not(.block-editor-page) {
	background: var(--ra-bg);
	color: var(--ra-text);
	font-family: var(--ra-font);
}
body.wp-admin:not(.block-editor-page) h1,
body.wp-admin:not(.block-editor-page) h2,
body.wp-admin:not(.block-editor-page) h3,
body.wp-admin:not(.block-editor-page) h4,
body.wp-admin:not(.block-editor-page) .wrap h1,
body.wp-admin:not(.block-editor-page) .wrap h2,
body.wp-admin:not(.block-editor-page) .wrap h3 {
	color: var(--ra-text);
}
body.wp-admin:not(.block-editor-page) a {
	color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) a:hover,
body.wp-admin:not(.block-editor-page) a:focus {
	color: var(--ra-accent);
	filter: brightness(1.1);
}
body.wp-admin:not(.block-editor-page) .description,
body.wp-admin:not(.block-editor-page) p.description,
body.wp-admin:not(.block-editor-page) .form-wrap p,
body.wp-admin:not(.block-editor-page) .displaying-num,
body.wp-admin:not(.block-editor-page) .subtitle,
body.wp-admin:not(.block-editor-page) .post-state,
body.wp-admin:not(.block-editor-page) #wpfooter {
	color: var(--ra-muted);
}
body.wp-admin:not(.block-editor-page) code,
body.wp-admin:not(.block-editor-page) pre {
	background: var(--ra-accent-soft);
	color: var(--ra-text);
	border-radius: 4px;
}

/* --- Screen Options & Help Tabs --- */
body.wp-admin:not(.block-editor-page) #screen-meta {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
}
body.wp-admin:not(.block-editor-page) #screen-meta-links .screen-meta-toggle {
	border-color: var(--ra-border);
}
body.wp-admin:not(.block-editor-page) #screen-meta-links .show-settings {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
	box-shadow: none;
}
body.wp-admin:not(.block-editor-page) #screen-meta-links .show-settings:hover,
body.wp-admin:not(.block-editor-page) #screen-meta-links .show-settings:focus {
	color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) #contextual-help-back {
	background: var(--ra-bg);
	border-color: var(--ra-border);
}
body.wp-admin:not(.block-editor-page) .contextual-help-tabs .active {
	background: var(--ra-bg);
	border-color: var(--ra-border);
	border-left-color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) .contextual-help-tabs a {
	color: var(--ra-muted);
}
body.wp-admin:not(.block-editor-page) .contextual-help-tabs .active a {
	color: var(--ra-text);
}

/* --- Buttons & Actions --- */
body.wp-admin:not(.block-editor-page) .wp-core-ui .button-primary,
.wp-core-ui .button-primary {
	background: var(--ra-accent) !important;
	border-color: var(--ra-accent) !important;
	color: var(--ra-accent-fg, #ffffff) !important;
	border-radius: calc(var(--ra-radius) * 0.75);
	text-shadow: none;
	box-shadow: none;
}
body.wp-admin:not(.block-editor-page) .wp-core-ui .button-primary:hover,
body.wp-admin:not(.block-editor-page) .wp-core-ui .button-primary:focus,
.wp-core-ui .button-primary:hover,
.wp-core-ui .button-primary:focus {
	filter: brightness(0.92);
}
body.wp-admin:not(.block-editor-page) .button,
body.wp-admin:not(.block-editor-page) .button-secondary,
body.wp-admin:not(.block-editor-page) .wrap .page-title-action {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
	border-radius: calc(var(--ra-radius) * 0.75);
}
body.wp-admin:not(.block-editor-page) .button:hover,
body.wp-admin:not(.block-editor-page) .button:focus,
body.wp-admin:not(.block-editor-page) .button-secondary:hover,
body.wp-admin:not(.block-editor-page) .button-secondary:focus,
body.wp-admin:not(.block-editor-page) .wrap .page-title-action:hover,
body.wp-admin:not(.block-editor-page) .wrap .page-title-action:focus {
	background: var(--ra-accent-soft);
	border-color: var(--ra-accent);
	color: var(--ra-accent);
	box-shadow: none;
}
body.wp-admin:not(.block-editor-page) .button-link {
	color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) .button-link-delete,
body.wp-admin:not(.block-editor-page) .submitdelete,
body.wp-admin:not(.block-editor-page) .row-actions .trash a,
body.wp-admin:not(.block-editor-page) .row-actions .delete a {
	color: #f87171;
}

/* --- Sub-filters (.subsubsub), Tabs & Filter Bars --- */
body.wp-admin:not(.block-editor-page) .subsubsub {
	color: var(--ra-muted);
}
body.wp-admin:not(.block-editor-page) .subsubsub a {
	color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) .subsubsub a.current {
	color: var(--ra-text);
	font-weight: 600;
}
body.wp-admin:not(.block-editor-page) .subsubsub a .count,
body.wp-admin:not(.block-editor-page) .subsubsub a.current .count {
	color: var(--ra-muted);
}
body.wp-admin:not(.block-editor-page) .nav-tab-wrapper,
body.wp-admin:not(.block-editor-page) h2.nav-tab-wrapper {
	border-bottom-color: var(--ra-border);
}
body.wp-admin:not(.block-editor-page) .nav-tab {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-muted);
}
body.wp-admin:not(.block-editor-page) .nav-tab:hover,
body.wp-admin:not(.block-editor-page) .nav-tab:focus {
	background: var(--ra-accent-soft);
	color: var(--ra-text);
}
body.wp-admin:not(.block-editor-page) .nav-tab-active,
body.wp-admin:not(.block-editor-page) .nav-tab-active:hover,
body.wp-admin:not(.block-editor-page) .nav-tab-active:focus {
	background: var(--ra-bg);
	border-bottom-color: var(--ra-bg);
	color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) .wp-filter {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
	border-radius: var(--ra-radius);
	box-shadow: none;
}
body.wp-admin:not(.block-editor-page) .filter-links li > a {
	color: var(--ra-muted);
}
body.wp-admin:not(.block-editor-page) .filter-links .current {
	color: var(--ra-text);
	border-bottom-color: var(--ra-accent);
}

/* --- List Tables (.widefat / .wp-list-table) --- */
body.wp-admin:not(.block-editor-page) .widefat,
body.wp-admin:not(.block-editor-page) .wp-list-table {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	border-radius: var(--ra-radius);
	color: var(--ra-text);
	box-shadow: none;
}
body.wp-admin:not(.block-editor-page) .widefat thead th,
body.wp-admin:not(.block-editor-page) .widefat thead td,
body.wp-admin:not(.block-editor-page) .widefat tfoot th,
body.wp-admin:not(.block-editor-page) .widefat tfoot td {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
}
body.wp-admin:not(.block-editor-page) .widefat th,
body.wp-admin:not(.block-editor-page) .widefat td {
	color: var(--ra-text);
	border-color: var(--ra-border);
}
body.wp-admin:not(.block-editor-page) .widefat .column-title strong,
body.wp-admin:not(.block-editor-page) .widefat .row-title {
	color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) .striped > tbody > :nth-child(odd),
body.wp-admin:not(.block-editor-page) ul.striped > :nth-child(odd),
body.wp-admin:not(.block-editor-page) .alternate {
	background: var(--ra-bg);
	background: color-mix(in srgb, var(--ra-bg) 45%, var(--ra-surface));
}
body.wp-admin:not(.block-editor-page) .widefat tbody tr:hover {
	background: var(--ra-accent-soft);
}
body.wp-admin:not(.block-editor-page) .widefat th.sortable a,
body.wp-admin:not(.block-editor-page) .widefat th.sorted a {
	color: var(--ra-text);
}
body.wp-admin:not(.block-editor-page) .tablenav .tablenav-pages a,
body.wp-admin:not(.block-editor-page) .tablenav-pages-navspan.button.disabled {
	background: var(--ra-surface) !important;
	border-color: var(--ra-border) !important;
	color: var(--ra-muted) !important;
}
body.wp-admin:not(.block-editor-page) .plugins .active td,
body.wp-admin:not(.block-editor-page) .plugins .active th {
	background: var(--ra-accent-soft);
}
body.wp-admin:not(.block-editor-page) .plugins .active th.check-column {
	border-left-color: var(--ra-accent);
}

/* --- Forms, Inputs & Selects --- */
body.wp-admin:not(.block-editor-page) input[type="text"],
body.wp-admin:not(.block-editor-page) input[type="search"],
body.wp-admin:not(.block-editor-page) input[type="email"],
body.wp-admin:not(.block-editor-page) input[type="url"],
body.wp-admin:not(.block-editor-page) input[type="password"],
body.wp-admin:not(.block-editor-page) input[type="number"],
body.wp-admin:not(.block-editor-page) input[type="date"],
body.wp-admin:not(.block-editor-page) input[type="time"],
body.wp-admin:not(.block-editor-page) input[type="tel"],
body.wp-admin:not(.block-editor-page) textarea,
body.wp-admin:not(.block-editor-page) select {
	background-color: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
	border-radius: calc(var(--ra-radius) * 0.75);
}
body.wp-admin:not(.block-editor-page) input[type="text"]:focus,
body.wp-admin:not(.block-editor-page) input[type="search"]:focus,
body.wp-admin:not(.block-editor-page) input[type="email"]:focus,
body.wp-admin:not(.block-editor-page) input[type="url"]:focus,
body.wp-admin:not(.block-editor-page) input[type="password"]:focus,
body.wp-admin:not(.block-editor-page) input[type="number"]:focus,
body.wp-admin:not(.block-editor-page) textarea:focus,
body.wp-admin:not(.block-editor-page) select:focus {
	border-color: var(--ra-accent);
	box-shadow: 0 0 0 1px var(--ra-accent);
	color: var(--ra-text);
}
body.wp-admin:not(.block-editor-page) input[type="checkbox"],
body.wp-admin:not(.block-editor-page) input[type="radio"] {
	background-color: var(--ra-surface);
	border-color: var(--ra-border);
}
body.wp-admin:not(.block-editor-page) input[type="checkbox"]:checked,
body.wp-admin:not(.block-editor-page) input[type="radio"]:checked {
	border-color: var(--ra-accent);
}
body.wp-admin:not(.block-editor-page) .form-table th,
body.wp-admin:not(.block-editor-page) .form-table td,
body.wp-admin:not(.block-editor-page) .form-wrap label {
	color: var(--ra-text);
}

/* --- Cards, Meta Boxes, Dashboard Widgets, Plugins & Themes --- */
body.wp-admin:not(.block-editor-page) .wrap .card,
body.wp-admin:not(.block-editor-page) .postbox,
body.wp-admin:not(.block-editor-page) .stuffbox,
body.wp-admin:not(.block-editor-page) .welcome-panel,
body.wp-admin:not(.block-editor-page) .widget,
body.wp-admin:not(.block-editor-page) .widget-top,
body.wp-admin:not(.block-editor-page) .plugin-card,
body.wp-admin:not(.block-editor-page) .theme-browser .theme,
body.wp-admin:not(.block-editor-page) .accordion-section-content,
body.wp-admin:not(.block-editor-page) .menu-item-bar .menu-item-handle,
body.wp-admin:not(.block-editor-page) .menu-item-settings {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
	border-radius: var(--ra-radius);
	box-shadow: none;
}
body.wp-admin:not(.block-editor-page) .postbox-header,
body.wp-admin:not(.block-editor-page) .plugin-card-bottom,
body.wp-admin:not(.block-editor-page) .theme-browser .theme .theme-name {
	background: var(--ra-surface);
	border-color: var(--ra-border);
	color: var(--ra-text);
}
body.wp-admin:not(.block-editor-page) .postbox .handlediv,
body.wp-admin:not(.block-editor-page) .postbox .handle-order-higher,
body.wp-admin:not(.block-editor-page) .postbox .handle-order-lower {
	color: var(--ra-muted);
}
body.wp-admin:not(.block-editor-page) #activity-widget #the-comment-list .comment-item {
	background: var(--ra-bg);
	border-color: var(--ra-border);
}

/* --- Admin Notices --- */
body.wp-admin:not(.block-editor-page) .notice,
body.wp-admin:not(.block-editor-page) div.updated,
body.wp-admin:not(.block-editor-page) div.error {
	background: var(--ra-surface);
	color: var(--ra-text);
	border-top-color: var(--ra-border);
	border-right-color: var(--ra-border);
	border-bottom-color: var(--ra-border);
	box-shadow: none;
}
body.wp-admin:not(.block-editor-page) .notice-dismiss::before {
	color: var(--ra-muted);
}
CSS;

		return $css;
	}

	/**
	 * Build branded wp-login.php CSS when "Brand WordPress Login Page" is enabled.
	 */
	public static function build_login_css( ?array $settings = null ): string {
		$s        = $settings ?? self::get_settings();
		$tokens   = self::resolve_tokens( $s );
		$mode     = (string) ( $s['mode'] ?? 'auto' );
		$logo_url = esc_url( (string) get_option( 'reatrium_logo_url', '' ) );
		if ( $logo_url === '' && defined( 'REATRIUM_PLUGIN_URL' ) ) {
			$logo_url = esc_url( REATRIUM_PLUGIN_URL . 'assets/img/reatrium-logo.svg' );
		}

		$light_vars     = self::tokens_to_css( $tokens['light'] );
		$dark_vars      = self::tokens_to_css( $tokens['dark'] );
		$initial_scheme = $mode === 'dark' ? 'dark' : 'light';
		$font           = self::font_family_css( (string) ( $s['font_stack'] ?? 'system' ) );

		$css  = ":root {\n";
		$css .= "\tcolor-scheme: {$initial_scheme};\n";
		$css .= ( $mode === 'dark' ? $dark_vars : $light_vars );
		$css .= "\t--ra-font: {$font};\n";
		$css .= "}\n";

		if ( $mode === 'auto' ) {
			$css .= "@media (prefers-color-scheme: dark) {\n\t:root {\n\t\tcolor-scheme: dark;\n{$dark_vars}\t}\n}\n";
		}

		$logo_rule = $logo_url !== ''
			? "#login h1 a { background-image: url('{$logo_url}'); background-size: contain; width: 72px; height: 72px; }\n"
			: '';

		$css .= $logo_rule;
		$css .= "body.login { background: var(--ra-bg); color: var(--ra-text); font-family: var(--ra-font); }\n";
		$css .= ".login form { background: var(--ra-surface); border: 1px solid var(--ra-border); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.12); color: var(--ra-text); }\n";
		$css .= ".login label { color: var(--ra-text); }\n";
		$css .= ".login input[type=\"text\"], .login input[type=\"password\"], .login input[type=\"email\"] { background: var(--ra-bg); color: var(--ra-text); border-color: var(--ra-border); border-radius: 8px; }\n";
		$css .= ".login input[type=\"text\"]:focus, .login input[type=\"password\"]:focus, .login input[type=\"email\"]:focus { border-color: var(--ra-accent); box-shadow: 0 0 0 1px var(--ra-accent); }\n";
		$css .= ".login .button-primary { background: var(--ra-accent) !important; border-color: var(--ra-accent) !important; color: var(--ra-accent-fg, #ffffff) !important; border-radius: 8px; text-shadow: none; }\n";
		$css .= ".login #nav a, .login #backtoblog a { color: var(--ra-muted) !important; }\n";
		$css .= ".login #nav a:hover, .login #backtoblog a:hover { color: var(--ra-accent) !important; }\n";
		$css .= ".login .message, .login .notice, .login .success { background: var(--ra-surface); color: var(--ra-text); border-color: var(--ra-border); border-left-color: var(--ra-accent); }\n";

		return $css;
	}

	private static function tokens_to_css( array $tokens ): string {
		$out = '';
		foreach ( $tokens as $key => $val ) {
			$out .= "\t--ra-{$key}: {$val};\n";
		}
		if ( ! isset( $tokens['accent-fg'] ) && isset( $tokens['accent'] ) ) {
			$out .= "\t--ra-accent-fg: " . self::contrast_color( (string) $tokens['accent'] ) . ";\n";
		}
		return $out;
	}

	/**
	 * Choose dark or white foreground ink for WCAG-friendly contrast against a hex background.
	 */
	private static function contrast_color( string $hex ): string {
		$hex = ltrim( $hex, '#' );
		if ( strlen( $hex ) === 3 ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if ( strlen( $hex ) !== 6 ) {
			return '#ffffff';
		}

		$channels = [
			hexdec( substr( $hex, 0, 2 ) ) / 255.0,
			hexdec( substr( $hex, 2, 2 ) ) / 255.0,
			hexdec( substr( $hex, 4, 2 ) ) / 255.0,
		];
		foreach ( $channels as &$c ) {
			$c = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		}
		unset( $c );

		$luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
		return $luminance > 0.36 ? '#0b111f' : '#ffffff';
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
