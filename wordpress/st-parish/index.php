<?php
/**
 * Main fallback template.
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title' => is_home() ? __( 'News', 'st-parish' ) : __( 'Archive', 'st-parish' ),
	)
);
?>

<section class="section">
	<div class="wrap content-narrow">
		<?php if ( have_posts() ) : ?>
			<ul class="stack-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<time class="bulletin-meta" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
						<h2 style="margin-top:0.5rem">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p style="color:var(--ink-soft)"><?php esc_html_e( 'Nothing found.', 'st-parish' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
