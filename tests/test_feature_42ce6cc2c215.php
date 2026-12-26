<?php
/**
 * Acceptance test: an HTTP 408 from Amazon Bedrock gets retry advice, not the permissions hint.
 *
 * The 408 bodies below are SYNTHETIC. No real 408 payload has been captured in this repository.
 *
 * Run: php tests/test_feature_42ce6cc2c215.php
 *
 * @package AI_Chat_Bedrock
 */

define( 'ABSPATH', __DIR__ . '/' );

function __( $text, $domain = null ) {
	return $text;
}

function _x( $text, $context, $domain = null ) {
	return $text;
}

class AI_Chat_Bedrock_Iam_Policy {
	public static function is_inference_profile( $model_id ) {
		foreach ( array( 'us.', 'eu.', 'apac.', 'apne.', 'global.' ) as $prefix ) {
			if ( 0 === strpos( (string) $model_id, $prefix ) ) {
				return true;
			}
		}
		return false;
	}
}

require_once __DIR__ . '/../includes/class-ai-chat-bedrock-bedrock-errors.php';
require_once __DIR__ . '/../includes/class-ai-chat-bedrock-translation.php';

$failures = array();
function check_timeout( $condition, $message ) {
	global $failures;
	if ( ! $condition ) {
		$failures[] = $message;
	}
}

// --- A 408 with a synthetic JSON body ----------------------------------------

$result = AI_Chat_Bedrock_Bedrock_Errors::explain( 408, '{"message":"Request timed out."}', 'amazon.nova-lite-v1:0', 'us-east-1' );
check_timeout( 'request_timeout' === $result['kind'], 'a 408 is classified as a timeout, got ' . $result['kind'] );
check_timeout( false !== strpos( $result['message'], 'Retry' ), 'the advice is to retry, got: ' . $result['message'] );
foreach ( array( 'IAM', 'permission', 'policy', 'model' ) as $word ) {
	check_timeout( false === stripos( $result['message'], $word ), 'the timeout advice does not mention ' . $word . ': ' . $result['message'] );
}
check_timeout( ! array_key_exists( 'model_hint', $result ), 'a timeout suggests no model' );
check_timeout( false === strpos( $result['message'], 'nova' ), 'the model ID is not echoed' );

// Credentials do not cause a timeout, so no credential source is named.
$with_source = AI_Chat_Bedrock_Bedrock_Errors::explain( 408, '{}', '', 'us-east-1', array( 'source' => 'environment', 'temporary' => true ) );
check_timeout( 'request_timeout' === $with_source['kind'], 'a 408 with known credentials is still a timeout' );
check_timeout( $with_source['message'] === $result['message'], 'the credential source does not change the timeout advice' );

// --- Bodies that say nothing ------------------------------------------------

$empty    = AI_Chat_Bedrock_Bedrock_Errors::explain( 408, '' );
$not_json = AI_Chat_Bedrock_Bedrock_Errors::explain( '408', 'not json' );
$no_key   = AI_Chat_Bedrock_Bedrock_Errors::explain( 408, '{"error":"x"}', '', '' );
check_timeout( 'request_timeout' === $empty['kind'], 'a 408 with an empty body is a timeout, got ' . $empty['kind'] );
check_timeout( 'request_timeout' === $not_json['kind'], 'a string 408 with a non-JSON body is a timeout, got ' . $not_json['kind'] );
check_timeout( 'request_timeout' === $no_key['kind'], 'a 408 with no message key is a timeout, got ' . $no_key['kind'] );
check_timeout( $empty['message'] === $result['message'] && $not_json['message'] === $result['message'], 'every bare 408 gets the same advice' );

// --- Body rules keep their precedence ---------------------------------------

check_timeout(
	'guardrail_invalid' === AI_Chat_Bedrock_Bedrock_Errors::explain( 408, '{"message":"The provided guardrail identifier is invalid."}', '', 'us-east-1' )['kind'],
	'a 408 naming an invalid guardrail is still a guardrail problem'
);
check_timeout(
	'iam_denied' === AI_Chat_Bedrock_Bedrock_Errors::explain( 408, '{"message":"User: arn:aws:iam::111122223333:user/site is not authorized to perform: bedrock:InvokeModel on resource: x"}', '', 'us-east-1' )['kind'],
	'a 408 with an IAM denial body is still an IAM denial'
);
// The action name bedrock:ApplyGuardrail contains the word guardrail, so the guardrail body
// rule matches it first. That precedence comes from before this fix and is kept.
check_timeout(
	'guardrail_invalid' === AI_Chat_Bedrock_Bedrock_Errors::explain( 408, '{"message":"User: arn:aws:iam::111122223333:user/site is not authorized to perform: bedrock:ApplyGuardrail on resource: x"}', '', 'us-east-1' )['kind'],
	'the guardrail body rule still comes before the IAM denial rule'
);

// --- Other statuses are unchanged -------------------------------------------

check_timeout( 'forbidden' === AI_Chat_Bedrock_Bedrock_Errors::explain( 403, '{}', '', '' )['kind'], 'a bare 403 is still forbidden' );
check_timeout( 'throttled' === AI_Chat_Bedrock_Bedrock_Errors::explain( 429, '{}', '', '' )['kind'], 'a 429 is still throttled' );
check_timeout( 'service_error' === AI_Chat_Bedrock_Bedrock_Errors::explain( 500, '{}', '', '' )['kind'], 'a 500 is still a service error' );
check_timeout( 'unknown' === AI_Chat_Bedrock_Bedrock_Errors::explain( 418, '{}', '', '' )['kind'], 'a 418 is still unknown' );

// --- Release metadata ---------------------------------------------------------

$main   = (string) file_get_contents( __DIR__ . '/../ai-chat-for-amazon-bedrock.php' );
$readme = (string) file_get_contents( __DIR__ . '/../readme.txt' );
check_timeout( false !== strpos( $main, ' * Version: 1.74.4' ), 'the plugin header reads 1.74.4' );
check_timeout( false !== strpos( $main, "define( 'AI_CHAT_BEDROCK_VERSION', '1.74.4' );" ), 'the version constant reads 1.74.4' );
check_timeout( false !== strpos( $readme, 'Stable tag: 1.74.4' ), 'the readme stable tag reads 1.74.4' );
check_timeout( 2 <= substr_count( $readme, '= 1.74.4 =' ), 'the readme has a 1.74.4 changelog entry and upgrade notice' );

if ( $failures ) {
	fwrite( STDERR, "FAILED\n- " . implode( "\n- ", $failures ) . "\n" );
	exit( 1 );
}
echo "OK: HTTP 408 timeout advice checks passed\n";
