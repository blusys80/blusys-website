<?php
get_header();
while ( have_posts() ) :
	the_post();
	blusys_mast( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	?>
	<article <?php post_class( 'wrap body' ); ?>><div class="entry">
		<p class="meta">Published <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<?php the_post_thumbnail( 'large' ); the_content(); wp_link_pages(); ?>
	</div>
	<?php the_post_navigation(); if ( comments_open() || get_comments_number() ) { comments_template(); } ?></article>
	<?php
endwhile;
blusys_ask( '', 'Want a hand with this?' );
get_footer();
