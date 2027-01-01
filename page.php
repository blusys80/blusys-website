<?php
get_header();
while ( have_posts() ) :
	the_post();
	$heading = get_post_meta( get_the_ID(), '_blusys_heading', true );
	// Pages built in a page builder bring their own heading and layout.
	$builder = 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
	if ( ! $builder ) {
		blusys_mast( $heading ? $heading : get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	}
	?>
	<div class="<?php echo $builder ? 'builder' : 'wrap body'; ?>"><div class="entry wide"><?php the_content(); wp_link_pages(); ?></div>
	<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?></div>
	<?php
endwhile;
blusys_ask();
get_footer();
