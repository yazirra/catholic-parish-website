<?php
/**
 * Template Name: Contact
 *
 * @package St_Parish
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Contact', 'st-parish' ),
		'subtitle' => __( 'We would love to hear from you. Details below are placeholders.', 'st-parish' ),
	)
);
?>

<section class="section">
	<div class="wrap contact-grid">
		<div>
			<h2 class="section-title"><?php esc_html_e( 'Parish office', 'st-parish' ); ?></h2>
			<div class="section-rule"></div>
			<address style="margin-top:1.5rem;color:var(--ink-soft);line-height:1.7">
				<strong style="color:var(--forest)"><?php echo esc_html( st_parish_get( 'parish_name' ) ); ?></strong><br />
				<?php echo esc_html( st_parish_get( 'address_line1' ) ); ?><br />
				<?php echo esc_html( st_parish_get( 'address_line2' ) ); ?><br />
				<?php echo esc_html( st_parish_get( 'country' ) ); ?>
			</address>
			<dl class="dl-meta">
				<div>
					<dt><?php esc_html_e( 'Phone', 'st-parish' ); ?></dt>
					<dd><a href="<?php echo esc_url( 'tel:' . st_parish_get( 'phone' ) ); ?>"><?php echo esc_html( st_parish_get( 'phone' ) ); ?></a></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Email', 'st-parish' ); ?></dt>
					<dd><a href="<?php echo esc_url( 'mailto:' . st_parish_get( 'email' ) ); ?>"><?php echo esc_html( st_parish_get( 'email' ) ); ?></a></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Office hours', 'st-parish' ); ?></dt>
					<dd><?php echo esc_html( st_parish_get( 'office_hours' ) ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Pastor', 'st-parish' ); ?></dt>
					<dd><?php echo esc_html( st_parish_get( 'pastor' ) ); ?></dd>
				</div>
			</dl>
		</div>

		<div class="contact-form">
			<h2 class="section-title" style="font-size:1.5rem"><?php esc_html_e( 'Send a message', 'st-parish' ); ?></h2>
			<p style="margin-top:0.5rem;font-size:0.9rem;color:var(--ink-soft)">
				<?php esc_html_e( 'Form is a visual stub — wire to your preferred form plugin or email endpoint later.', 'st-parish' ); ?>
			</p>
			<form action="#" method="post" style="margin-top:1.5rem" onsubmit="return false;">
				<label>
					<span><?php esc_html_e( 'Name', 'st-parish' ); ?></span>
					<input type="text" name="name" placeholder="<?php esc_attr_e( 'Your name', 'st-parish' ); ?>" />
				</label>
				<label>
					<span><?php esc_html_e( 'Email', 'st-parish' ); ?></span>
					<input type="email" name="email" placeholder="you@example.com" />
				</label>
				<label>
					<span><?php esc_html_e( 'Message', 'st-parish' ); ?></span>
					<textarea name="message" rows="5" placeholder="<?php esc_attr_e( 'How can we help?', 'st-parish' ); ?>"></textarea>
				</label>
				<button type="submit" class="btn-primary"><?php esc_html_e( 'Send message', 'st-parish' ); ?></button>
			</form>
		</div>
	</div>
</section>

<?php
get_footer();
