<?php
/* Template Name: Training */
get_header();
while ( have_posts() ) :
	the_post();
	$heading = get_post_meta( get_the_ID(), '_blusys_heading', true );
	?>
	<div class="wrap"><div class="mast art-training">
		<div><h1><?php echo esc_html( $heading ? $heading : get_the_title() ); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			<?php blusys_course_facts(); ?>
			<div class="actions"><a class="btn" href="#enquire">Ask about the next batch</a></div></div>
		<div class="art"><?php echo blusys_art( 'training' ); // phpcs:ignore ?></div>
	</div></div>
	<div class="wrap body"><div class="entry wide"><?php the_content(); ?></div></div>
	<?php
endwhile;
blusys_ask( 'Training', 'Ask about the next batch' );
get_footer();
