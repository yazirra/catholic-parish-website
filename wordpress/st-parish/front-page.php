<?php
/**
 * Front page — full-bleed hero + parish sections.
 *
 * @package St_Parish
 */

get_header();

$schedule = st_parish_mass_schedule();
$upcoming = array(
	array(
		'date'   => __( 'Sun · TBA', 'st-parish' ),
		'title'  => __( 'Parish Feast Day Mass', 'st-parish' ),
		'detail' => __( 'Solemn Mass followed by fellowship in the parish hall.', 'st-parish' ),
	),
	array(
		'date'   => __( 'Sat · TBA', 'st-parish' ),
		'title'  => __( 'Youth & Young Adults Gathering', 'st-parish' ),
		'detail' => __( 'Prayer, formation, and community for ages 15–35.', 'st-parish' ),
	),
	array(
		'date'   => __( 'Wed · TBA', 'st-parish' ),
		'title'  => __( 'Bible Study & Adoration', 'st-parish' ),
		'detail' => __( 'Evening reflection on the Sunday readings.', 'st-parish' ),
	),
);

$highlights = array(
	array(
		'title' => __( 'Worship', 'st-parish' ),
		'body'  => __( 'Join us for daily and Sunday Mass in a community of prayer and thanksgiving.', 'st-parish' ),
		'url'   => home_url( '/mass-times/' ),
	),
	array(
		'title' => __( 'Sacraments', 'st-parish' ),
		'body'  => __( 'Baptism, Eucharist, Confirmation, Marriage, and more — walk with Christ.', 'st-parish' ),
		'url'   => home_url( '/sacraments/' ),
	),
	array(
		'title' => __( 'Serve', 'st-parish' ),
		'body'  => __( 'Find your place in parish ministries that serve God and neighbour.', 'st-parish' ),
		'url'   => home_url( '/ministries/' ),
	),
);
?>

