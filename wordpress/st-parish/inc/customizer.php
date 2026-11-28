<?php
/**
 * Theme Customizer — parish branding, contact, mass times.
 *
 * @package St_Parish
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer sections and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function st_parish_customize_register( WP_Customize_Manager $wp_customize ): void {
	$defaults = st_parish_defaults();

	$wp_customize->add_panel(
		'st_parish_panel',
		array(
			'title'       => __( 'Parish Settings', 'st-parish' ),
			'description' => __( 'Swap placeholder branding, contact details, and Mass times. No paid plugins required.', 'st-parish' ),
			'priority'    => 30,
		)
	);

	// ——— Branding ———
	$wp_customize->add_section(
		'st_parish_branding',
		array(
			'title' => __( 'Branding', 'st-parish' ),
			'panel' => 'st_parish_panel',
		)
	);

	$branding_fields = array(
		'parish_name' => __( 'Parish full name', 'st-parish' ),
		'short_name'  => __( 'Short name (nav)', 'st-parish' ),
		'motto'       => __( 'Motto', 'st-parish' ),
		'tagline'     => __( 'Tagline', 'st-parish' ),
		'city'        => __( 'City', 'st-parish' ),
		'state'       => __( 'State', 'st-parish' ),
		'diocese'     => __( 'Diocese', 'st-parish' ),
		'country'     => __( 'Country', 'st-parish' ),
		'pastor'      => __( 'Pastor', 'st-parish' ),
		'established' => __( 'Established year', 'st-parish' ),
	);

	foreach ( $branding_fields as $key => $label ) {
		st_parish_add_text_setting( $wp_customize, 'st_parish_branding', $key, $label, $defaults[ $key ] );
	}

	// ——— Contact ———
	$wp_customize->add_section(
		'st_parish_contact',
		array(
			'title' => __( 'Contact', 'st-parish' ),
			'panel' => 'st_parish_panel',
		)
	);

	$contact_fields = array(
		'address_line1' => __( 'Address line 1', 'st-parish' ),
		'address_line2' => __( 'Address line 2', 'st-parish' ),
		'phone'         => __( 'Phone', 'st-parish' ),
		'email'         => __( 'Email', 'st-parish' ),
		'office_hours'  => __( 'Office hours', 'st-parish' ),
		'confession'    => __( 'Confession times', 'st-parish' ),
		'facebook'      => __( 'Facebook URL', 'st-parish' ),
		'youtube'       => __( 'YouTube URL', 'st-parish' ),
		'instagram'     => __( 'Instagram URL', 'st-parish' ),
	);

	foreach ( $contact_fields as $key => $label ) {
		$type = false !== strpos( $key, 'email' ) ? 'email' : 'text';
		st_parish_add_text_setting( $wp_customize, 'st_parish_contact', $key, $label, $defaults[ $key ], $type );
	}

	// ——— Mass times ———
	$wp_customize->add_section(
		'st_parish_mass',
		array(
			'title'       => __( 'Mass Times', 'st-parish' ),
			'description' => __( 'One service per line as TIME|Name — e.g. 6:30 AM|First Mass', 'st-parish' ),
			'panel'       => 'st_parish_panel',
		)
	);

	$mass_fields = array(
		'mass_sunday'   => __( 'Sunday Masses', 'st-parish' ),
		'mass_weekdays' => __( 'Weekday Masses', 'st-parish' ),
		'mass_saturday'  => __( 'Saturday Masses', 'st-parish' ),
	);

	foreach ( $mass_fields as $key => $label ) {
		$wp_customize->add_setting(
			'st_parish_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_textarea_field',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'st_parish_' . $key,
			array(
				'label'   => $label,
				'section' => 'st_parish_mass',
				'type'    => 'textarea',
			)
		);
	}
}
add_action( 'customize_register', 'st_parish_customize_register' );

/**
 * Helper to register a simple text Customizer setting.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 * @param string               $section     Section ID.
 * @param string               $key         Setting key without prefix.
 * @param string               $label       Control label.
 * @param string               $default     Default value.
 * @param string               $type        Control type.
 */
function st_parish_add_text_setting(
	WP_Customize_Manager $wp_customize,
	string $section,
	string $key,
	string $label,
	string $default,
	string $type = 'text'
): void {
	$sanitize = 'email' === $type ? 'sanitize_email' : 'sanitize_text_field';

	$wp_customize->add_setting(
		'st_parish_' . $key,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'st_parish_' . $key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		)
	);
}
