<?php
/** Company details and homepage text: Appearance > Customize > Blusys. */
defined( 'ABSPATH' ) || exit;

function blusys_fields() {
	return array(
		'blusys_company'  => array( 'Company details', array(
			'brand'    => array( 'Name next to the logo', 'Blusys' ),
			'legal'    => array( 'Registered name', 'Blusys Info Pvt Ltd' ),
			'cin'      => array( 'CIN', 'U72900UP2021PTC144313' ),
			'phone'    => array( 'Phone', '+91 73031 06095' ),
			'whatsapp' => array( 'WhatsApp number, digits only with country code', '917303106095' ),
			'email'    => array( 'Email (enquiries are sent here)', 'info@blusys.co.in' ),
			'address'  => array( 'Address', "Globus-D, H Block\nSector 63, Noida\nUttar Pradesh 201301", 'textarea' ),
			'map'      => array( 'Google Maps link', 'https://www.google.com/maps/search/?api=1&query=Globus-D%2C+H+Block%2C+Sector+63%2C+Noida+201301' ),
			'facebook' => array( 'Facebook link', 'https://www.facebook.com/profile.php?id=61552193513016' ),
		) ),
		'blusys_home'     => array( 'Homepage text', array(
			'hero_title' => array( 'Main heading', 'IT services for growing businesses' ),
			'hero_lead'  => array( 'Text under the heading', 'Pick a service to see what we do. One team in Noida handles all of it.', 'textarea' ),
			'run_title'  => array( 'Group 1 heading', 'Keep the office running' ),
			'run_text'   => array( 'Group 1 text', 'Support, networks and laptops, so your team can get on with its work.' ),
			'sell_title' => array( 'Group 2 heading', 'Win more customers' ),
			'sell_text'  => array( 'Group 2 text', 'Websites and apps people enjoy using, and the search work that brings them in.' ),
			'learn_title' => array( 'Group 3 heading', 'Make better decisions' ),
			'learn_text' => array( 'Group 3 text', 'Turn scattered files into figures you can act on.' ),
		) ),
		'blusys_training' => array( 'Training course', array(
			'course_length'  => array( 'Length', '4 months' ),
			'course_mode'    => array( 'Classes', 'Online' ),
			'course_fee'     => array( 'Fee', 'Rs 12,500 + GST' ),
			'course_payment' => array( 'Payment', 'Instalments available' ),
		) ),
	);
}

function blusys_opt( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( blusys_fields() as $section ) {
			foreach ( $section[1] as $k => $f ) {
				$defaults[ $k ] = $f[1];
			}
		}
	}
	return get_theme_mod( 'blusys_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

function blusys_tel() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', blusys_opt( 'phone' ) );
}

function blusys_wa() {
	return 'https://wa.me/' . preg_replace( '/\D/', '', blusys_opt( 'whatsapp' ) );
}

function blusys_course_facts() {
	$rows = array( 'Length' => 'course_length', 'Classes' => 'course_mode', 'Fee' => 'course_fee', 'Payment' => 'course_payment' );
	echo '<dl class="facts">';
	foreach ( $rows as $label => $key ) {
		if ( blusys_opt( $key ) ) {
			printf( '<dt>%s</dt><dd>%s</dd>', esc_html( $label ), esc_html( blusys_opt( $key ) ) );
		}
	}
	echo '</dl>';
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_panel( 'blusys', array( 'title' => 'Blusys', 'priority' => 20 ) );
	foreach ( blusys_fields() as $id => $section ) {
		$wp_customize->add_section( $id, array( 'title' => $section[0], 'panel' => 'blusys' ) );
		foreach ( $section[1] as $key => $f ) {
			$type  = isset( $f[2] ) ? $f[2] : 'text';
			$clean = 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field';
			if ( in_array( $key, array( 'map', 'facebook' ), true ) ) {
				$clean = 'esc_url_raw';
			} elseif ( 'email' === $key ) {
				$clean = 'sanitize_email';
			}
			$wp_customize->add_setting( 'blusys_' . $key, array( 'default' => $f[1], 'sanitize_callback' => $clean ) );
			$wp_customize->add_control( 'blusys_' . $key, array( 'label' => $f[0], 'section' => $id, 'type' => $type ) );
		}
	}
} );
