<?php
/**
 * The per-model usage report says when token counts are incomplete.
 *
 * Runs the real command against the real usage store, with synthetic records and WP-CLI stubs.
 *
 * Run: php tests/test_feature_858e3bdbf7f2.php
 *
 * @package AI_Chat_Bedrock
 */

// phpcs:disable

namespace WP_CLI\Utils {
	function format_items( $format, $items, $fields ) {
		$GLOBALS['aicfab_stdout'][] = 'TABLE';
	}
}

namespace {
	define( 'ABSPATH', __DIR__ . '/' );
	define( 'DAY_IN_SECONDS', 86400 );

	$GLOBALS['aicfab_options'] = array();
	$GLOBALS['aicfab_stdout']  = array();

	function get_option( $name, $default_value = false ) {
		return array_key_exists( $name, $GLOBALS['aicfab_options'] ) ? $GLOBALS['aicfab_options'][ $name ] : $default_value;
	}
	function update_option( $name, $value, $autoload = null ) {
		$GLOBALS['aicfab_options'][ $name ] = $value;
		return true;
	}
	function delete_option( $name ) {
		unset( $GLOBALS['aicfab_options'][ $name ] );
		return true;
	}
	function absint( $value ) {
		return abs( (int) $value );
	}
	function apply_filters( $hook, $value ) {
		return $value;
	}

	class WP_CLI {
		public static function log( $message = '' ) {
			$GLOBALS['aicfab_stdout'][] = (string) $message;
		}
		public static function line( $message = '' ) {
			$GLOBALS['aicfab_stdout'][] = (string) $message;
		}
		public static function error( $message = '' ) {
			throw new RuntimeException( (string) $message );
		}
	}

	require_once __DIR__ . '/../includes/class-ai-chat-bedrock-usage.php';
	require_once __DIR__ . '/../includes/class-ai-chat-bedrock-cli.php';

	$failures = array();
	function check_by_model( $condition, $message ) {
		global $failures;
		if ( ! $condition ) {
			$failures[] = $message;
		}
	}

	function run_usage( $flags ) {
		$GLOBALS['aicfab_stdout'] = array();
		$cli                      = new AI_Chat_Bedrock_CLI();
		$cli->usage( array(), $flags );
		return $GLOBALS['aicfab_stdout'];
	}

	function day_ago( $offset ) {
		return gmdate( 'Y-m-d', time() - ( $offset * DAY_IN_SECONDS ) );
	}

	function day_entry( $requests, $unknown = null ) {
		$entry = array(
			'requests'      => $requests,
			'input_tokens'  => 10,
			'output_tokens' => 5,
			'models'        => array(
				'amazon.nova-lite-v1:0' => array(
					'requests'      => $requests,
					'input_tokens'  => 10,
					'output_tokens' => 5,
				),
			),
		);
		if ( null !== $unknown ) {
			$entry['usage_unknown_requests'] = $unknown;
		}
		return $entry;
	}

	function seed_days( $entries ) {
		$GLOBALS['aicfab_options'][ AI_Chat_Bedrock_Usage::OPTION ] = $entries;
	}

	function unknown_line( $count ) {
		$noun = 1 === $count ? '1 request' : $count . ' requests';
		return 'Token usage unknown for ' . $noun . ' in this window. This is not recorded per model, so the token counts above are a lower bound.';
	}

	$by_model = array( 'by-model' => true );
	$model    = 'amazon.nova-lite-v1:0';

	// One request without an output count.
	AI_Chat_Bedrock_Usage::reset();
	AI_Chat_Bedrock_Usage::record( array( 'input_tokens' => 10, 'output_tokens' => 5 ), $model );
	AI_Chat_Bedrock_Usage::record( array( 'input_tokens' => 10 ), $model );
	$out = run_usage( $by_model );
	check_by_model( array( 'TABLE', unknown_line( 1 ) ) === $out, 'One unknown request gives the table and then the singular line: ' . implode( ' | ', $out ) );

	// Two, one of them without an input count.
	AI_Chat_Bedrock_Usage::record( array( 'output_tokens' => 5 ), $model );
	$out = run_usage( $by_model );
	check_by_model( array( 'TABLE', unknown_line( 2 ) ) === $out, 'Two unknown requests give the plural line: ' . implode( ' | ', $out ) );

	// The per-day mode keeps its own wording and position.
	$out = run_usage( array() );
	check_by_model(
		isset( $out[2] ) && 'Token usage unknown for 2 requests in this window: Bedrock did not report complete token counts for them, so the token totals above are a lower bound.' === $out[2],
		'The per-day line is unchanged and follows Total.'
	);
	check_by_model( false === strpos( implode( "\n", $out ), 'not recorded per model' ), 'The per-day mode does not print the per-model line.' );

	// Only days inside the window count.
	seed_days(
		array(
			day_ago( 0 )  => day_entry( 3, 1 ),
			day_ago( 6 )  => day_entry( 3, 2 ),
			day_ago( 10 ) => day_entry( 5, 4 ),
		)
	);
	check_by_model( array( 'TABLE', unknown_line( 3 ) ) === run_usage( $by_model ), 'The default window leaves out older unknown requests.' );
	check_by_model( array( 'TABLE', unknown_line( 1 ) ) === run_usage( array( 'by-model' => true, 'days' => '1' ) ), '--days=1 counts today only.' );
	check_by_model( array( 'TABLE', unknown_line( 7 ) ) === run_usage( array( 'by-model' => true, 'days' => '30' ) ), '--days=30 counts all three days.' );

	// Fully reported, including a day stored without the counter.
	seed_days( array( day_ago( 1 ) => day_entry( 3 ) ) );
	AI_Chat_Bedrock_Usage::record( array( 'input_tokens' => 0, 'output_tokens' => 0 ), $model );
	check_by_model( array( 'TABLE' ) === run_usage( $by_model ), 'Fully reported usage prints no line, and a reported zero is known.' );

	// Damaged counters.
	foreach ( array( -4, 'broken', array( 2 ) ) as $bad ) {
		seed_days( array( day_ago( 0 ) => day_entry( 2, $bad ) ) );
		check_by_model( array( 'TABLE' ) === run_usage( $by_model ), 'A damaged counter prints no line: ' . var_export( $bad, true ) );
	}
	seed_days( array( day_ago( 0 ) => day_entry( 2, 9 ) ) );
	check_by_model( array( 'TABLE', unknown_line( 2 ) ) === run_usage( $by_model ), 'The count is capped at the request total.' );

	// No per-model rows: no token counts are shown, so nothing to qualify.
	AI_Chat_Bedrock_Usage::reset();
	AI_Chat_Bedrock_Usage::record( array(), '' );
	check_by_model( array( 'No usage recorded.' ) === run_usage( $by_model ), 'Without per-model rows only the empty message is printed.' );

	if ( $failures ) {
		fwrite( STDERR, "FAILED\n- " . implode( "\n- ", $failures ) . "\n" );
		exit( 1 );
	}
	echo "OK: per-model unknown usage checks passed\n";
}
