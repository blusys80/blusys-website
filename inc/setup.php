<?php
/** Appearance > Blusys setup: creates the pages, and can put the old ones back. */
defined( 'ABSPATH' ) || exit;

function blusys_default_content() {
	return json_decode( (string) file_get_contents( get_template_directory() . '/inc/default-content.json' ), true ); // phpcs:ignore
}

add_action( 'admin_menu', function () {
	add_theme_page( 'Blusys setup', 'Blusys setup', 'manage_options', 'blusys-setup', 'blusys_setup_page' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( current_user_can( 'manage_options' ) && ! get_option( 'blusys_setup' ) && $screen && 'appearance_page_blusys-setup' !== $screen->id ) {
		echo '<div class="notice notice-info"><p>The Blusys theme is on. One step left: <a href="' . esc_url( admin_url( 'themes.php?page=blusys-setup' ) ) . '">create the service pages</a>.</p></div>';
	}
} );

/** Existing page at this address, whatever its status, except trash. */
function blusys_existing( $slug, $type = 'page' ) {
	$found = get_page_by_path( $slug, OBJECT, $type );
	return $found && 'trash' !== $found->post_status ? $found : null;
}

function blusys_setup_page() {
	$done = get_option( 'blusys_setup' );
	$msg  = isset( $_GET['did'] ) ? sanitize_key( $_GET['did'] ) : ''; // phpcs:ignore
	echo '<div class="wrap"><h1>Blusys setup</h1>';
	if ( 'made' === $msg ) {
		echo '<div class="notice notice-success"><p>Pages created. <a href="' . esc_url( home_url( '/' ) ) . '">View the site</a></p></div>';
	} elseif ( 'undone' === $msg ) {
		echo '<div class="notice notice-success"><p>Your earlier pages are back. The new ones are saved as drafts.</p></div>';
	}
	if ( $done ) {
		echo '<p>The pages are in place. Edit them under <a href="' . esc_url( admin_url( 'edit.php?post_type=page' ) ) . '">Pages</a>, and change contact details and homepage text in <a href="' . esc_url( admin_url( 'customize.php?autofocus[panel]=blusys' ) ) . '">Customize &gt; Blusys</a>.</p>';
		echo '<h2>Undo</h2><p>This puts your earlier pages back at their addresses and turns the new pages into drafts. Nothing is deleted.</p>';
		blusys_setup_button( 'undo', 'Undo setup', 'secondary' );
	} else {
		$data = blusys_default_content();
		echo '<p>This creates the pages below, a menu, and sets the page for articles. <strong>Nothing is deleted.</strong> If a page already uses an address, it becomes a draft with <code>-old</code> added to its address, and you can undo this at any time. Your existing articles are not changed.</p>';
		echo '<table class="widefat striped" style="max-width:56rem"><thead><tr><th>New page</th><th>Address</th><th>Page there now</th></tr></thead><tbody>';
		foreach ( $data['pages'] as $p ) {
			$old = blusys_existing( $p['slug'] );
			printf( '<tr><td>%s</td><td>/%s/</td><td>%s</td></tr>', esc_html( $p['title'] ), esc_html( $p['slug'] ), $old ? esc_html( get_the_title( $old ) ) . ' (becomes a draft)' : 'None' );
		}
		echo '</tbody></table>';
		blusys_setup_button( 'make', 'Create the pages', 'primary' );
	}
	echo '</div>';
}

function blusys_setup_button( $do, $label, $class ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="blusys_setup"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
	wp_nonce_field( 'blusys_setup' );
	submit_button( $label, $class );
	echo '</form>';
}

add_action( 'admin_post_blusys_setup', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You are not allowed to do this.' );
	}
	check_admin_referer( 'blusys_setup' );
	$undo = isset( $_POST['do'] ) && 'undo' === $_POST['do'];
	if ( $undo ) {
		blusys_setup_undo();
	} elseif ( ! get_option( 'blusys_setup' ) ) {
		blusys_setup_make();
	}
	wp_safe_redirect( admin_url( 'themes.php?page=blusys-setup&did=' . ( $undo ? 'undone' : 'made' ) ) );
	exit;
} );

function blusys_reparent( $from, $to ) {
	$ids = get_posts( array( 'post_type' => 'page', 'post_parent' => $from, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) );
	foreach ( $ids as $id ) {
		wp_update_post( array( 'ID' => $id, 'post_parent' => $to ) );
	}
	return $ids;
}

