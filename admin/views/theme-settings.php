<?php
/**
 * Admin View: ReAtrium Theme Kit Settings.
 *
 * @package ReAtrium_Theme_Kit
 *
 * @var array  $presets
 * @var array  $settings
 * @var array  $tokens
 * @var string $notice
 * @var string $error
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$export_json = wp_json_encode( $settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
?>
<div class="wrap">
	<h1>🎨 <?php esc_html_e( 'ReAtrium Theme Kit', 'reatrium-theme-kit' ); ?></h1>
	<p class="description">
		<?php esc_html_e( 'Customize your intranet palette, dark/light mode, typography, WP Admin/login styling, and export or import shareable JSON theme presets.', 'reatrium-theme-kit' ); ?>
	</p>

	<?php if ( ! empty( $notice ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
	<?php endif; ?>
	<?php if ( ! empty( $error ) ) : ?>
		<div class="notice notice-error is-dismissible"><p><?php echo esc_html( $error ); ?></p></div>
	<?php endif; ?>

	<div class="card" style="max-width:860px;padding:14px 18px;margin-top:14px;">
		<strong><?php esc_html_e( 'Active Palette Preview:', 'reatrium-theme-kit' ); ?></strong>
		<div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:10px;">
			<?php foreach ( [ 'light' => __( 'Light Mode', 'reatrium-theme-kit' ), 'dark' => __( 'Dark Mode', 'reatrium-theme-kit' ) ] as $m_key => $m_label ) : ?>
				<?php $t = $tokens[ $m_key ]; ?>
				<div style="flex:1;min-width:260px;padding:12px;border-radius:10px;background:<?php echo esc_attr( $t['bg'] ); ?>;border:1px solid <?php echo esc_attr( $t['border'] ); ?>;color:<?php echo esc_attr( $t['text'] ); ?>;">
					<div style="font-size:12px;font-weight:700;margin-bottom:8px;"><?php echo esc_html( $m_label ); ?></div>
					<div style="display:flex;gap:6px;align-items:center;">
						<?php foreach ( [ 'surface', 'accent', 'accent-soft', 'secondary', 'text' ] as $swatch ) : ?>
							<span title="<?php echo esc_attr( $swatch . ': ' . ( $t[ $swatch ] ?? '' ) ); ?>" style="display:inline-block;width:24px;height:24px;border-radius:6px;background:<?php echo esc_attr( $t[ $swatch ] ?? '#ccc' ); ?>;border:1px solid rgba(128,128,128,0.3);"></span>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<form method="post" style="max-width:860px;margin-top:16px;">
		<?php wp_nonce_field( 'rtk_theme_nonce' ); ?>
		<input type="hidden" name="rtk_save_theme" value="1">

		<table class="form-table">
			<tr>
				<th><label for="rtk_preset"><?php esc_html_e( 'Color Theme Preset', 'reatrium-theme-kit' ); ?></label></th>
				<td>
					<select id="rtk_preset" name="rtk_preset">
						<?php foreach ( $presets as $slug => $preset ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $settings['preset'], $slug ); ?>>
								<?php echo esc_html( $preset['label'] ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<p class="description"><?php esc_html_e( 'Each built-in preset includes calibrated Light and Dark mode tokens.', 'reatrium-theme-kit' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Auto-Generated Palette', 'reatrium-theme-kit' ); ?></th>
				<td>
					<label style="display:block;margin-bottom:8px;">
						<input type="checkbox" name="rtk_auto_generate" value="1" <?php checked( ! empty( $settings['auto_generate'] ) ); ?>>
						<?php esc_html_e( 'Auto-generate Light & Dark palettes + complementary accent from highlight color below', 'reatrium-theme-kit' ); ?>
					</label>
					<input type="color" name="rtk_highlight_color" value="<?php echo esc_attr( $settings['highlight_color'] ); ?>">
					<span class="description" style="margin-left:8px;"><?php esc_html_e( 'Overrides preset colors when checked.', 'reatrium-theme-kit' ); ?></span>
				</td>
			</tr>
			<tr>
				<th><label for="rtk_mode"><?php esc_html_e( 'Appearance Mode', 'reatrium-theme-kit' ); ?></label></th>
				<td>
					<select id="rtk_mode" name="rtk_mode">
						<option value="auto" <?php selected( $settings['mode'], 'auto' ); ?>><?php esc_html_e( 'Auto (follow OS prefers-color-scheme)', 'reatrium-theme-kit' ); ?></option>
						<option value="light" <?php selected( $settings['mode'], 'light' ); ?>><?php esc_html_e( 'Light', 'reatrium-theme-kit' ); ?></option>
						<option value="dark" <?php selected( $settings['mode'], 'dark' ); ?>><?php esc_html_e( 'Dark', 'reatrium-theme-kit' ); ?></option>
					</select>
					<br>
					<label style="display:inline-block;margin-top:8px;">
						<input type="checkbox" name="rtk_allow_user_toggle" value="1" <?php checked( ! empty( $settings['allow_user_toggle'] ) ); ?>>
						<?php esc_html_e( 'Show Light/Dark quick toggle button in portal sidebar for employees', 'reatrium-theme-kit' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Layout & Typography', 'reatrium-theme-kit' ); ?></th>
				<td style="display:flex;gap:16px;flex-wrap:wrap;">
					<label>
						<?php esc_html_e( 'Corners:', 'reatrium-theme-kit' ); ?><br>
						<select name="rtk_radius">
							<option value="sharp" <?php selected( $settings['radius'], 'sharp' ); ?>><?php esc_html_e( 'Sharp (4px)', 'reatrium-theme-kit' ); ?></option>
							<option value="rounded" <?php selected( $settings['radius'], 'rounded' ); ?>><?php esc_html_e( 'Rounded (10px)', 'reatrium-theme-kit' ); ?></option>
							<option value="soft" <?php selected( $settings['radius'], 'soft' ); ?>><?php esc_html_e( 'Soft (16px)', 'reatrium-theme-kit' ); ?></option>
						</select>
					</label>
					<label>
						<?php esc_html_e( 'Density:', 'reatrium-theme-kit' ); ?><br>
						<select name="rtk_density">
							<option value="comfortable" <?php selected( $settings['density'], 'comfortable' ); ?>><?php esc_html_e( 'Comfortable', 'reatrium-theme-kit' ); ?></option>
							<option value="compact" <?php selected( $settings['density'], 'compact' ); ?>><?php esc_html_e( 'Compact', 'reatrium-theme-kit' ); ?></option>
						</select>
					</label>
					<label>
						<?php esc_html_e( 'Font Stack:', 'reatrium-theme-kit' ); ?><br>
						<select name="rtk_font_stack">
							<option value="system" <?php selected( $settings['font_stack'], 'system' ); ?>><?php esc_html_e( 'System Sans (Default)', 'reatrium-theme-kit' ); ?></option>
							<option value="humanist" <?php selected( $settings['font_stack'], 'humanist' ); ?>><?php esc_html_e( 'Humanist Sans', 'reatrium-theme-kit' ); ?></option>
							<option value="editorial" <?php selected( $settings['font_stack'], 'editorial' ); ?>><?php esc_html_e( 'Editorial Serif', 'reatrium-theme-kit' ); ?></option>
							<option value="mono" <?php selected( $settings['font_stack'], 'mono' ); ?>><?php esc_html_e( 'Technical Mono', 'reatrium-theme-kit' ); ?></option>
						</select>
					</label>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Theme Scope', 'reatrium-theme-kit' ); ?></th>
				<td>
					<label style="display:block;margin-bottom:6px;">
						<input type="checkbox" name="rtk_apply_wp_admin" value="1" <?php checked( ! empty( $settings['apply_wp_admin'] ) ); ?>>
						<?php esc_html_e( 'Apply theme palette to the WordPress Admin area (wp-admin)', 'reatrium-theme-kit' ); ?>
					</label>
					<label style="display:block;">
						<input type="checkbox" name="rtk_brand_login" value="1" <?php checked( ! empty( $settings['brand_login'] ) ); ?>>
						<?php esc_html_e( 'Brand the WordPress login screen (wp-login.php) with your company logo & theme', 'reatrium-theme-kit' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th><label for="rtk_custom_css"><?php esc_html_e( 'Custom Portal CSS', 'reatrium-theme-kit' ); ?></label></th>
				<td>
					<textarea id="rtk_custom_css" name="rtk_custom_css" rows="5" class="large-text code" placeholder=".reatrium-sidebar { width: 280px; }"><?php echo esc_textarea( $settings['custom_css'] ); ?></textarea>
				</td>
			</tr>
		</table>

		<?php submit_button( __( 'Save Theme Settings', 'reatrium-theme-kit' ) ); ?>
	</form>

	<hr style="margin:24px 0;max-width:860px;">

	<div class="card" style="max-width:860px;padding:16px 20px;">
		<h2 style="margin-top:0;"><?php esc_html_e( 'Export / Import Theme Preset (JSON)', 'reatrium-theme-kit' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Share your intranet theme across sites or distribute community presets as JSON.', 'reatrium-theme-kit' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'rtk_theme_nonce' ); ?>
			<textarea name="rtk_json_payload" rows="7" class="large-text code"><?php echo esc_textarea( $export_json ); ?></textarea>
			<p style="margin-top:10px;">
				<button type="submit" name="rtk_import_json" value="1" class="button button-secondary">
					<?php esc_html_e( 'Import JSON Preset', 'reatrium-theme-kit' ); ?>
				</button>
			</p>
		</form>
	</div>
</div>
