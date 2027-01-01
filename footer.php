<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer><div class="wrap">
	<div class="cols">
		<div><?php blusys_brand(); ?><address><?php echo esc_html( blusys_opt( 'address' ) ); ?></address></div>
		<div><h2>Services</h2><ul>
			<?php foreach ( blusys_services() as $s ) : ?>
				<li><a href="<?php echo esc_url( $s['url'] ); ?>"><?php echo esc_html( $s['name'] ); ?></a></li>
			<?php endforeach; ?>
		</ul></div>
		<div><h2>Company</h2><?php blusys_menu( 'footer' ); ?></div>
		<div><h2>Get in touch</h2><ul>
			<li><a href="<?php echo esc_attr( blusys_tel() ); ?>"><?php echo esc_html( blusys_opt( 'phone' ) ); ?></a></li>
			<li><a href="<?php echo esc_url( blusys_wa() ); ?>">WhatsApp</a></li>
			<li><a href="mailto:<?php echo esc_attr( blusys_opt( 'email' ) ); ?>"><?php echo esc_html( blusys_opt( 'email' ) ); ?></a></li>
			<?php if ( blusys_opt( 'facebook' ) ) : ?><li><a href="<?php echo esc_url( blusys_opt( 'facebook' ) ); ?>">Facebook</a></li><?php endif; ?>
		</ul></div>
	</div>
	<p class="legal">© <?php echo esc_html( wp_date( 'Y' ) . ' ' . blusys_opt( 'legal' ) ); ?>. CIN <?php echo esc_html( blusys_opt( 'cin' ) ); ?></p>
</div></footer>
<div class="quick"><a href="<?php echo esc_attr( blusys_tel() ); ?>">Call</a><a href="<?php echo esc_url( blusys_wa() ); ?>">WhatsApp</a></div>
<?php wp_footer(); ?>
</body>
</html>
