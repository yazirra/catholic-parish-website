<?php
/**
 * Template Name: Events
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Events & News', 'st-parish' ),
		'subtitle' => __( 'Stay connected with the life of the parish.', 'st-parish' ),
	)
);

$events = array(
	array(
		'date'     => __( 'Date TBA', 'st-parish' ),
		'category' => __( 'Liturgy', 'st-parish' ),
		'title'    => __( 'Parish Feast Day', 'st-parish' ),
		'body'     => __( 'Solemn Mass in honour of our patron, followed by fellowship and cultural celebration.', 'st-parish' ),
	),
	array(
		'date'     => __( 'Date TBA', 'st-parish' ),
		'category' => __( 'Formation', 'st-parish' ),
		'title'    => __( 'Lenten Retreat', 'st-parish' ),
		'body'     => __( 'A day of prayer, confession, and reflection to deepen conversion of heart.', 'st-parish' ),
	),
	array(
		'date'     => __( 'Date TBA', 'st-parish' ),
		'category' => __( 'Community', 'st-parish' ),
		'title'    => __( 'Harvest & Thanksgiving', 'st-parish' ),
		'body'     => __( 'Annual harvest thanksgiving Mass and fundraising for parish mission priorities.', 'st-parish' ),
	),
);
?>

<section class="section">
	<div class="wrap content-narrow">
		<p style="margin-bottom:2.5rem;max-width:36rem;color:var(--ink-soft);line-height:1.7">
			<?php esc_html_e( 'Looking for the weekly parish bulletin?', 'st-parish' ); ?>
			<a class="link-accent" href="<?php echo esc_url( get_post_type_archive_link( 'st_bulletin' ) ?: home_url( '/bulletins/' ) ); ?>">
				<?php esc_html_e( 'Download PDFs on the Bulletins page', 'st-parish' ); ?>
			</a>.
		</p>
		<ul class="stack-list">
			<?php foreach ( $events as $event ) : ?>
				<li>
					<div class="bulletin-meta">
						<?php echo esc_html( $event['date'] ); ?> · <?php echo esc_html( $event['category'] ); ?>
					</div>
					<h2 style="margin-top:0.5rem"><?php echo esc_html( $event['title'] ); ?></h2>
					<p><?php echo esc_html( $event['body'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
get_footer();
