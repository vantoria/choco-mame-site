<?php
/**
 * Site guard: limits wrong-password attempts on the WordPress login.
 *
 * After 5 failed logins from one address, that address is refused for
 * 15 minutes (each further try restarts the 15 minutes). The addresses in
 * INSTALL_ALLOW_IPS (office, home; see docker-compose.yml) are never locked.
 * XML-RPC logins, an old route bots use to guess passwords, are switched off.
 *
 * This file is copied into wp-content/mu-plugins on every start, so it is
 * always on and cannot be switched off from the admin by accident.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SITE_GUARD_MAX', 5 );
define( 'SITE_GUARD_MINUTES', 15 );

function site_guard_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
}

function site_guard_key() {
	return 'site_guard_' . md5( site_guard_ip() );
}

function site_guard_trusted() {
	$list = preg_split( '/\s+/', trim( (string) getenv( 'INSTALL_ALLOW_IPS' ) ) );
	return in_array( site_guard_ip(), $list, true );
}

// Runs after WordPress has checked the password, so it has the last word.
add_filter(
	'authenticate',
	function ( $user ) {
		if ( ! site_guard_trusted() && (int) get_transient( site_guard_key() ) >= SITE_GUARD_MAX ) {
			return new WP_Error(
				'site_guard_locked',
				sprintf( 'Too many failed logins from %s. Try again in %d minutes.', esc_html( site_guard_ip() ), SITE_GUARD_MINUTES )
			);
		}
		return $user;
	},
	100
);

add_action(
	'wp_login_failed',
	function () {
		if ( site_guard_trusted() ) {
			return;
		}
		set_transient( site_guard_key(), (int) get_transient( site_guard_key() ) + 1, SITE_GUARD_MINUTES * MINUTE_IN_SECONDS );
	}
);

add_filter( 'xmlrpc_enabled', '__return_false' );
