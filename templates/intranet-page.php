<?php
/**
 * Intranet Page Template Wrapper.
 *
 * Renders a Gutenberg WordPress Page inside the ReAtrium Portal shell,
 * inheriting the active Theme Kit palette, dark/light mode, and navigation.
 *
 * @package ReAtrium_Theme_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page_id      = get_queried_object_id();
$template_id  = (string) get_page_template_slug( $page_id );
$views        = ReAtrium_Portal::get_views();
$current_view = '__custom_page__';
$company_name = (string) get_option( 'reatrium_company_name', get_bloginfo( 'name' ) );
$current_user = wp_get_current_user();
$default_logo = REATRIUM_PLUGIN_URL . 'assets/img/reatrium-logo.svg';
$custom_logo  = esc_url( (string) get_option( 'reatrium_logo_url', '' ) );
$logo_url     = $custom_logo !== '' ? $custom_logo : $default_logo;

$max_width = match ( $template_id ) {
	'rtk-focused-reading.php' => '780px',
	'rtk-intranet-canvas.php' => '100%',
	default                   => '1160px',
};

nocache_headers();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html( get_the_title( $page_id ) . ' — ' . $company_name ); ?></title>
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( $default_logo ); ?>">
	<link rel="stylesheet" href="<?php echo esc_url( REATRIUM_PLUGIN_URL . 'assets/css/portal.css?ver=' . REATRIUM_VERSION ); ?>">
	<?php do_action( 'reatrium_portal_head', $current_view ); ?>
</head>
<body class="reatrium-body rtk-custom-page">
	<div class="reatrium-shell">
		<aside class="reatrium-sidebar">
			<div class="reatrium-brand">
				<span class="reatrium-brand-mark">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $company_name ); ?>">
				</span>
				<div>
					<strong><?php echo esc_html( $company_name ); ?></strong>
					<small><?php esc_html_e( 'ReAtrium Intranet', 'reatrium-theme-kit' ); ?></small>
				</div>
			</div>

			<nav class="reatrium-nav" aria-label="<?php esc_attr_e( 'Intranet Navigation', 'reatrium-theme-kit' ); ?>">
				<?php foreach ( $views as $slug => $item ) : ?>
					<a class="reatrium-nav-link" href="<?php echo esc_url( ReAtrium_Portal::portal_url( $slug ) ); ?>">
						<span class="reatrium-nav-icon"><?php echo esc_html( $item['icon'] ); ?></span>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>

			<?php do_action( 'reatrium_portal_sidebar_after_nav', $current_view ); ?>

			<div class="reatrium-sidebar-footer">
				<a class="reatrium-footer-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">← <?php esc_html_e( 'Public Website', 'reatrium-theme-kit' ); ?></a>
				<?php if ( current_user_can( 'edit_post', $page_id ) ) : ?>
					<a class="reatrium-footer-link" href="<?php echo esc_url( get_edit_post_link( $page_id ) ); ?>">✏️ <?php esc_html_e( 'Edit This Page', 'reatrium-theme-kit' ); ?></a>
				<?php endif; ?>
				<div class="reatrium-user-pill">
					<span><?php echo esc_html( $current_user->display_name ); ?></span>
					<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Log out', 'reatrium-theme-kit' ); ?></a>
				</div>
			</div>
		</aside>

		<main class="reatrium-main">
			<header class="reatrium-topbar">
				<h1><?php echo esc_html( get_the_title( $page_id ) ); ?></h1>
				<div class="reatrium-status-badges">
					<span class="reatrium-badge is-ok"><?php esc_html_e( 'Intranet Page', 'reatrium-theme-kit' ); ?></span>
				</div>
			</header>

			<section class="reatrium-content" style="max-width:<?php echo esc_attr( $max_width ); ?>;width:100%;">
				<?php do_action( 'reatrium_portal_before_content', $current_view ); ?>
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
				<?php do_action( 'reatrium_portal_after_content', $current_view ); ?>
			</section>
		</main>
	</div>
</body>
</html>
