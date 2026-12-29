<?php
/**
 * A guardrail permission denial is a missing permission, not an invalid guardrail.
 *
 * The denial bodies are synthetic, in the standard AWS IAM message format.
 *
 * Run: php tests/test_feature_5c2faf5bfe7c.php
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

function get_option( $name, $fallback = false ) {
	return $fallback;
}

function wp_json_encode( $value, $flags = 0 ) {
	return json_encode( $value, $flags );
}

function apply_filters( $hook, $value ) {
	return $value;
}

require_once __DIR__ . '/../includes/class-ai-chat-bedrock-iam-policy.php';
require_once __DIR__ . '/../includes/class-ai-chat-bedrock-images.php';
require_once __DIR__ . '/../includes/class-ai-chat-bedrock-retrieval.php';
require_once __DIR__ . '/../includes/class-ai-chat-bedrock-speech.php';
require_once __DIR__ . '/../includes/class-ai-chat-bedrock-bedrock-errors.php';
require_once __DIR__ . '/../includes/class-ai-chat-bedrock-translation.php';

$failures = array();
function check_guardrail_case( $condition, $message ) {
	global $failures;
	if ( ! $condition ) {
		$failures[] = $message;
	}
}

$denial = json_encode(
	array(
		'Message' => 'User: arn:aws:sts::123456789012:assumed-role/example/session is not authorized to perform: bedrock:ApplyGuardrail on resource: arn:aws:bedrock:us-east-1:123456789012:guardrail/example',
	)
);

$result = AI_Chat_Bedrock_Bedrock_Errors::explain( 403, $denial, 'a-model', 'us-east-1' );
check_guardrail_case( 'iam_denied' === $result['kind'], 'a guardrail permission denial is iam_denied, got ' . $result['kind'] );
check_guardrail_case( false !== strpos( $result['message'], 'bedrock:ApplyGuardrail' ), 'the refused action is named' );
check_guardrail_case( false === strpos( $result['message'], 'guardrail ID' ), 'the operator is not sent to check the guardrail ID and version' );
check_guardrail_case( false === strpos( $result['message'], 'assumed-role' ), 'the identity ARN is not echoed' );

$result = AI_Chat_Bedrock_Bedrock_Errors::explain( 403, $denial, 'a-model', 'us-east-1', array( 'source' => 'instance_role' ) );
check_guardrail_case( 'iam_denied' === $result['kind'], 'the denial is iam_denied with a known credential source' );
check_guardrail_case( false !== strpos( $result['message'], 'bedrock:ApplyGuardrail' ), 'the refused action is named beside the source' );
check_guardrail_case( false !== strpos( $result['message'], 'instance IAM role' ), 'the refused identity source is named' );

foreach ( array(
	'The provided guardrail identifier is invalid.',
	'The guardrail identifier or version provided in the request does not exist.',
) as $detail ) {
	$result = AI_Chat_Bedrock_Bedrock_Errors::explain( 400, json_encode( array( 'message' => $detail ) ), 'a-model', 'us-east-1' );
	check_guardrail_case( 'guardrail_invalid' === $result['kind'], 'an invalid guardrail stays guardrail_invalid, got ' . $result['kind'] );
}

$marketplace = json_encode(
	array(
		'message' => 'Model access is denied due to IAM user or service role is not authorized to perform the required AWS Marketplace actions (aws-marketplace:ViewSubscriptions, aws-marketplace:Subscribe) to enable access to this model.',
	)
);
$result      = AI_Chat_Bedrock_Bedrock_Errors::explain( 403, $marketplace, 'a-model', 'us-east-1' );
check_guardrail_case( 'marketplace_first_use' === $result['kind'], 'a Marketplace denial is unchanged, got ' . $result['kind'] );

// The advice says the generated policy includes the refused action, so it has to.
$options = array(
	'aws_region'   => 'us-east-1',
	'model_id'     => 'amazon.nova-lite-v1:0',
	'guardrail_id' => 'abc123example',
);
$policy  = json_encode( AI_Chat_Bedrock_Iam_Policy::for_site( $options, '123456789012' ) );
check_guardrail_case( false !== strpos( $policy, 'bedrock:ApplyGuardrail' ), 'the generated policy includes bedrock:ApplyGuardrail for a configured guardrail' );

if ( $failures ) {
	fwrite( STDERR, "FAILED\n- " . implode( "\n- ", $failures ) . "\n" );
	exit( 1 );
}
echo "OK: guardrail permission denial checks passed\n";
