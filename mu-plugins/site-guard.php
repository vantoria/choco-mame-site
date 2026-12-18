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

// Cloudflare's own addresses (cloudflare.com/ips, Dec 2026).
function site_guard_cloudflare_ranges() {
	return array(
		'173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22',
		'141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20',
		'197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
		'104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
		'2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32',
		'2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
	);
}

function site_guard_in_range( $ip, $cidr ) {
	list( $net, $bits ) = explode( '/', $cidr );
	$a = @inet_pton( $ip );
	$b = @inet_pton( $net );
	if ( false === $a || false === $b || strlen( $a ) !== strlen( $b ) ) {
		return false;
	}
	$bits  = (int) $bits;
	$bytes = intdiv( $bits, 8 );
	if ( 0 !== strncmp( $a, $b, $bytes ) ) {
		return false;
	}
	$rest = $bits % 8;
	if ( 0 === $rest ) {
		return true;
	}
	$mask = 0xFF << ( 8 - $rest ) & 0xFF;
	return ( ord( $a[ $bytes ] ) & $mask ) === ( ord( $b[ $bytes ] ) & $mask );
}

// The visitor's address. When the request really comes from Cloudflare, the
// visitor is the one Cloudflare names; a visitor who skips Cloudflare cannot
// fake that, because then the sender is not a Cloudflare address.
function site_guard_ip() {
	$peer = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
		$named = trim( (string) $_SERVER['HTTP_CF_CONNECTING_IP'] );
		if ( false !== filter_var( $named, FILTER_VALIDATE_IP ) ) {
			foreach ( site_guard_cloudflare_ranges() as $range ) {
				if ( site_guard_in_range( $peer, $range ) ) {
					return $named;
				}
			}
		}
	}
	return $peer;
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
