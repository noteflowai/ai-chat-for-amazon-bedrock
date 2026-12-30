<?php
/**
 * The Diagnostics knowledge base check, through the real retrieval method.
 *
 * Only WordPress functions and the HTTP response are stubbed. All identifiers are synthetic
 * and nothing leaves the machine.
 *
 * @package AI_Chat_Bedrock
 */

// phpcs:disable

define( 'ABSPATH', __DIR__ );
define( 'AI_CHAT_BEDROCK_AWS_ACCESS_KEY', 'AKIAIOSFODNN7EXAMPLE' );
define( 'AI_CHAT_BEDROCK_AWS_SECRET_KEY', 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY' );
define( 'AI_CHAT_BEDROCK_AWS_SESSION_TOKEN', 'synthetic-session-token' );

class WP_Error {
	private $code;
	private $message;
	private $data;
	public function __construct( $code = '', $message = '', $data = null ) {
		$this->code    = $code;
		$this->message = $message;
		$this->data    = $data;
	}
	public function get_error_code() {
		return $this->code;
	}
	public function get_error_message() {
		return $this->message;
	}
	public function get_error_data() {
		return $this->data;
	}
}

$GLOBALS['kb_requests'] = array();
$GLOBALS['kb_status']   = 200;
$GLOBALS['kb_body']     = '';

function get_option( $name, $default_value = false ) {
	return 'ai_chat_bedrock_settings' === $name ? array( 'aws_region' => 'us-east-1' ) : $default_value;
}
function __( $text, $domain = null ) {
	return $text;
}
function sanitize_key( $value ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $value ) );
}
function sanitize_text_field( $value ) {
	return trim( strip_tags( (string) $value ) );
}
function absint( $value ) {
	return abs( (int) $value );
}
function is_wp_error( $thing ) {
	return $thing instanceof WP_Error;
}
function wp_json_encode( $value, $flags = 0 ) {
	return json_encode( $value, $flags );
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function apply_filters( $hook, $value ) {
	return $value;
}
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
	return true;
}
function remove_filter( $hook, $callback, $priority = 10 ) {
	return true;
}
function untrailingslashit( $value ) {
	return rtrim( $value, '/' );
}
function get_transient( $key ) {
	return false;
}
function set_transient( $key, $value, $expiration = 0 ) {
	return true;
}
function delete_transient( $key ) {
	return true;
}
function wp_safe_remote_post( $url, $args = array() ) {
	$GLOBALS['kb_requests'][] = $url;
	return array(
		'code' => $GLOBALS['kb_status'],
		'body' => $GLOBALS['kb_body'],
	);
}
function wp_safe_remote_get( $url, $args = array() ) {
	return new WP_Error( 'unexpected', 'No GET request is expected.' );
}
function wp_remote_retrieve_response_code( $response ) {
	return $response['code'];
}
function wp_remote_retrieve_body( $response ) {
	return $response['body'];
}
function wp_remote_retrieve_header( $response, $header ) {
	return '';
}

$includes = dirname( __DIR__ ) . '/includes/';
require $includes . 'class-ai-chat-bedrock-security.php';
require $includes . 'class-ai-chat-bedrock-aws-credentials.php';
require $includes . 'class-ai-chat-bedrock-event-stream.php';
require $includes . 'class-ai-chat-bedrock-aws.php';
require $includes . 'class-ai-chat-bedrock-diagnostics.php';

$failures = array();
function kb_expect( $condition, $message ) {
	global $failures;
	if ( ! $condition ) {
		$failures[] = $message;
	}
}

function kb_check( $id, $body = '', $status = 200 ) {
	$GLOBALS['kb_requests'] = array();
	$GLOBALS['kb_status']   = $status;
	$GLOBALS['kb_body']     = $body;

	$method = new ReflectionMethod( 'AI_Chat_Bedrock_Diagnostics', 'check_knowledge_base' );
	if ( PHP_VERSION_ID < 80100 ) {
		$method->setAccessible( true );
	}
	$result = $method->invoke( new AI_Chat_Bedrock_Diagnostics(), array( 'knowledge_base_id' => $id ) );

	foreach ( array( 'SYNTHKB123', AI_CHAT_BEDROCK_AWS_ACCESS_KEY, AI_CHAT_BEDROCK_AWS_SECRET_KEY, AI_CHAT_BEDROCK_AWS_SESSION_TOKEN ) as $private ) {
		kb_expect( false === strpos( $result['message'], $private ), 'A result message exposed an identifier or credential.' );
	}
	return $result;
}

$no_passages = array(
	'empty list'      => '{"retrievalResults":[]}',
	'blank text'      => '{"retrievalResults":[{"content":{"text":"  \n "}}]}',
	'no text content' => '{"retrievalResults":[{"content":{"type":"IMAGE"}}]}',
);
foreach ( $no_passages as $name => $body ) {
	$result = kb_check( 'SYNTHKB123', $body );
	kb_expect( 'warn' === $result['status'], $name . ': expected a warning, got ' . $result['status'] );
	kb_expect( false !== strpos( $result['message'], 'data source' ), $name . ': the warning should name the data source.' );
	kb_expect( false !== strpos( $result['message'], 'synced' ), $name . ': the warning should mention syncing.' );
	kb_expect( 1 === count( $GLOBALS['kb_requests'] ), $name . ': expected exactly one request.' );
}

$result = kb_check( 'SYNTHKB123', '{"retrievalResults":[{"content":{"text":""}},{"content":{"text":"Synthetic passage."}}]}' );
kb_expect( 'pass' === $result['status'], 'A text passage should pass.' );
kb_expect( 'The knowledge base answered a test query.' === $result['message'], 'The pass message should be unchanged.' );
kb_expect( 1 === count( $GLOBALS['kb_requests'] ), 'A pass should make exactly one request.' );

$invalid = array(
	'empty object'   => '{}',
	'string results' => '{"retrievalResults":"none"}',
	'null results'   => '{"retrievalResults":null}',
	'not JSON'       => 'not json',
);
foreach ( $invalid as $name => $body ) {
	$result = kb_check( 'SYNTHKB123', $body );
	kb_expect( 'fail' === $result['status'], $name . ': expected a failure, got ' . $result['status'] );
	kb_expect( false !== strpos( $result['message'], 'invalid response' ), $name . ': expected the invalid response reason.' );
	kb_expect( false === strpos( $result['message'], 'no text passages' ), $name . ': must not report missing passages.' );
}

$result = kb_check( 'SYNTHKB123', '{"retrievalResults":[]}', 403 );
kb_expect( 'fail' === $result['status'], 'A non-2xx status should fail.' );
kb_expect( false !== strpos( $result['message'], 'HTTP 403' ), 'The failure should name the HTTP status.' );

$result = kb_check( '' );
kb_expect( 'off' === $result['status'], 'A missing ID should be off.' );
kb_expect( array() === $GLOBALS['kb_requests'], 'A missing ID should make no request.' );

$result = kb_check( 'bad id' );
kb_expect( 'fail' === $result['status'], 'A malformed ID should fail.' );
kb_expect( array() === $GLOBALS['kb_requests'], 'A malformed ID should make no request.' );

if ( $failures ) {
	fwrite( STDERR, implode( PHP_EOL, $failures ) . PHP_EOL );
	exit( 1 );
}
echo 'Knowledge base diagnostic checks passed.' . PHP_EOL;
