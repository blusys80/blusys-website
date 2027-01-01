<?php
/** Enquiry form: saves each message under "Enquiries" and emails it. */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'blusys_enquiry', array(
		'labels'          => array( 'name' => 'Enquiries', 'singular_name' => 'Enquiry', 'edit_item' => 'Enquiry', 'search_items' => 'Search enquiries', 'not_found' => 'No enquiries yet.' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 26,
		'supports'        => array( 'title', 'editor' ),
		'map_meta_cap'    => true,
		// Enquiries hold personal details, so only administrators see them.
		'capabilities'    => array(
			'create_posts'       => 'do_not_allow',
			'edit_posts'         => 'manage_options',
			'edit_others_posts'  => 'manage_options',
			'edit_private_posts' => 'manage_options',
			'edit_published_posts' => 'manage_options',
			'publish_posts'      => 'manage_options',
			'read_private_posts' => 'manage_options',
			'delete_posts'       => 'manage_options',
			'delete_others_posts' => 'manage_options',
			'delete_private_posts' => 'manage_options',
			'delete_published_posts' => 'manage_options',
		),
	) );
} );

function blusys_enquiry_form( $topic = '' ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$state = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : '';
	$notes = array(
		'sent'    => array( 'ok', 'Your enquiry has been sent. We will get back to you.' ),
		'missing' => array( 'bad', 'Please fill in your name, phone number and message, then send it again.' ),
		'wait'    => array( 'bad', 'You have sent several enquiries in a short time. Please call us, or try again in 10 minutes.' ),
		'failed'  => array( 'bad', 'Your enquiry could not be saved. Please call or WhatsApp us instead.' ),
	);
	?>
	<form class="enquiry" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( isset( $notes[ $state ] ) ) : ?>
			<p class="say-back <?php echo esc_attr( $notes[ $state ][0] ); ?>" role="status"><?php echo esc_html( $notes[ $state ][1] ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="blusys_enquiry">
		<input type="hidden" name="back" value="<?php echo esc_url( is_singular() && ! is_front_page() ? get_permalink() : home_url( '/' ) ); ?>">
		<label>Your name<input name="full_name" autocomplete="name" maxlength="100" required></label>
		<label>Phone<input name="phone" type="tel" autocomplete="tel" maxlength="30" required></label>
		<label>Email (optional)<input name="email" type="email" autocomplete="email" maxlength="150"></label>
		<label>Service
			<select name="topic">
				<option>Not sure yet</option>
				<?php
				$names = wp_list_pluck( blusys_services(), 'name' );
				$names[] = 'Training';
				foreach ( $names as $name ) {
					printf( '<option%s>%s</option>', selected( $topic, $name, false ), esc_html( $name ) );
				}
				?>
			</select>
		</label>
		<label class="full">What do you need?<textarea name="message" rows="4" maxlength="5000" required></textarea></label>
		<label class="hp" aria-hidden="true">Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label>
		<div class="full"><button class="btn" type="submit">Send enquiry</button></div>
	</form>
	<?php
}

/** The blue band that closes most pages. */
function blusys_ask( $topic = '', $title = 'Tell us what you need', $tag = 'h2' ) {
	$tag = 'h1' === $tag ? 'h1' : 'h2';
	?>
	<section class="ask sect" id="enquire"><div class="wrap">
		<div>
			<?php printf( '<%1$s>%2$s</%1$s>', $tag, esc_html( $title ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="lead">A couple of lines is enough. If you would rather talk, call or WhatsApp us.</p>
			<ul class="ways">
				<li><a href="<?php echo esc_attr( blusys_tel() ); ?>"><?php echo esc_html( blusys_opt( 'phone' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( blusys_wa() ); ?>">WhatsApp</a></li>
				<li><a href="mailto:<?php echo esc_attr( blusys_opt( 'email' ) ); ?>"><?php echo esc_html( blusys_opt( 'email' ) ); ?></a></li>
			</ul>
			<?php if ( 'h1' === $tag ) : ?>
				<address><?php echo nl2br( esc_html( blusys_opt( 'address' ) ) ); ?><br><a href="<?php echo esc_url( blusys_opt( 'map' ) ); ?>">Open in Google Maps</a></address>
			<?php endif; ?>
		</div>
		<?php blusys_enquiry_form( $topic ); ?>
	</div></section>
	<?php
}

/*
 * No nonce here on purpose: the form is public, changes nothing for the visitor,
 * and a cached page would serve expired nonces. Spam is held back by the hidden
 * field and the limit per address.
 */
function blusys_handle_enquiry() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$text = function ( $key, $max ) {
		$value = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore
		$value = 'message' === $key ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $max ) : substr( $value, 0, $max );
	};
	$back = wp_validate_redirect( esc_url_raw( $text( 'back', 500 ) ), home_url( '/' ) );
	$done = function ( $state ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'enquiry', $state, $back ) . '#enquire', 303 );
		exit;
	};
	if ( '' !== $text( 'website', 10 ) ) {
		$done( 'sent' );
	}
	$name    = $text( 'full_name', 100 );
	$phone   = $text( 'phone', 30 );
	$email   = sanitize_email( $text( 'email', 150 ) );
	$topic   = $text( 'topic', 100 );
	$message = $text( 'message', 5000 );
	// phpcs:enable
	if ( '' === $name || '' === $phone || '' === $message ) {
		$done( 'missing' );
	}
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'blusys_enq_' . substr( wp_hash( $ip ), 0, 20 );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		$done( 'wait' );
	}
	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$body = "Service: $topic\nName: $name\nPhone: $phone\nEmail: " . ( $email ? $email : 'not given' ) . "\n\n$message";
	$id   = wp_insert_post( array( 'post_type' => 'blusys_enquiry', 'post_status' => 'private', 'post_title' => wp_slash( "$name: $topic" ), 'post_content' => wp_slash( esc_html( $body ) ) ) );
	$sent = wp_mail( blusys_opt( 'email' ), "Website enquiry: $topic", $body, $email ? array( 'Reply-To: ' . $email ) : array() );
	$done( $id || $sent ? 'sent' : 'failed' );
}
add_action( 'admin_post_blusys_enquiry', 'blusys_handle_enquiry' );
add_action( 'admin_post_nopriv_blusys_enquiry', 'blusys_handle_enquiry' );
