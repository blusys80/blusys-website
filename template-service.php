<?php
/* Template Name: Service */
get_header();
while ( have_posts() ) :
	the_post();
	$heading = get_post_meta( get_the_ID(), '_blusys_heading', true );
	$art     = get_post_meta( get_the_ID(), '_blusys_art', true );
	blusys_mast( $heading ? $heading : get_the_title(), has_excerpt() ? get_the_excerpt() : '', $art ? $art : 'support', '<div class="actions"><a class="btn" href="#enquire">Ask for a quotation</a><a class="btn ghost" href="' . esc_attr( blusys_tel() ) . '">' . esc_html( blusys_opt( 'phone' ) ) . '</a></div>' );
	$topic = get_the_title();
	?>
	<div class="wrap body"><div class="entry wide"><?php the_content(); ?></div></div>
	<?php
	$others = array_filter( blusys_services(), function ( $s ) { return get_the_ID() !== $s['id']; } );
endwhile;
if ( $others ) :
	?>
	<section class="wrap" style="padding-bottom:var(--gap)"><h2>Other services</h2><ul class="pick more">
	<?php foreach ( $others as $s ) : ?>
		<li><a class="art-<?php echo esc_attr( $s['art'] ); ?>" href="<?php echo esc_url( $s['url'] ); ?>"><span class="mini art"><?php echo blusys_art( $s['art'] ); // phpcs:ignore ?></span><?php echo esc_html( $s['name'] ); ?></a></li>
	<?php endforeach; ?></ul></section>
	<?php
endif;
blusys_ask( $topic );
get_footer();
