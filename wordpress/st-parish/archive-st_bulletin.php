<?php
/**
 * Bulletins archive — PDF download list.
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Parish Bulletins', 'st-parish' ),
		'subtitle' => __( 'Download the weekly bulletin as a PDF — readings, announcements, and parish life at a glance.', 'st-parish' ),
	)
);
?>

<section class="section">
	<div class="wrap content-narrow">
		<p class="reveal" style="max-width:36rem;color:var(--ink-soft);line-height:1.7">
			<?php esc_html_e( 'Bulletins are listed newest first. Open or save a PDF from the download link. Parish staff can add issues under Bulletins → Add Bulletin after uploading the PDF to the Media Library.', 'st-parish' ); ?>
		</p>

		<?php if ( have_posts() ) : ?>
			<ul class="stack-list" style="margin-top:3rem">
				<?php
				while ( have_posts() ) :
					the_post();
					$pdf = st_parish_bulletin_pdf_url( get_the_ID() );
					?>
					<li class="reveal">
						<time class="bulletin-meta" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
						<h2 style="margin-top:0.5rem"><?php the_title(); ?></h2>
						<?php if ( has_excerpt() || get_the_content() ) : ?>
							<div style="margin-top:0.75rem;max-width:36rem;color:var(--ink-soft);line-height:1.7">
								<?php echo wp_kses_post( has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 36 ) ); ?>
							</div>
						<?php endif; ?>
						<?php if ( $pdf ) : ?>
							<a
								class="link-accent"
								style="margin-top:1.25rem"
								href="<?php echo esc_url( $pdf ); ?>"
								download
								aria-label="<?php
								echo esc_attr(
									sprintf(
										/* translators: 1: bulletin title, 2: date */
										__( 'Download PDF: %1$s, %2$s', 'st-parish' ),
										get_the_title(),
										get_the_date()
									)
								);
								?>"
							>
								<?php esc_html_e( 'Download PDF', 'st-parish' ); ?>
								<span aria-hidden="true"> ↓</span>
							</a>
						<?php else : ?>
							<p style="margin-top:1rem;font-size:0.9rem;color:var(--ink-soft)">
								<?php esc_html_e( 'PDF not attached yet.', 'st-parish' ); ?>
							</p>
						<?php endif; ?>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p style="margin-top:3rem;color:var(--ink-soft)">
				<?php esc_html_e( 'No bulletins published yet. Check back soon.', 'st-parish' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
