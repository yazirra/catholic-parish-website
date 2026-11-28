<?php
/**
 * Template Name: Sacraments
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Sacraments', 'st-parish' ),
		'subtitle' => __( 'Channels of grace for every season of Christian life.', 'st-parish' ),
	)
);

$sacraments = array(
	array(
		'title' => __( 'Baptism', 'st-parish' ),
		'body'  => __( 'Welcome new life in Christ. Contact the parish office to schedule infant baptism or inquire about the RCIA process for adults.', 'st-parish' ),
	),
	array(
		'title' => __( 'Eucharist', 'st-parish' ),
		'body'  => __( 'The source and summit of our faith. First Holy Communion preparation is offered for children; adults are welcome through RCIA.', 'st-parish' ),
	),
	array(
		'title' => __( 'Confirmation', 'st-parish' ),
		'body'  => __( 'Strengthen the gifts of the Holy Spirit. Youth and adult Confirmation programs run on the diocesan calendar.', 'st-parish' ),
	),
	array(
		'title' => __( 'Reconciliation', 'st-parish' ),
		'body'  => sprintf(
			/* translators: %s: confession times */
			__( 'Celebrate God’s mercy. %s', 'st-parish' ),
			st_parish_get( 'confession' )
		),
	),
	array(
		'title' => __( 'Anointing of the Sick', 'st-parish' ),
		'body'  => __( 'Request anointing for those who are ill, preparing for surgery, or homebound. Call the parish office.', 'st-parish' ),
	),
	array(
		'title' => __( 'Holy Matrimony', 'st-parish' ),
		'body'  => __( 'Begin marriage preparation at least six months before your preferred wedding date. Couples meet with the pastor for formation.', 'st-parish' ),
	),
	array(
		'title' => __( 'Holy Orders', 'st-parish' ),
		'body'  => __( 'Pray for vocations. Those discerning priesthood or religious life are encouraged to speak with the pastor.', 'st-parish' ),
	),
);
?>

<section class="section">
	<div class="wrap content-narrow">
		<?php foreach ( $sacraments as $item ) : ?>
			<article class="stack-article">
				<h2><?php echo esc_html( $item['title'] ); ?></h2>
				<p><?php echo esc_html( $item['body'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<?php
get_footer();
