<?php
/**
 * Single bulletin.
 *
 * @package St_Parish
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pdf = st_parish_bulletin_pdf_url( get_the_ID() );

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'title'    => get_the_title(),
			'subtitle' => get_the_date(),
		)
	);
	?>

	<section class="section">
		<div class="wrap content-narrow entry-content">
			<?php the_content(); ?>
			<?php if ( $pdf ) : ?>
				<p style="margin-top:2rem">
					<a class="btn-primary" href="<?php echo esc_url( $pdf ); ?>" download>
						<?php esc_html_e( 'Download PDF', 'st-parish' ); ?>
					</a>
				</p>
			<?php endif; ?>
			<p style="margin-top:2rem">
				<a class="link-accent" href="<?php echo esc_url( get_post_type_archive_link( 'st_bulletin' ) ); ?>">
					<?php esc_html_e( '← All bulletins', 'st-parish' ); ?>
				</a>
			</p>
		</div>
	</section>
	<?php
endwhile;

get_footer();
