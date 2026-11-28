<?php
/**
 * Theme footer.
 *
 * @package St_Parish
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div>
			<p class="site-footer__name"><?php echo esc_html( st_parish_get( 'parish_name' ) ); ?></p>
			<p class="site-footer__motto"><?php echo esc_html( st_parish_get( 'motto' ) ); ?></p>
			<p class="site-footer__blurb">
				<?php
				printf(
					/* translators: 1: city, 2: state, 3: diocese */
					esc_html__( 'Serving the faithful in %1$s, %2$s · Diocese of %3$s', 'st-parish' ),
					esc_html( st_parish_get( 'city' ) ),
					esc_html( st_parish_get( 'state' ) ),
					esc_html( st_parish_get( 'diocese' ) )
				);
				?>
			</p>
		</div>

		<div>
			<h2><?php esc_html_e( 'Visit', 'st-parish' ); ?></h2>
			<address>
				<?php echo esc_html( st_parish_get( 'address_line1' ) ); ?><br />
				<?php echo esc_html( st_parish_get( 'address_line2' ) ); ?><br />
				<?php echo esc_html( st_parish_get( 'country' ) ); ?>
			</address>
			<p class="footer-contact">
				<a href="<?php echo esc_url( 'tel:' . st_parish_get( 'phone' ) ); ?>"><?php echo esc_html( st_parish_get( 'phone' ) ); ?></a><br />
				<a href="<?php echo esc_url( 'mailto:' . st_parish_get( 'email' ) ); ?>"><?php echo esc_html( st_parish_get( 'email' ) ); ?></a>
			</p>
		</div>

		<div>
			<h2><?php esc_html_e( 'Explore', 'st-parish' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-nav',
					'fallback_cb'    => 'st_parish_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
		</div>
	</div>

	<div class="site-footer__bar">
		<div class="wrap">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<?php echo esc_html( st_parish_get( 'parish_name' ) ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'st-parish' ); ?>
			</p>
			<p><?php esc_html_e( 'Placeholder content — update branding in Appearance → Customize → Parish Settings.', 'st-parish' ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
