<?php
/**
 * Default page template.
 *
 * @package St_Parish
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'title' => get_the_title(),
		)
	);
	?>
	<section class="section">
		<div class="wrap content-narrow entry-content">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
