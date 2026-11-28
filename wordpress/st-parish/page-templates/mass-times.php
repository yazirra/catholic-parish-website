<?php
/**
 * Template Name: Mass Times
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Mass Times', 'st-parish' ),
		'subtitle' => __( 'Come and worship. Schedule below is placeholder content — edit in Appearance → Customize → Parish Settings → Mass Times.', 'st-parish' ),
	)
);

$schedule = st_parish_mass_schedule();
?>

<section class="section">
	<div class="wrap content-narrow">
		<?php foreach ( $schedule as $block ) : ?>
			<div class="schedule-day">
				<h2><?php echo esc_html( $block['day'] ); ?></h2>
				<div class="section-rule"></div>
				<ul class="schedule-list">
					<?php foreach ( $block['services'] as $service ) : ?>
						<li>
							<span class="time"><?php echo esc_html( $service['time'] ); ?></span>
							<span class="name"><?php echo esc_html( $service['name'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>

		<aside class="aside-box">
			<h2><?php esc_html_e( 'Confession & office', 'st-parish' ); ?></h2>
			<p>
				<strong><?php esc_html_e( 'Confession:', 'st-parish' ); ?></strong>
				<?php echo esc_html( st_parish_get( 'confession' ) ); ?>
			</p>
			<p>
				<strong><?php esc_html_e( 'Parish office:', 'st-parish' ); ?></strong>
				<?php echo esc_html( st_parish_get( 'office_hours' ) ); ?>
			</p>
		</aside>
	</div>
</section>

<?php
get_footer();
