<?php
/* Template Name: All services */
get_header();
the_post();
blusys_mast( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
echo '<div class="wrap body">';
blusys_service_groups();
if ( trim( get_the_content() ) ) {
	echo '<div class="entry wide body">';
	the_content();
	echo '</div>';
}
echo '</div>';
blusys_ask();
get_footer();
