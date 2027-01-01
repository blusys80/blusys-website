<?php
/** A service is any page that uses the "Service" template. */
defined( 'ABSPATH' ) || exit;

function blusys_art_choices() {
	return array( 'support' => 'Computer', 'network' => 'Server racks', 'laptops' => 'Laptops', 'web' => 'Website', 'apps' => 'Phones', 'seo' => 'Map pin', 'data' => 'Bar chart', 'training' => 'Classroom' );
}

function blusys_group_choices() {
	return array( 'run' => blusys_opt( 'run_title' ), 'sell' => blusys_opt( 'sell_title' ), 'learn' => blusys_opt( 'learn_title' ) );
}

/** Inline SVG for one of the theme's illustrations. */
function blusys_art( $key ) {
	static $cache = array();
	if ( ! array_key_exists( $key, blusys_art_choices() ) ) {
		return '';
	}
	if ( ! isset( $cache[ $key ] ) ) {
		$cache[ $key ] = (string) file_get_contents( get_template_directory() . '/assets/art/' . $key . '.svg' ); // phpcs:ignore
	}
	return $cache[ $key ];
}

/** All published services, in page order. */
function blusys_services() {
	static $services = null;
	if ( null !== $services ) {
		return $services;
	}
	$services = array();
	$pages    = get_posts( array(
		'post_type'   => 'page',
		'numberposts' => 50,
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => 'template-service.php', // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	foreach ( $pages as $page ) {
		$art        = get_post_meta( $page->ID, '_blusys_art', true );
		$services[] = array(
			'id'     => $page->ID,
			'name'   => get_the_title( $page ),
			'url'    => get_permalink( $page ),
			'art'    => $art ? $art : 'support',
			'group'  => get_post_meta( $page->ID, '_blusys_group', true ) ?: 'run',
			'head'   => get_post_meta( $page->ID, '_blusys_heading', true ) ?: get_the_title( $page ),
			'line'   => get_post_meta( $page->ID, '_blusys_line', true ),
			'points' => array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $page->ID, '_blusys_points', true ) ) ) ),
		);
	}
	return $services;
}

/** Grouped service tiles, used on the homepage and the Services page. */
function blusys_service_groups() {
	foreach ( blusys_group_choices() as $key => $title ) {
		$items = array_filter( blusys_services(), function ( $s ) use ( $key ) { return $s['group'] === $key; } );
		$train = 'learn' === $key ? get_page_by_path( 'digital-marketing-analytics-and-training' ) : null;
		if ( $train && 'publish' === $train->post_status ) {
			$items[] = array( 'name' => get_the_title( $train ), 'url' => get_permalink( $train ), 'art' => 'training', 'points' => array( 'Digital marketing and analytics', 'Live projects and assignments', 'Online classes' ) );
		}
		if ( ! $items ) {
			continue;
		}
		echo '<section class="grp"><header><h2>' . esc_html( $title ) . '</h2><p>' . esc_html( blusys_opt( $key . '_text' ) ) . '</p></header>';
		echo '<ul class="tiles' . ( count( $items ) < 3 ? ' few' : '' ) . '">';
		foreach ( $items as $s ) {
			echo '<li class="tile art-' . esc_attr( $s['art'] ) . '"><div class="art">' . blusys_art( $s['art'] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<h3><a href="' . esc_url( $s['url'] ) . '">' . esc_html( $s['name'] ) . '</a></h3>';
			if ( $s['points'] ) {
				echo '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $s['points'] ) ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</li>';
		}
		echo '</ul></section>';
	}
}

/* ---- Editing box on the page screen ---- */

add_action( 'add_meta_boxes_page', function () {
	add_meta_box( 'blusys', 'Blusys page details', 'blusys_meta_box', 'page', 'normal', 'high' );
} );

function blusys_meta_box( $post ) {
	wp_nonce_field( 'blusys_meta', 'blusys_meta_nonce' );
	$get = function ( $k ) use ( $post ) { return get_post_meta( $post->ID, '_blusys_' . $k, true ); };
	echo '<p>For a service, also choose the <strong>Service</strong> template in the page settings. The introduction comes from the page excerpt.</p>';
	printf( '<p><label><strong>Large heading</strong> (the page title is used if empty)<br><input class="widefat" name="blusys_heading" value="%s"></label></p>', esc_attr( $get( 'heading' ) ) );
	printf( '<p><label><strong>One-line summary</strong> (homepage)<br><input class="widefat" name="blusys_line" value="%s"></label></p>', esc_attr( $get( 'line' ) ) );
	printf( '<p><label><strong>Three highlights</strong>, one per line (service tiles)<br><textarea class="widefat" rows="3" name="blusys_points">%s</textarea></label></p>', esc_textarea( $get( 'points' ) ) );
	foreach ( array( 'art' => array( 'Picture and colour', blusys_art_choices() ), 'group' => array( 'Homepage group', blusys_group_choices() ) ) as $key => $f ) {
		echo '<p><label><strong>' . esc_html( $f[0] ) . '</strong><br><select name="blusys_' . esc_attr( $key ) . '"><option value="">None</option>';
		foreach ( $f[1] as $v => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $v ), selected( $get( $key ), $v, false ), esc_html( $label ) );
		}
		echo '</select></label></p>';
	}
}

add_action( 'save_post_page', function ( $id ) {
	if ( ! isset( $_POST['blusys_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['blusys_meta_nonce'] ), 'blusys_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_page', $id ) ) {
		return;
	}
	$rules = array( 'heading' => 'sanitize_text_field', 'line' => 'sanitize_text_field', 'points' => 'sanitize_textarea_field', 'art' => 'sanitize_key', 'group' => 'sanitize_key' );
	foreach ( $rules as $key => $clean ) {
		if ( isset( $_POST[ 'blusys_' . $key ] ) ) {
			update_post_meta( $id, '_blusys_' . $key, call_user_func( $clean, wp_unslash( $_POST[ 'blusys_' . $key ] ) ) ); // phpcs:ignore
		}
	}
} );
