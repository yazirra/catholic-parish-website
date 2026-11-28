<?php
/**
 * Template Name: Ministries
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Ministries', 'st-parish' ),
		'subtitle' => __( 'Use your gifts to build up the Body of Christ in our parish.', 'st-parish' ),
	)
);

$ministries = array(
	array(
		'title' => __( 'Liturgical Ministers', 'st-parish' ),
		'body'  => __( 'Readers, altar servers, ushers, choir, and extraordinary ministers of Holy Communion.', 'st-parish' ),
	),
	array(
		'title' => __( 'Catechesis & Faith Formation', 'st-parish' ),
		'body'  => __( 'Children’s catechism, RCIA, and adult Bible study for lifelong discipleship.', 'st-parish' ),
	),
	array(
		'title' => __( 'Youth & Young Adults', 'st-parish' ),
		'body'  => __( 'Formation, fellowship, and service for teenagers and young professionals.', 'st-parish' ),
	),
	array(
		'title' => __( 'Women’s & Men’s Apostolate', 'st-parish' ),
		'body'  => __( 'Prayer groups and outreach societies serving parish and neighbourhood.', 'st-parish' ),
	),
	array(
		'title' => __( 'Charity & Justice', 'st-parish' ),
		'body'  => __( 'Care for the sick, support for families in need, and local outreach projects.', 'st-parish' ),
	),
	array(
		'title' => __( 'Parish Council & Committees', 'st-parish' ),
		'body'  => __( 'Stewardship, building & grounds, communications, and pastoral planning.', 'st-parish' ),
	),
);
?>

<section class="section">
	<div class="wrap">
		<div class="ministry-grid">
			<?php foreach ( $ministries as $m ) : ?>
				<article class="ministry-card">
					<h2><?php echo esc_html( $m['title'] ); ?></h2>
					<p><?php echo esc_html( $m['body'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<p style="margin-top:3rem;max-width:36rem;color:var(--ink-soft)">
			<?php esc_html_e( 'Interested in serving?', 'st-parish' ); ?>
			<a class="link-accent" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact the parish office', 'st-parish' ); ?></a>
			<?php esc_html_e( 'and we will connect you with a ministry coordinator.', 'st-parish' ); ?>
		</p>
	</div>
</section>

<?php
get_footer();
