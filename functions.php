<?php
/** Blusys Services theme. */
defined( 'ABSPATH' ) || exit;

define( 'BLUSYS_VERSION', '1.0.0' );

require get_template_directory() . '/inc/options.php';
require get_template_directory() . '/inc/services.php';
require get_template_directory() . '/inc/enquiry.php';
require get_template_directory() . '/inc/seo.php';
if ( is_admin() ) {
	require get_template_directory() . '/inc/setup.php';
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-logo', array( 'width' => 150, 'height' => 150, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_post_type_support( 'page', 'excerpt' );
	register_nav_menus( array( 'primary' => __( 'Header menu (after Services)', 'blusys-services' ), 'footer' => __( 'Footer: Company', 'blusys-services' ) ) );
	$GLOBALS['content_width'] = 1240;
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory_uri();
	wp_enqueue_style( 'blusys', $dir . '/assets/css/theme.css', array(), BLUSYS_VERSION );
	wp_enqueue_script( 'blusys', $dir . '/assets/js/theme.js', array(), BLUSYS_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

/** Site logo and name, used in the header and footer. */
function blusys_brand() {
	$logo = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'medium' );
	printf(
		'<a class="brand" href="%s"><img src="%s" alt="" width="46" height="46">%s</a>',
		esc_url( home_url( '/' ) ),
		esc_url( $logo ? $logo : get_template_directory_uri() . '/assets/logo.svg' ),
		esc_html( blusys_opt( 'brand' ) )
	);
}

/** Link list shown until a menu is assigned. */
function blusys_menu( $location, $class = 'menu' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'menu_class' => $class, 'depth' => 1 ) );
		return;
	}
	$slugs = array( 'digital-marketing-analytics-and-training', 'industry', 'blog-page', 'about-us-blusys', 'contact-us' );
	if ( 'footer' === $location ) {
		$slugs = array_merge( $slugs, array( 'privacy-policy', 'terms' ) );
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
		}
	}
	echo '</ul>';
}

/** Coloured heading panel for inner pages. */
function blusys_mast( $title, $lead = '', $art = '', $actions = '' ) {
	echo '<div class="wrap"><div class="mast ' . esc_attr( $art ? 'art-' . $art : 'plain' ) . '"><div><h1>' . esc_html( $title ) . '</h1>';
	if ( $lead ) {
		echo '<p class="lead">' . esc_html( $lead ) . '</p>';
	}
	echo wp_kses_post( $actions ) . '</div>';
	if ( $art ) {
		echo '<div class="art">' . blusys_art( $art ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- file shipped with the theme.
	}
	echo '</div></div>';
}

/** Addresses from the old website that no longer have a page. */
add_action( 'template_redirect', function () {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$id   = isset( $_GET['page_id'] ) ? absint( $_GET['page_id'] ) : 0;
	$ids  = array( 19 => 'laptop-rental', 14407 => 'digital-marketing-analytics-and-training' );
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	$old  = array(
		'androidappdevelopment'                   => 'mobile-application-development',
		'digital-marketing-training-and-analytics' => 'digital-marketing-analytics-and-training',
	);
	$to = '';
	if ( is_404() && $id && isset( $ids[ $id ] ) ) {
		$to = $ids[ $id ];
	} elseif ( is_404() && isset( $old[ basename( $path ) ] ) ) {
		$to = $old[ basename( $path ) ];
	}
	$page = $to ? get_page_by_path( $to ) : null;
	if ( $page && 'publish' === $page->post_status ) {
		wp_safe_redirect( get_permalink( $page ), 301 );
		exit;
	}
}, 1 );
