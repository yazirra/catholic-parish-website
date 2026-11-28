<?php
/**
 * St. Parish theme bootstrap.
 *
 * @package St_Parish
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ST_PARISH_VERSION', '1.0.0' );
define( 'ST_PARISH_DIR', get_template_directory() );
define( 'ST_PARISH_URI', get_template_directory_uri() );

require_once ST_PARISH_DIR . '/inc/helpers.php';
require_once ST_PARISH_DIR . '/inc/customizer.php';
require_once ST_PARISH_DIR . '/inc/bulletins.php';
require_once ST_PARISH_DIR . '/inc/setup-content.php';

/**
 * Theme supports, menus, and image sizes.
 */
function st_parish_setup(): void {
	load_theme_textdomain( 'st-parish', ST_PARISH_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 104,
			'width'       => 104,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'st-parish' ),
			'footer'  => __( 'Footer Navigation', 'st-parish' ),
		)
	);

	add_image_size( 'st-parish-hero', 1920, 1080, true );
	add_image_size( 'st-parish-portrait', 800, 1000, true );
	add_image_size( 'st-parish-gallery', 800, 600, true );
}
add_action( 'after_setup_theme', 'st_parish_setup' );

/**
 * Enqueue fonts, theme CSS, and nav/reveal JS.
 */
function st_parish_scripts(): void {
	wp_enqueue_style(
		'st-parish-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'st-parish-theme',
		ST_PARISH_URI . '/assets/css/theme.css',
		array( 'st-parish-fonts' ),
		ST_PARISH_VERSION
	);

	// Required by WP theme guidelines — style.css holds the theme header.
	wp_enqueue_style(
		'st-parish-style',
		get_stylesheet_uri(),
		array( 'st-parish-theme' ),
		ST_PARISH_VERSION
	);

	wp_enqueue_script(
		'st-parish-theme',
		ST_PARISH_URI . '/assets/js/theme.js',
		array(),
		ST_PARISH_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'st_parish_scripts' );

/**
 * Preconnect to Google Fonts for faster display type.
 *
 * @param array<int, string|array<string, string>> $urls          URLs to print.
 * @param string                                   $relation_type Relation type.
 * @return array<int, string|array<string, string>>
 */
function st_parish_resource_hints( array $urls, string $relation_type ): array {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.googleapis.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'st_parish_resource_hints', 10, 2 );

/**
 * Add Give CTA class to donate menu item when possible.
 *
 * @param array<int, WP_Post> $items Menu items.
 * @return array<int, WP_Post>
 */
function st_parish_nav_menu_css_class( array $items ): array {
	foreach ( $items as $item ) {
		if ( false !== stripos( $item->title, 'give' ) || false !== stripos( $item->url, 'donate' ) ) {
			$item->classes[] = 'menu-item-give';
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'st_parish_nav_menu_css_class' );
