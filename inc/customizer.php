<?php
/**
 * Theme Customizer — lets an editor set social URLs and the accent color
 * from wp-admin > Appearance > Customize, instead of editing code.
 *
 * @package ThePost
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function thepost_customize_register( $wp_customize ) {

	$wp_customize->add_section( 'thepost_social', array(
		'title'    => __( 'Social Links', 'thepost' ),
		'priority' => 30,
	) );

	$socials = array(
		'thepost_facebook_url'  => array( 'label' => 'Facebook URL', 'default' => 'https://www.facebook.com/thepost360' ),
		'thepost_youtube_url'   => array( 'label' => 'YouTube URL', 'default' => 'https://www.youtube.com/@thepost-live' ),
		'thepost_instagram_url' => array( 'label' => 'Instagram URL', 'default' => 'https://www.instagram.com/thepost.live/' ),
	);

	foreach ( $socials as $id => $args ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $args['label'],
			'section' => 'thepost_social',
			'type'    => 'url',
		) );
	}

	// Brand accent color — maps to --color-accent via inline CSS below.
	$wp_customize->add_setting( 'thepost_accent_color', array(
		'default'           => '#b1272c',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'thepost_accent_color', array(
		'label'   => __( 'Accent Color', 'thepost' ),
		'section' => 'colors',
	) ) );
}
add_action( 'customize_register', 'thepost_customize_register' );

/**
 * Output the customizer accent color as a CSS variable override.
 */
function thepost_customizer_css() {
	$accent = get_theme_mod( 'thepost_accent_color', '#b1272c' );
	if ( $accent ) {
		echo '<style id="thepost-customizer-css">:root{--color-accent:' . esc_html( $accent ) . ';}</style>';
	}
}
add_action( 'wp_head', 'thepost_customizer_css' );
