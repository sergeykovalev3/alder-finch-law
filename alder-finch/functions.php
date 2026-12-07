<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

require_once get_theme_file_path( 'inc/firm.php' );
require_once get_theme_file_path( 'inc/setup.php' );
require_once get_theme_file_path( 'inc/leads.php' );

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'alder-finch', get_theme_file_path( 'languages' ) );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'af-card', 800, 500, true );
	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'alder-finch' ),
		'footer'  => __( 'Footer menu', 'alder-finch' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'af-style', get_stylesheet_uri(), array(), filemtime( get_theme_file_path( 'style.css' ) ) );
	wp_enqueue_script( 'af-main', get_theme_file_uri( 'assets/js/main.js' ), array(), filemtime( get_theme_file_path( 'assets/js/main.js' ) ), true );
} );

/** Preload the two critical font files. */
add_action( 'wp_head', function () {
	foreach ( array( 'inter-latin-var.woff2', 'playfair-display-latin-var.woff2' ) as $font ) {
		printf( "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>
", esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) ) );
	}
}, 1 );

/** Meta descriptions per page. */
function af_meta_description() {
	$map = array(
		'home'                => 'Des Moines estate planning and probate attorneys. Wills, trusts, powers of attorney, guardianships and general legal services for Iowa families. Free consultation.',
		'estate-planning'     => 'Wills, trusts, powers of attorney, probate administration and guardianships in Des Moines, Iowa. Clear fixed fees and a free first consultation.',
		'other-legal-matters' => 'Name changes, contract review, small business formation and select civil matters for Iowa residents. Fixed-fee quotes and virtual consultations.',
		'blog'                => 'Practical articles on estate planning, probate and everyday legal topics, written for Iowa families and small business owners.',
		'contact'             => 'Request a free consultation with our Des Moines law office. Call, email or send a message and we will reply within one business day.',
		'privacy-policy'      => 'How Alder & Finch Law collects, uses and protects the information you share through this website.',
	);
	if ( is_front_page() ) { return $map['home']; }
	if ( is_singular( 'post' ) && has_excerpt() ) { return wp_strip_all_tags( get_the_excerpt() ); }
	if ( is_home() ) { return $map['blog']; }
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $map[ $slug ] ) ) { return $map[ $slug ]; }
	}
	return get_bloginfo( 'description' );
}

add_action( 'wp_head', function () {
	echo '<meta name="description" content="' . esc_attr( af_meta_description() ) . "\">
";
}, 2 );

/** Open Graph tags (social preview). */
add_action( 'wp_head', function () {
	$desc = af_meta_description();
	printf( "<meta property=\"og:type\" content=\"website\">\n<meta property=\"og:title\" content=\"%s\">\n<meta property=\"og:description\" content=\"%s\">\n<meta property=\"og:image\" content=\"%s\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n",
		esc_attr( wp_get_document_title() ), esc_attr( $desc ), esc_url( get_theme_file_uri( 'assets/images/og-image.jpg' ) ) );
}, 5 );

/** Fallback menu if none assigned. */
function af_fallback_menu() {
	$items = array(
		'Home'                => home_url( '/' ),
		'Estate Planning'     => af_page_url( 'estate-planning' ),
		'Other Legal Matters' => af_page_url( 'other-legal-matters' ),
		'Blog'                => af_page_url( 'blog' ),
		'Contact'             => af_page_url( 'contact' ),
	);
	echo '<ul>';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/** Contact form handler (no plugin needed): saves a Lead, then e-mails a notification. */
function af_handle_contact() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'contact', $back );
	$go   = function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'contact', $status, $back ) . '#contact' );
		exit;
	};

	if ( ! isset( $_POST['af_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['af_nonce'] ) ), 'af_contact' ) ) {
		$go( 'error' );
	}
	// Honeypot: bots fill the hidden field. Pretend success, store nothing.
	if ( ! empty( $_POST['af_website'] ) ) {
		$go( 'sent' );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['af_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['af_email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['af_phone'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['af_message'] ?? '' ) );

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$go( 'invalid' );
	}

	// Basic rate limit: one submission per visitor per 30 seconds.
	$key = 'af_rl_' . md5( ( $_SERVER['REMOTE_ADDR'] ?? '' ) . ( $_SERVER['HTTP_USER_AGENT'] ?? '' ) );
	if ( get_transient( $key ) ) {
		$go( 'sent' );
	}
	set_transient( $key, 1, 30 );

	$lead_id = af_create_lead( $name, $email, $phone, $message );
	if ( ! $lead_id ) {
		$go( 'error' );
	}

	$body = "New consultation request

Name: $name
Email: $email
Phone: $phone

$message

View in admin: " . admin_url( 'post.php?post=' . $lead_id . '&action=edit' ) . "
";
	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] New consultation request from %s', get_bloginfo( 'name' ), $name ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	// The lead is saved even if e-mail delivery is not configured.
	$go( 'sent' );
}
add_action( 'admin_post_nopriv_af_contact', 'af_handle_contact' );
add_action( 'admin_post_af_contact', 'af_handle_contact' );
