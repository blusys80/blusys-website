<?php
/** Basic search and sharing tags. Steps aside when an SEO plugin is active. */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/logo.svg' ) . "\">\n";
	}
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}
	$desc = '';
	if ( is_front_page() ) {
		$desc = implode( ', ', wp_list_pluck( blusys_services(), 'name' ) );
		$desc = $desc ? $desc . '. IT services for small and medium businesses from Blusys, Noida.' : get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$line = get_post_meta( get_queried_object_id(), '_blusys_line', true );
		$desc = $line ? $line : get_the_excerpt( get_queried_object_id() );
	}
	$desc = trim( wp_strip_all_tags( (string) $desc ) );
	if ( $desc ) {
		printf( "<meta name=\"description\" content=\"%1\$s\">\n<meta property=\"og:description\" content=\"%1\$s\">\n", esc_attr( $desc ) );
	}
	printf( "<meta property=\"og:title\" content=\"%s\">\n<meta property=\"og:site_name\" content=\"%s\">\n", esc_attr( wp_get_document_title() ), esc_attr( blusys_opt( 'brand' ) ) );
	$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : get_template_directory_uri() . '/screenshot.png';
	printf( "<meta property=\"og:image\" content=\"%s\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n", esc_url( $image ) );
	if ( is_front_page() ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array(
			'@context'  => 'https://schema.org',
			'@type'     => 'ProfessionalService',
			'name'      => blusys_opt( 'legal' ),
			'url'       => home_url( '/' ),
			'telephone' => blusys_opt( 'phone' ),
			'email'     => blusys_opt( 'email' ),
			'address'   => str_replace( "\n", ', ', blusys_opt( 'address' ) ),
			'sameAs'    => array_filter( array( blusys_opt( 'facebook' ) ) ),
		), JSON_HEX_TAG ) . "</script>\n";
	}
}, 5 );
