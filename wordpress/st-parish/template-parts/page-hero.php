<?php
/**
 * Inner page hero.
 *
 * @package St_Parish
 *
 * @var string $args['title']    Hero title.
 * @var string $args['subtitle'] Optional subtitle.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title    = $args['title'] ?? get_the_title();
$subtitle = $args['subtitle'] ?? '';
?>
<section class="page-hero">
	<div class="page-hero__bg" aria-hidden="true"></div>
	<div class="wrap page-hero__inner">
		<h1 class="page-hero__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $subtitle ) : ?>
			<p class="page-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
		<div class="section-rule"></div>
	</div>
</section>
