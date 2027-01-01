<?php
/* Template Name: Contact */
get_header();
the_post();
$heading = get_post_meta( get_the_ID(), '_blusys_heading', true );
blusys_ask( '', $heading ? $heading : get_the_title(), 'h1' );
if ( trim( get_the_content() ) ) {
	echo '<div class="wrap body"><div class="entry wide">';
	the_content();
	echo '</div></div>';
}
get_footer();