<section class="hero-home">
	<div class="hero-home__media" aria-hidden="true">
		<img
			class="hero-media"
			src="<?php echo esc_url( st_parish_asset( 'images/hero-church.jpg' ) ); ?>"
			alt=""
			width="1920"
			height="1080"
			fetchpriority="high"
		/>
		<div class="hero-home__wash"></div>
	</div>
	<div class="wrap hero-home__content">
		<div>
			<p class="hero-home__eyebrow">
				<?php
				printf(
					/* translators: 1: diocese, 2: city */
					esc_html__( 'Diocese of %1$s · %2$s, Nigeria', 'st-parish' ),
					esc_html( st_parish_get( 'diocese' ) ),
					esc_html( st_parish_get( 'city' ) )
				);
				?>
			</p>
			<h1 class="hero-home__title"><?php echo esc_html( st_parish_get( 'parish_name' ) ); ?></h1>
			<p class="hero-home__lead">
				<?php echo esc_html( st_parish_get( 'tagline' ) ); ?>.
				<?php esc_html_e( 'Join us for Mass, sacraments, and community life rooted in faith, hope, and charity.', 'st-parish' ); ?>
			</p>
			<div class="hero-home__actions">
				<a class="btn-primary" href="<?php echo esc_url( home_url( '/mass-times/' ) ); ?>"><?php esc_html_e( 'Mass Times', 'st-parish' ); ?></a>
				<a class="btn-ghost" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Our Parish', 'st-parish' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="reveal">
			<p class="eyebrow"><?php esc_html_e( 'Welcome', 'st-parish' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'A home for faith in Nigeria', 'st-parish' ); ?></h2>
			<div class="section-rule"></div>
			<p class="section-desc">
				<?php
				printf(
					/* translators: 1: city, 2: short parish name */
					esc_html__( 'Whether you are new to %1$s or lifelong parishioners, you are welcome at %2$s. Come pray with us, celebrate the sacraments, and grow in holiness together.', 'st-parish' ),
					esc_html( st_parish_get( 'city' ) ),
					esc_html( st_parish_get( 'short_name' ) )
				);
				?>
			</p>
		</div>
		<div class="highlight-grid">
			<?php foreach ( $highlights as $i => $item ) : ?>
				<article class="highlight-item reveal <?php echo $i > 0 ? 'reveal-delay' : ''; ?>">
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['body'] ); ?></p>
					<a class="link-accent" href="<?php echo esc_url( $item['url'] ); ?>"><?php esc_html_e( 'Learn more', 'st-parish' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band-forest section">
	<div class="wrap">
		<div class="band-media reveal">
			<img
				src="<?php echo esc_url( st_parish_asset( 'images/about-parish.jpg' ) ); ?>"
				alt="<?php esc_attr_e( 'Candlelight illuminating a sacred space', 'st-parish' ); ?>"
				width="800"
				height="1000"
				loading="lazy"
			/>
		</div>
		<div class="reveal reveal-delay">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Our Parish', 'st-parish' ); ?></p>
			<h2 class="section-title section-title--light"><?php esc_html_e( 'Rooted in tradition, alive in community', 'st-parish' ); ?></h2>
			<div class="section-rule"></div>
			<p class="section-desc section-desc--light">
				<?php
				printf(
					/* translators: 1: year, 2: parish name, 3: city, 4: pastor, 5: motto */
					esc_html__( 'Established %1$s, %2$s serves families across %3$s under the pastoral care of %4$s. Our motto — “%5$s” — guides how we worship, teach, and serve.', 'st-parish' ),
					esc_html( st_parish_get( 'established' ) ),
					esc_html( st_parish_get( 'parish_name' ) ),
					esc_html( st_parish_get( 'city' ) ),
					esc_html( st_parish_get( 'pastor' ) ),
					esc_html( st_parish_get( 'motto' ) )
				);
				?>
			</p>
			<div class="hero-home__actions" style="margin-top:2rem">
				<a class="btn-primary" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'st-parish' ); ?></a>
				<a class="btn-ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Visit & Contact', 'st-parish' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split-week">
		<div class="reveal">
			<p class="eyebrow"><?php esc_html_e( 'This Week', 'st-parish' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Mass & confession', 'st-parish' ); ?></h2>
			<div class="section-rule"></div>
			<p class="section-desc"><?php esc_html_e( 'Join the liturgy. Times below are placeholders — update them in Appearance → Customize → Parish Settings → Mass Times.', 'st-parish' ); ?></p>
			<?php foreach ( array_slice( $schedule, 0, 2 ) as $block ) : ?>
				<div class="mass-block">
					<h3><?php echo esc_html( $block['day'] ); ?></h3>
					<ul>
						<?php foreach ( $block['services'] as $service ) : ?>
							<li>
								<span class="time"><?php echo esc_html( $service['time'] ); ?></span>
								<span><?php echo esc_html( $service['name'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
			<p style="margin-top:1.5rem;color:var(--ink-soft);font-size:0.9rem">
				<?php
				printf(
					/* translators: %s: confession times */
					esc_html__( 'Confession: %s', 'st-parish' ),
					esc_html( st_parish_get( 'confession' ) )
				);
				?>
			</p>
			<a class="link-accent" style="margin-top:1.5rem" href="<?php echo esc_url( home_url( '/mass-times/' ) ); ?>"><?php esc_html_e( 'Full schedule', 'st-parish' ); ?></a>
		</div>

		<div class="reveal reveal-delay">
			<p class="eyebrow"><?php esc_html_e( 'Parish Life', 'st-parish' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Upcoming events', 'st-parish' ); ?></h2>
			<div class="section-rule"></div>
			<ul class="event-list">
				<?php foreach ( $upcoming as $event ) : ?>
					<li>
						<p class="event-list__date"><?php echo esc_html( $event['date'] ); ?></p>
						<h3><?php echo esc_html( $event['title'] ); ?></h3>
						<p><?php echo esc_html( $event['detail'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
			<div style="margin-top:1.5rem;display:flex;flex-wrap:wrap;gap:0.5rem 1.5rem">
				<a class="link-accent" href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php esc_html_e( 'All events & news', 'st-parish' ); ?></a>
				<a class="link-accent" href="<?php echo esc_url( get_post_type_archive_link( 'st_bulletin' ) ?: home_url( '/bulletins/' ) ); ?>"><?php esc_html_e( 'Parish bulletins (PDF)', 'st-parish' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="cta-band">
	<div class="wrap">
		<div class="reveal">
			<h2><?php esc_html_e( 'Support the mission of our parish', 'st-parish' ); ?></h2>
			<p><?php esc_html_e( 'Your gifts sustain worship, catechesis, charity, and care for our church home. Giving details are placeholders for now.', 'st-parish' ); ?></p>
		</div>
		<div class="reveal reveal-delay">
			<a class="btn-primary" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>"><?php esc_html_e( 'Give / Donate', 'st-parish' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
