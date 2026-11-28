<?php
/**
 * Template Name: Donate
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Give / Donate', 'st-parish' ),
		'subtitle' => __( 'Stewardship is an act of worship. Payment links are stubs until you connect a provider.', 'st-parish' ),
	)
);

$funds = array(
	array(
		'title' => __( 'Sunday Offertory', 'st-parish' ),
		'body'  => __( 'Sustains daily parish operations, liturgy, and pastoral care.', 'st-parish' ),
	),
	array(
		'title' => __( 'Building & Maintenance', 'st-parish' ),
		'body'  => __( 'Care for the church, rectory, and grounds entrusted to us.', 'st-parish' ),
	),
	array(
		'title' => __( 'Charity & Outreach', 'st-parish' ),
		'body'  => __( 'Supports the poor, sick, and vulnerable in our community.', 'st-parish' ),
	),
);
?>

<section class="section">
	<div class="wrap content-narrow">
		<p style="font-size:1.125rem;line-height:1.7;color:var(--ink-soft);max-width:36rem">
			<?php
			printf(
				/* translators: 1: parish name, 2: city */
				esc_html__( 'Thank you for considering a gift to %1$s. Your generosity enables worship, catechesis, and charity across %2$s.', 'st-parish' ),
				esc_html( st_parish_get( 'parish_name' ) ),
				esc_html( st_parish_get( 'city' ) )
			);
			?>
		</p>

		<?php foreach ( $funds as $fund ) : ?>
			<article class="stack-article">
				<h2><?php echo esc_html( $fund['title'] ); ?></h2>
				<p><?php echo esc_html( $fund['body'] ); ?></p>
			</article>
		<?php endforeach; ?>

		<aside class="aside-gold">
			<h2 class="section-title" style="font-size:1.25rem"><?php esc_html_e( 'How to give (placeholder)', 'st-parish' ); ?></h2>
			<ul>
				<li><?php esc_html_e( 'Bank transfer — account details TBA', 'st-parish' ); ?></li>
				<li><?php esc_html_e( 'USSD / mobile money — details TBA', 'st-parish' ); ?></li>
				<li><?php esc_html_e( 'In-person at Mass or the parish office', 'st-parish' ); ?></li>
				<li><?php esc_html_e( 'Online payment link — connect Paystack / Flutterwave later', 'st-parish' ); ?></li>
			</ul>
			<button type="button" class="btn-primary" style="margin-top:1.5rem" disabled>
				<?php esc_html_e( 'Online giving coming soon', 'st-parish' ); ?>
			</button>
		</aside>
	</div>
</section>

<?php
get_footer();
