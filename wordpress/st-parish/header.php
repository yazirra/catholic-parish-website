<?php
/**
 * Theme header.
 *
 * @package St_Parish
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'page-atmosphere' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'st-parish' ); ?></a>

<header class="site-header" data-site-header>
	<div class="wrap site-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<?php
			$logo_id = (int) get_theme_mod( 'custom_logo' );
			$logo    = $logo_id ? wp_get_attachment_image(
				$logo_id,
				'full',
				false,
				array(
					'class' => 'logo-mark',
					'alt'   => st_parish_get( 'short_name' ),
				)
			) : '';
			?>
			<a class="site-branding" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image. ?>
				<span class="site-branding__text">
					<span class="site-branding__name"><?php echo esc_html( st_parish_get( 'short_name' ) ); ?></span>
					<span class="site-branding__meta">
						<?php
						printf(
							/* translators: %s: city */
							esc_html__( 'Catholic Church · %s', 'st-parish' ),
							esc_html( st_parish_get( 'city' ) )
						);
						?>
					</span>
				</span>
			</a>
		<?php else : ?>
			<?php echo st_parish_logo_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		<?php endif; ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'st-parish' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'st_parish_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<button
			type="button"
			class="nav-toggle"
			data-nav-toggle
			aria-expanded="false"
			aria-controls="mobile-menu"
			aria-label="<?php esc_attr_e( 'Open menu', 'st-parish' ); ?>"
		>
			<span class="nav-toggle__bars" aria-hidden="true">
				<span></span><span></span><span></span>
			</span>
		</button>
	</div>

	<div id="mobile-menu" class="mobile-nav" data-mobile-nav>
		<div class="wrap">
			<nav aria-label="<?php esc_attr_e( 'Mobile', 'st-parish' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'st_parish_fallback_menu',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		</div>
	</div>
</header>

<main id="main">