function blusys_setup_make() {
	$data = blusys_default_content();
	$log  = array( 'pages' => array(), 'posts' => array(), 'options' => array() );
	foreach ( array( 'show_on_front', 'page_on_front', 'page_for_posts', 'wp_page_for_privacy_policy' ) as $o ) {
		$log['options'][ $o ] = get_option( $o );
	}
	$ids = array();
	foreach ( $data['pages'] as $p ) {
		$entry = array( 'slug' => $p['slug'], 'old' => 0, 'status' => '' );
		$old   = blusys_existing( $p['slug'] );
		if ( $old ) {
			$entry['old']    = $old->ID;
			$entry['status'] = $old->post_status;
			wp_update_post( array( 'ID' => $old->ID, 'post_status' => 'draft', 'post_name' => $p['slug'] . '-old' ) );
		}
		$id = wp_insert_post( wp_slash( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_name'      => $p['slug'],
			'post_title'     => $p['title'],
			'post_excerpt'   => $p['excerpt'],
			'post_content'   => $p['content'],
			'menu_order'     => $p['order'],
			'comment_status' => 'closed',
			'page_template'  => isset( $p['template'] ) ? $p['template'] : 'default',
			'meta_input'     => isset( $p['meta'] ) ? $p['meta'] : array(),
		) ) );
		$entry['new']      = $id;
		$entry['children'] = $old && $id ? blusys_reparent( $old->ID, $id ) : array();
		$ids[ $p['slug'] ] = $id;
		$log['pages'][]    = $entry;
	}
	foreach ( $data['posts'] as $p ) {
		$had = blusys_existing( $p['slug'], 'post' );
		if ( $had && 'draft' === $had->post_status && get_post_meta( $had->ID, '_blusys_made', true ) ) {
			wp_update_post( array( 'ID' => $had->ID, 'post_status' => 'publish' ) ); // Ours, hidden by an earlier undo.
			$log['posts'][] = $had->ID;
		} elseif ( ! $had ) {
			$log['posts'][] = wp_insert_post( wp_slash( array( 'post_status' => 'publish', 'post_name' => $p['slug'], 'post_title' => $p['title'], 'post_excerpt' => $p['excerpt'], 'post_content' => $p['content'], 'post_date' => $p['date'], 'meta_input' => array( '_blusys_made' => 1 ) ) ) );
		}
	}
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		$home          = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home', 'post_name' => 'home' ) );
		$log['home']   = $home;
		update_option( 'page_on_front', $home );
		update_option( 'show_on_front', 'page' );
	}
	update_option( 'page_for_posts', $ids['blog-page'] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );

	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$menus     = array(
		'primary' => array( 'Blusys header', array( 'digital-marketing-analytics-and-training', 'industry', 'blog-page', 'about-us-blusys', 'contact-us' ) ),
		'footer'  => array( 'Blusys footer', array( 'services', 'digital-marketing-analytics-and-training', 'industry', 'blog-page', 'about-us-blusys', 'contact-us', 'privacy-policy', 'terms' ) ),
	);
	foreach ( $menus as $location => $m ) {
		$existing = wp_get_nav_menu_object( $m[0] );
		if ( $existing ) {
			wp_delete_nav_menu( $existing->term_id ); // Only ever a menu this setup made earlier.
		}
		$menu = wp_create_nav_menu( $m[0] );
		if ( is_wp_error( $menu ) ) {
			continue;
		}
		foreach ( $m[1] as $slug ) {
			wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object-id' => $ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
		$locations[ $location ] = $menu;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	update_option( 'blusys_setup', $log, false );
	flush_rewrite_rules();
}

function blusys_setup_undo() {
	$log = get_option( 'blusys_setup' );
	if ( ! is_array( $log ) ) {
		return;
	}
	foreach ( $log['pages'] as $e ) {
		if ( ! empty( $e['new'] ) && get_post( $e['new'] ) ) {
			wp_update_post( array( 'ID' => $e['new'], 'post_status' => 'draft', 'post_name' => $e['slug'] . '-new' ) );
		}
		if ( $e['old'] && get_post( $e['old'] ) ) {
			wp_update_post( array( 'ID' => $e['old'], 'post_status' => $e['status'], 'post_name' => $e['slug'] ) );
			foreach ( $e['children'] as $child ) {
				wp_update_post( array( 'ID' => $child, 'post_parent' => $e['old'] ) );
			}
		}
	}
	foreach ( array_merge( $log['posts'], isset( $log['home'] ) ? array( $log['home'] ) : array() ) as $id ) {
		if ( get_post( $id ) ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
		}
	}
	foreach ( $log['options'] as $o => $v ) {
		update_option( $o, $v );
	}
	remove_theme_mod( 'nav_menu_locations' );
	delete_option( 'blusys_setup' );
	flush_rewrite_rules();
}
