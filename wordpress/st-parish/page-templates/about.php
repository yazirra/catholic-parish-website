<?php
/**
 * Template Name: About
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'About Our Parish', 'st-parish' ),
		'subtitle' => __( 'Faith, community, and service under the patronage of St. [Parish Name].', 'st-parish' ),
	)
);
?>

<section class="section">
	<div class="wrap two-col">
		<div class="two-col__media">
			<img
				src="<?php echo esc_url( st_parish_asset( 'images/about-parish.jpg' ) ); ?>"
				alt="<?php esc_attr_e( 'Quiet sacred light in the church', 'st-parish' ); ?>"
				width="800"
				height="1000"
				loading="lazy"
			/>
		</div>
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Our Story', 'st-parish' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Welcoming every soul who seeks Christ', 'st-parish' ); ?></h2>
			<div class="section-rule"></div>
			<div class="entry-content" style="margin-top:1.25rem">
				<p>
					<?php
					printf(
						/* translators: 1: parish name, 2: diocese, 3: city, 4: state */
						esc_html__( '%1$s is a Roman Catholic parish of the Diocese of %2$s, serving the people of %3$s, %4$s, Nigeria. Placeholder history will be replaced with your founding story, milestones, and the saints who inspire this community.', 'st-parish' ),
						esc_html( st_parish_get( 'parish_name' ) ),
						esc_html( st_parish_get( 'diocese' ) ),
						esc_html( st_parish_get( 'city' ) ),
						esc_html( st_parish_get( 'state' ) )
					);
					?>
				</p>
				<p>
					<?php
					printf(
						/* translators: 1: pastor, 2: motto */
						esc_html__( 'Under the pastoral leadership of %1$s, we celebrate the Eucharist, form disciples, and reach out in charity — living our motto: %2$s.', 'st-parish' ),
						esc_html( st_parish_get( 'pastor' ) ),
						esc_html( st_parish_get( 'motto' ) )
					);
					?>
				</p>
			</div>
		</div>
	</div>
</section>

<section class="fact-band section">
	<div class="wrap fact-grid">
		<div class="fact-item">
			<p class="eyebrow"><?php esc_html_e( 'Pastor', 'st-parish' ); ?></p>
			<p class="fact-item__value"><?php echo esc_html( st_parish_get( 'pastor' ) ); ?></p>
		</div>
		<div class="fact-item">
			<p class="eyebrow"><?php esc_html_e( 'Diocese', 'st-parish' ); ?></p>
			<p class="fact-item__value">
				<?php
				printf(
					/* translators: %s: diocese name */
					esc_html__( 'Diocese of %s', 'st-parish' ),
					esc_html( st_parish_get( 'diocese' ) )
				);
				?>
			</p>
		</div>
		<div class="fact-item">
			<p class="eyebrow"><?php esc_html_e( 'Established', 'st-parish' ); ?></p>
			<p class="fact-item__value"><?php echo esc_html( st_parish_get( 'established' ) ); ?></p>
		</div>
	</div>
</section>

<?php
get_footer();
