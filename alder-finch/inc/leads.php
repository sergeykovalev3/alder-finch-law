<?php
/**
 * Lead capture: stores every contact-form submission as a private "Lead" in the admin
 * (so nothing is lost if e-mail delivery fails) and sends a notification e-mail.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'af_lead', array(
		'labels'              => array(
			'name'          => 'Leads',
			'singular_name' => 'Lead',
			'menu_name'     => 'Leads',
			'all_items'     => 'All leads',
			'edit_item'     => 'Lead details',
			'search_items'  => 'Search leads',
			'not_found'     => 'No leads yet.',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'menu_icon'           => 'dashicons-email-alt',
		'menu_position'       => 25,
		'supports'            => array( 'title' ),
		'capability_type'     => 'post',
		'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'        => true,
		'exclude_from_search' => true,
	) );
} );

/* ---- Status + details meta box ---- */
add_action( 'add_meta_boxes_af_lead', function () {
	add_meta_box( 'af_lead_details', 'Request details', 'af_lead_details_box', 'af_lead', 'normal', 'high' );
} );

function af_lead_details_box( $post ) {
	$f = function ( $k ) use ( $post ) { return (string) get_post_meta( $post->ID, $k, true ); };
	wp_nonce_field( 'af_lead_status', 'af_lead_status_nonce' );
	$status = $f( '_af_status' ) ? $f( '_af_status' ) : 'new';
	echo '<table class="form-table"><tbody>';
	printf( '<tr><th>Name</th><td>%s</td></tr>', esc_html( $f( '_af_name' ) ) );
	printf( '<tr><th>Email</th><td><a href="mailto:%1$s">%1$s</a></td></tr>', esc_attr( $f( '_af_email' ) ) );
	printf( '<tr><th>Phone</th><td>%s</td></tr>', esc_html( $f( '_af_phone' ) ? $f( '_af_phone' ) : '-' ) );
	printf( '<tr><th>Message</th><td>%s</td></tr>', nl2br( esc_html( $f( '_af_message' ) ) ) );
	printf( '<tr><th>Received</th><td>%s</td></tr>', esc_html( get_the_date( 'F j, Y g:i a', $post ) ) );
	echo '<tr><th><label for="af_status">Status</label></th><td><select name="af_status" id="af_status">';
	foreach ( array( 'new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed' ) as $k => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $status, $k, false ), esc_html( $label ) );
	}
	echo '</select></td></tr></tbody></table>';
}

add_action( 'save_post_af_lead', function ( $post_id ) {
	if ( ! isset( $_POST['af_lead_status_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['af_lead_status_nonce'] ) ), 'af_lead_status' ) ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$status = isset( $_POST['af_status'] ) ? sanitize_key( wp_unslash( $_POST['af_status'] ) ) : 'new';
	if ( in_array( $status, array( 'new', 'contacted', 'closed' ), true ) ) {
		update_post_meta( $post_id, '_af_status', $status );
	}
} );

/* ---- List table columns ---- */
add_filter( 'manage_af_lead_posts_columns', function () {
	return array(
		'cb'      => '<input type="checkbox">',
		'title'   => 'Lead',
		'af_mail' => 'Email',
		'af_tel'  => 'Phone',
		'af_msg'  => 'Message',
		'af_stat' => 'Status',
		'date'    => 'Received',
	);
} );
add_action( 'manage_af_lead_posts_custom_column', function ( $col, $id ) {
	if ( 'af_mail' === $col ) { echo esc_html( get_post_meta( $id, '_af_email', true ) ); }
	if ( 'af_tel' === $col ) { echo esc_html( get_post_meta( $id, '_af_phone', true ) ); }
	if ( 'af_msg' === $col ) { echo esc_html( wp_trim_words( (string) get_post_meta( $id, '_af_message', true ), 11, '…' ) ); }
	if ( 'af_stat' === $col ) {
		$s = get_post_meta( $id, '_af_status', true ); $s = $s ? $s : 'new';
		$colors = array( 'new' => '#b32d2e', 'contacted' => '#996800', 'closed' => '#1d6b3a' );
		printf( '<strong style="color:%s">%s</strong>', esc_attr( $colors[ $s ] ), esc_html( ucfirst( $s ) ) );
	}
}, 10, 2 );

/* New-lead bubble in the admin menu. */
add_action( 'admin_menu', function () {
	global $menu;
	$q = new WP_Query( array( 'post_type' => 'af_lead', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => false,
		'meta_query' => array( array( 'key' => '_af_status', 'value' => 'new' ) ) ) );
	if ( $q->found_posts && is_array( $menu ) ) {
		foreach ( $menu as $i => $item ) {
			if ( isset( $item[2] ) && 'edit.php?post_type=af_lead' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod">' . (int) $q->found_posts . '</span>';
			}
		}
	}
}, 99 );

/* ---- Create a lead from the front-end form ---- */
function af_create_lead( $name, $email, $phone, $message ) {
	$id = wp_insert_post( array(
		'post_type'   => 'af_lead',
		'post_status' => 'publish',
		'post_title'  => $name . ' - ' . wp_date( 'M j, Y' ),
	) );
	if ( ! $id || is_wp_error( $id ) ) { return 0; }
	update_post_meta( $id, '_af_name', $name );
	update_post_meta( $id, '_af_email', $email );
	update_post_meta( $id, '_af_phone', $phone );
	update_post_meta( $id, '_af_message', $message );
	update_post_meta( $id, '_af_status', 'new' );
	return (int) $id;
}
