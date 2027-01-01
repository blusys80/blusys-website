<?php
/** Articles, archives and search results. */
get_header();
if ( is_search() ) {
	$title = 'Results for “' . get_search_query( false ) . '”';
} elseif ( is_archive() ) {
	$title = wp_strip_all_tags( get_the_archive_title() );
} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
	$title = get_the_title( (int) get_option( 'page_for_posts' ) );
} else {
	$title = 'Articles';
}
blusys_mast( $title );
echo '<div class="wrap body">';
if ( have_posts() ) {
	echo '<ul class="news" style="margin-top:0">';
	while ( have_posts() ) {
		the_post();
		get_template_part( 'parts/card' );
	}
	echo '</ul>';
	the_posts_pagination();
} else {
	echo '<p class="lead">Nothing matched. Try another word.</p>';
	get_search_form();
}
echo '</div>';
blusys_ask();
get_footer();
