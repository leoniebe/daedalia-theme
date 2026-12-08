<?php
/**
 * The users REST routes (inc/beveiliging.php), without WordPress: closed to guests, open to
 * whoever may see users or write posts, and /wp/v2/users/me kept for any logged-in user.
 *
 *   php tests/gebruikers.php
 *
 * @package DaedaliaThema
 */
define( 'ABSPATH', __DIR__ );
$caps = array();
$in   = false;
function current_user_can( $cap ) { return in_array( $cap, $GLOBALS['caps'], true ); }
function is_user_logged_in() { return $GLOBALS['in']; }
function add_action() {} function add_filter() {}
require dirname( __DIR__ ) . '/inc/beveiliging.php';
$routes = array( '/wp/v2/posts' => 1, '/wp/v2/users' => 1, '/wp/v2/users/(?P<id>[\d]+)' => 1, '/wp/v2/users/me' => 1 );
$cases  = array(
	array( false, array(), array( '/wp/v2/posts' ), 'guest: no user routes' ),
	array( true, array( 'read' ), array( '/wp/v2/posts', '/wp/v2/users/me' ), 'customer: only their own account' ),
	array( true, array( 'read', 'edit_posts' ), array_keys( $routes ), 'editor (redacteur): all, the block editor lists authors' ),
	array( true, array( 'list_users' ), array_keys( $routes ), 'administrator: all' ),
);
$fail = 0;
foreach ( $cases as [ $logged_in, $user_caps, $want, $label ] ) {
	$GLOBALS['in']   = $logged_in;
	$GLOBALS['caps'] = $user_caps;
	$got             = array_keys( daedalia_thema_rest_users( $routes ) );
	$ok              = $got === $want;
	$fail           += $ok ? 0 : 1;
	echo ( $ok ? 'OK   ' : 'FOUT ' ), $label, $ok ? '' : ' — ' . implode( ', ', $got ), "\n";
}
exit( $fail ? 1 : 0 );
