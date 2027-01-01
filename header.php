<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="top"><div class="wrap bar">
	<?php blusys_brand(); ?>
	<details class="burger"><summary>Menu</summary></details>
	<nav aria-label="Main">
		<?php if ( blusys_services() ) : ?>
		<details class="drop"><summary>Services</summary><ul>
			<?php foreach ( blusys_services() as $s ) : ?>
				<li><a href="<?php echo esc_url( $s['url'] ); ?>"><span class="mini art art-<?php echo esc_attr( $s['art'] ); ?>"><?php echo blusys_art( $s['art'] ); // phpcs:ignore ?></span><?php echo esc_html( $s['name'] ); ?></a></li>
			<?php endforeach; ?>
		</ul></details>
		<?php endif; ?>
		<?php blusys_menu( 'primary' ); ?>
		<a class="btn" href="<?php echo esc_attr( blusys_tel() ); ?>"><?php echo esc_html( blusys_opt( 'phone' ) ); ?></a>
	</nav>
</div></header>
<main id="main">
