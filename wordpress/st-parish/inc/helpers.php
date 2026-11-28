<?php
/**
 * Theme helpers and defaults.
 *
 * @package St_Parish
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default parish branding (placeholders — swap via Customizer).
 *
 * @return array<string, mixed>
 */
function st_parish_defaults(): array {
	return array(
		'parish_name'       => 'St. [Parish Name] Catholic Church',
		'short_name'        => 'St. [Parish Name]',
		'motto'             => '[Parish Motto TBD]',
		'tagline'           => 'A welcoming Catholic community in Nigeria',
		'city'              => '[City]',
		'state'             => '[State]',
		'diocese'           => '[Diocese TBD]',
		'country'           => 'Nigeria',
		'email'             => 'parish@[parish-name].org.ng',
		'phone'             => '+234 [XXX] [XXX] [XXXX]',
		'address_line1'     => '[Street Address]',
		'address_line2'     => '[City], [State]',
		'pastor'            => 'Rev. Fr. [Pastor Name]',
		'established'       => '[Year]',
		'confession'        => 'Saturdays 4:00–5:30 PM, and by appointment',
		'office_hours'      => 'Monday–Friday, 9:00 AM – 4:00 PM',
		'mass_sunday'       => "6:30 AM|First Mass\n8:00 AM|Second Mass\n10:00 AM|Solemn Mass\n5:00 PM|Evening Mass",
		'mass_weekdays'     => "6:30 AM|Morning Mass\n6:00 PM|Evening Mass",
		'mass_saturday'     => "7:00 AM|Morning Mass\n6:00 PM|Vigil Mass",
		'facebook'          => '#',
		'youtube'           => '#',
		'instagram'         => '#',
	);
}

/**
 * Get a theme mod with parish default fallback.
 *
 * @param string $key Setting key (without st_parish_ prefix).
 * @return string
 */
function st_parish_get( string $key ): string {
	$defaults = st_parish_defaults();
	$default  = isset( $defaults[ $key ] ) ? (string) $defaults[ $key ] : '';
	$value    = get_theme_mod( 'st_parish_' . $key, $default );
	/**
	 * Filter a single parish setting (ACF-friendly override point).
	 *
	 * @param string $value Setting value.
	 * @param string $key   Setting key.
	 */
	return (string) apply_filters( 'st_parish_setting', $value, $key );
}

/**
 * Parse mass-times textarea lines into service rows.
 * Format per line: "TIME|Service name"
 *
 * @param string $raw Raw theme mod text.
 * @return array<int, array{time: string, name: string}>
 */
function st_parish_parse_mass_lines( string $raw ): array {
	$lines  = preg_split( '/\r\n|\r|\n/', $raw ) ?: array();
	$out    = array();
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array(
			'time' => $parts[0],
			'name' => $parts[1] ?? '',
		);
	}
	return $out;
}

/**
 * Mass schedule blocks for templates.
 *
 * @return array<int, array{day: string, services: array<int, array{time: string, name: string}>}>
 */
function st_parish_mass_schedule(): array {
	$schedule = array(
		array(
			'day'      => __( 'Sunday', 'st-parish' ),
			'services' => st_parish_parse_mass_lines( st_parish_get( 'mass_sunday' ) ),
		),
		array(
			'day'      => __( 'Weekdays (Mon–Fri)', 'st-parish' ),
			'services' => st_parish_parse_mass_lines( st_parish_get( 'mass_weekdays' ) ),
		),
		array(
			'day'      => __( 'Saturday', 'st-parish' ),
			'services' => st_parish_parse_mass_lines( st_parish_get( 'mass_saturday' ) ),
		),
	);

	/**
	 * Filter the full Mass schedule (override with ACF or plugins).
	 *
	 * @param array $schedule Schedule blocks.
	 */
	return apply_filters( 'st_parish_mass_schedule', $schedule );
}

/**
 * Theme asset URI helper.
 *
 * @param string $relative Path under assets/.
 * @return string
 */
function st_parish_asset( string $relative ): string {
	return ST_PARISH_URI . '/assets/' . ltrim( $relative, '/' );
}

/**
 * Default logo URL (theme SVG placeholder).
 *
 * @return string
 */
function st_parish_default_logo_url(): string {
	return st_parish_asset( 'branding/logo.svg' );
}

/**
 * Logo HTML for the header (custom logo or placeholder SVG).
 *
 * @return string
 */
function st_parish_logo_html(): string {
	if ( has_custom_logo() ) {
		$custom = get_custom_logo();
		// Inject logo-mark class onto the img.
		$custom = preg_replace( '/class="([^"]*custom-logo[^"]*)"/', 'class="$1 logo-mark"', $custom, 1 );
		return $custom ? (string) $custom : '';
	}

	$alt = sprintf(
		/* translators: %s: parish name */
		__( '%s logo', 'st-parish' ),
		st_parish_get( 'short_name' )
	);

	return sprintf(
		'<a class="site-branding" href="%1$s" rel="home"><img class="logo-mark" src="%2$s" alt="%3$s" width="52" height="52" /><span class="site-branding__text"><span class="site-branding__name">%4$s</span><span class="site-branding__meta">%5$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		esc_url( st_parish_default_logo_url() ),
		esc_attr( $alt ),
		esc_html( st_parish_get( 'short_name' ) ),
		esc_html(
			sprintf(
				/* translators: %s: city */
				__( 'Catholic Church · %s', 'st-parish' ),
				st_parish_get( 'city' )
			)
		)
	);
}

/**
 * Fallback primary menu when no menu is assigned.
 */
function st_parish_fallback_menu(): void {
	$pages = array(
		'home'       => __( 'Home', 'st-parish' ),
		'about'      => __( 'About', 'st-parish' ),
		'mass-times' => __( 'Mass Times', 'st-parish' ),
		'sacraments' => __( 'Sacraments', 'st-parish' ),
		'ministries' => __( 'Ministries', 'st-parish' ),
		'events'     => __( 'Events', 'st-parish' ),
		'bulletins'  => __( 'Bulletins', 'st-parish' ),
		'gallery'    => __( 'Gallery', 'st-parish' ),
		'contact'    => __( 'Contact', 'st-parish' ),
		'donate'     => __( 'Give', 'st-parish' ),
	);

	echo '<ul>';
	foreach ( $pages as $slug => $label ) {
		$url = 'home' === $slug ? home_url( '/' ) : home_url( '/' . $slug . '/' );
		$cls = 'donate' === $slug ? ' class="menu-item-give"' : '';
		printf(
			'<li%1$s><a href="%2$s">%3$s</a></li>',
			$cls, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static class string.
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}
