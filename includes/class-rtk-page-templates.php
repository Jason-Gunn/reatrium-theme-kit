<?php
/**
 * Custom Intranet Page Templates for WordPress Pages.
 *
 * Lets companies build custom Gutenberg pages (e.g. Department Hubs,
 * Executive Dashboards, Onboarding Portals) that render inside the
 * ReAtrium portal chrome and enforce intranet authentication.
 *
 * @package ReAtrium_Theme_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RTK_Page_Templates {

	private const TEMPLATES = [
		'rtk-intranet-canvas.php'  => 'ReAtrium Intranet: Full-Width Canvas',
		'rtk-department-hub.php'   => 'ReAtrium Intranet: Department Hub',
		'rtk-focused-reading.php'  => 'ReAtrium Intranet: Focused Reading',
	];

	public function register( ReAtrium_Loader $loader ): void {
		$loader->add_filter( 'theme_page_templates', $this, 'register_templates' );
		$loader->add_filter( 'template_include', $this, 'load_template', 99 );
	}

	public function register_templates( array $templates ): array {
		return array_merge( $templates, self::TEMPLATES );
	}

	public function load_template( string $template ): string {
		if ( ! is_singular( 'page' ) ) {
			return $template;
		}

		$slug = (string) get_page_template_slug( get_queried_object_id() );
		if ( ! isset( self::TEMPLATES[ $slug ] ) ) {
			return $template;
		}

		// Enforce ReAtrium intranet authentication before rendering custom intranet pages.
		if ( ! ReAtrium_Isolation::is_intranet_user() ) {
			wp_safe_redirect( wp_login_url( get_permalink( get_queried_object_id() ) ) );
			exit;
		}

		return RTK_PLUGIN_DIR . 'templates/intranet-page.php';
	}
}
