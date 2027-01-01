<?php
/** Homepage. Services come from pages that use the Service template. */
get_header();
$services = blusys_services();
$training = get_page_by_path( 'digital-marketing-analytics-and-training' );
$industry = get_page_by_path( 'industry' );
?>
<section class="hero"><div class="wrap switch">
	<div class="say">
		<h1><?php echo esc_html( blusys_opt( 'hero_title' ) ); ?></h1>
		<p class="lead"><?php echo esc_html( blusys_opt( 'hero_lead' ) ); ?></p>
		<ul class="pick">
			<?php foreach ( $services as $i => $s ) : ?>
				<li><a class="art-<?php echo esc_attr( $s['art'] . ( $i ? '' : ' on' ) ); ?>" data-pane="pane-<?php echo (int) $s['id']; ?>" href="<?php echo esc_url( $s['url'] ); ?>"><span class="mini art"><?php echo blusys_art( $s['art'] ); // phpcs:ignore ?></span><?php echo esc_html( $s['name'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="stage">
		<?php foreach ( $services as $i => $s ) : ?>
			<div class="pane art-<?php echo esc_attr( $s['art'] . ( $i ? '' : ' on' ) ); ?>" id="pane-<?php echo (int) $s['id']; ?>">
				<div class="art"><?php echo blusys_art( $s['art'] ); // phpcs:ignore ?></div>
				<div><h2><?php echo esc_html( $s['head'] ); ?></h2><p><?php echo esc_html( $s['line'] ); ?></p><a class="btn" href="<?php echo esc_url( $s['url'] ); ?>">See <?php echo esc_html( $s['name'] ); ?></a></div>
			</div>
		<?php endforeach; ?>
	</div>
</div></section>

<div class="sect"><div class="wrap"><?php blusys_service_groups(); ?></div></div>

<section class="sect pale"><div class="wrap">
	<h2>What happens when you get in touch</h2>
	<ol class="steps">
		<li><h3>Tell us the problem</h3><p>Call, WhatsApp or send the form below. Plain words are fine.</p></li>
		<li><h3>We take a look</h3><p>We ask questions, and visit or connect remotely if we need to.</p></li>
		<li><h3>You get a quotation</h3><p>What we will do and what it costs, in writing, before any work starts.</p></li>
		<li><h3>We do the work</h3><p>Then we show you how it all runs, and stay on to look after it if you want.</p></li>
	</ol>
</div></section>

<?php if ( $training && 'publish' === $training->post_status ) : ?>
<section class="sect"><div class="wrap"><div class="course">
	<div class="art"><?php echo blusys_art( 'training' ); // phpcs:ignore ?></div>
	<div class="say">
		<h2>Learn digital marketing by doing it</h2>
		<p class="lead">Build a website, run campaigns and read the results on live projects. You don’t need a particular degree.</p>
		<?php blusys_course_facts(); ?>
		<div class="actions"><a class="btn" href="<?php echo esc_url( get_permalink( $training ) ); ?>">See the course</a></div>
	</div>
</div></div></section>
<?php endif; ?>

<?php
$posts_q = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( $posts_q->have_posts() ) :
	?>
<section class="sect" style="padding-top:0"><div class="wrap">
	<h2>Plain advice from our team</h2>
	<ul class="news"><?php while ( $posts_q->have_posts() ) { $posts_q->the_post(); get_template_part( 'parts/card' ); } wp_reset_postdata(); ?></ul>
</div></section>
<?php endif; ?>
<?php
blusys_ask();
get_footer();
