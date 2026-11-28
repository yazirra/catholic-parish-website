<?php
/**
 * 404 template.
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Page not found', 'st-parish' ),
		'subtitle' => __( 'The page you requested could not be found.', 'st-parish' ),
	)
);
?>

<section class="section">
	<div class="wrap content-narrow">
		<p style="color:var(--ink-soft)">
			<a class="btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'st-parish' ); ?></a>
		</p>
	</div>
</section>

<?php
get_footer();
