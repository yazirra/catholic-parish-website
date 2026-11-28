<?php
/**
 * Template Name: Gallery
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Gallery', 'st-parish' ),
		'subtitle' => __( 'Glimpses of worship, community, and sacred space. Replace with your parish photos.', 'st-parish' ),
	)
);

$photos = array(
	array( 'file' => 'gallery-1.jpg', 'alt' => __( 'Church architecture bathed in soft light', 'st-parish' ) ),
	array( 'file' => 'gallery-2.jpg', 'alt' => __( 'Dawn light over a peaceful landscape', 'st-parish' ) ),
	array( 'file' => 'gallery-3.jpg', 'alt' => __( 'Mountain horizon suggesting pilgrimage and hope', 'st-parish' ) ),
	array( 'file' => 'gallery-4.jpg', 'alt' => __( 'Quiet portrait atmosphere for parish story placeholders', 'st-parish' ) ),
	array( 'file' => 'hero-church.jpg', 'alt' => __( 'Sacred interior of a Catholic church', 'st-parish' ) ),
	array( 'file' => 'about-parish.jpg', 'alt' => __( 'Candlelight in a sacred space', 'st-parish' ) ),
);
?>

<section class="section">
	<div class="wrap">
		<div class="gallery-grid">
			<?php foreach ( $photos as $photo ) : ?>
				<figure>
					<img
						src="<?php echo esc_url( st_parish_asset( 'images/' . $photo['file'] ) ); ?>"
						alt="<?php echo esc_attr( $photo['alt'] ); ?>"
						width="800"
						height="600"
						loading="lazy"
					/>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
