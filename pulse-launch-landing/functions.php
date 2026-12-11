<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function pll_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'pll_setup' );

function pll_assets() {
	wp_enqueue_style( 'pll-css', get_template_directory_uri() . '/assets/css/landing.css', array(), '1.0.0' );
	wp_enqueue_script( 'pll-js', get_template_directory_uri() . '/assets/js/landing.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'pll_assets' );

function pll_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'pll_cta_sec', array(
		'title'    => __( 'Landing Hero & CTA Settings', 'pulse-launch-landing' ),
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'pll_hero_heading', array(
		'default'           => 'Launch Creative Digital Products 3x Faster.',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'pll_hero_heading', array(
		'label'   => __( 'Hero Headline', 'pulse-launch-landing' ),
		'section' => 'pll_cta_sec',
		'type'    => 'text',
	) );
	$wp_customize->add_setting( 'pll_primary_cta', array(
		'default'           => 'Start Free Trial',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'pll_primary_cta', array(
		'label'   => __( 'Primary CTA Label', 'pulse-launch-landing' ),
		'section' => 'pll_cta_sec',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'pll_customize_register' );
