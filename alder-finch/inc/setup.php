<?php
/**
 * One-click demo setup on theme activation:
 * creates pages, assigns templates, sets static front page, builds menus, seeds sample posts.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_switch_theme', 'af_setup_demo' );

function af_setup_demo() {
	if ( get_option( 'af_demo_installed' ) ) { return; }

	$pages = array(
		'home'                => array( 'Home', '', '' ),
		'estate-planning'     => array( 'Estate Planning', 'template-estate-planning.php', 'Wills, trusts, powers of attorney, probate and guardianships for Iowa families.' ),
		'other-legal-matters' => array( 'Other Legal Matters', 'template-general-services.php', 'Name changes, contracts, business formation and select civil matters in Iowa.' ),
		'blog'                => array( 'Blog', '', '' ),
		'contact'             => array( 'Contact', 'template-contact.php', '' ),
	);

	$ids = array();
	foreach ( $pages as $slug => $def ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) { $ids[ $slug ] = $existing->ID; continue; }
		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $def[0],
			'post_name'    => $slug,
			'post_excerpt' => $def[2],
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			if ( $def[1] ) { update_post_meta( $id, '_wp_page_template', $def[1] ); }
			$ids[ $slug ] = $id;
		}
	}

	if ( isset( $ids['home'], $ids['blog'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['blog'] );
	}

	// Menus.
	$menu_name = 'Primary';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		$order   = array( 'home', 'estate-planning', 'other-legal-matters', 'blog', 'contact' );
		foreach ( $order as $i => $slug ) {
			if ( empty( $ids[ $slug ] ) ) { continue; }
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => get_the_title( $ids[ $slug ] ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $ids[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $i + 1,
			) );
		}
		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'blogdescription', 'Estate planning & probate attorneys in Des Moines, Iowa' );

	af_seed_posts();
	update_option( 'af_demo_installed', 1 );
	flush_rewrite_rules();
}

define( 'AF_SEED_VERSION', 4 );

/** Re-run content seeding on existing installs when the bundled demo content changes. */
add_action( 'init', function () {
	if ( (int) get_option( 'af_seed_version', 0 ) < AF_SEED_VERSION && get_option( 'af_demo_installed' ) ) {
		af_seed_posts();
	}
}, 20 );

function af_seed_posts() {
	require_once get_theme_file_path( 'inc/seed-posts.php' );

	// Remove WordPress' default sample post.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'Hello world!' === $hello->post_title ) {
		wp_delete_post( $hello->ID, true );
	}

	foreach ( af_seed_post_data() as $p ) {
		$ts       = strtotime( '-' . (int) $p['days'] . ' days 10:30' );
		global $wpdb;
		$existing_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status != 'trash' AND post_title = %s LIMIT 1", $p['title'] ) );
		$args     = array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $p['title'],
			'post_excerpt'  => $p['excerpt'],
			'post_content'  => $p['content'],
			'post_date'     => wp_date( 'Y-m-d H:i:s', $ts ),
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $ts ),
		);
		if ( $existing_id ) { $args['ID'] = $existing_id; }
		$id = wp_insert_post( $args );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_af_image', $p['image'] );
		}
	}
	af_seed_privacy_page();
	update_option( 'af_seed_version', AF_SEED_VERSION );
}

/** Creates/updates the Privacy Policy page and registers it as WordPress' privacy page. */
function af_seed_privacy_page() {
	require_once get_theme_file_path( 'inc/seed-privacy.php' );
	$page = get_page_by_path( 'privacy-policy' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Privacy Policy',
		'post_name'    => 'privacy-policy',
		'post_content' => af_privacy_policy_html(),
	);
	if ( $page ) { $args['ID'] = $page->ID; }
	$id = wp_insert_post( $args );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'wp_page_for_privacy_policy', $id ); }
}

/** Estimated reading time, in minutes. */
function af_reading_time( $post_id = null ) {
	$text = wp_strip_all_tags( get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) );
	return max( 1, (int) ceil( str_word_count( $text ) / 200 ) );
}

/** Thumbnail helper: real featured image, else the bundled demo image. */
function af_post_image( $post_id = null, $size = 'af-card' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy' ) );
	}
	$file = get_post_meta( $post_id, '_af_image', true );
	if ( ! $file ) { $file = 'blog-will-vs-trust.jpg'; }
	return '<img src="' . af_img( $file ) . '" alt="" loading="lazy" width="800" height="500">';
}
