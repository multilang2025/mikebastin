<?php
// Run: php tests/pending-ops-expiry-test.php   (no WordPress needed)
// Guards #129: expires_at must be UTC and compared to time(), whatever the site timezone is.
define( 'ABSPATH', __DIR__ . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
require __DIR__ . '/../ai-site-assistant/includes/class-aisa-pending-ops.php';

function check( $ok, $what ) {
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $what . "\n";
	if ( ! $ok ) {
		exit( 1 );
	}
}

// A site behind UTC wrote a past expiry before the fix; the PHP zone must not matter.
foreach ( array( 'UTC', 'America/Santo_Domingo', 'Pacific/Auckland' ) as $tz ) {
	date_default_timezone_set( $tz );
	$exp = AISA_Pending_Ops::expiry_from_now();
	check( ! AISA_Pending_Ops::is_past( $exp ), "fresh op is not expired ($tz)" );
	$secs = strtotime( $exp . ' UTC' ) - time();
	check( $secs >= AISA_Pending_Ops::TTL_SECONDS - 2 && $secs <= AISA_Pending_Ops::TTL_SECONDS, "expires in the TTL ($tz)" );
	check( AISA_Pending_Ops::is_past( gmdate( 'Y-m-d H:i:s', time() - 5 ) ), "past value is expired ($tz)" );
}
check( AISA_Pending_Ops::TTL_SECONDS >= 30 * 60, 'TTL is at least 30 minutes' );
echo "all good\n";
