<?php
/**
 * The Test chat page says whether the saved settings let answers list sources.
 *
 * @package AI_Chat_Bedrock
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.PHP.DevelopmentFunctions, Squiz.Commenting, Generic.Commenting, WordPress.NamingConventions.PrefixAllGlobals

define( 'ABSPATH', __DIR__ );

$aicfab_option   = array();
$aicfab_effects  = array();
$aicfab_failures = array();

function get_option( $name, $fallback = false ) {
	global $aicfab_option;
	return 'ai_chat_bedrock_settings' === $name ? $aicfab_option : $fallback;
}
function update_option() {
	global $aicfab_effects;
	$aicfab_effects[] = 'update_option';
}
function add_option() {
	global $aicfab_effects;
	$aicfab_effects[] = 'add_option';
}
function delete_option() {
	global $aicfab_effects;
	$aicfab_effects[] = 'delete_option';
}
function wp_remote_request() {
	global $aicfab_effects;
	$aicfab_effects[] = 'request';
}
function wp_remote_post() {
	global $aicfab_effects;
	$aicfab_effects[] = 'post';
}
function wp_remote_get() {
	global $aicfab_effects;
	$aicfab_effects[] = 'get';
}
function __( $text, $domain = null ) { return $text; }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return esc_html( $text ); }
function esc_url( $url ) { return esc_html( $url ); }
function esc_html_e( $text, $domain = null ) { echo esc_html( $text ); }
function absint( $value ) { return abs( (int) $value ); }
function admin_url( $path = '' ) { return 'https://example.test/wp-admin/' . $path; }
function get_admin_page_title() { return 'Test chat'; }
function do_shortcode( $code ) { return 0 === strpos( $code, '[ai_chat_bedrock ' ) ? '<div class="stub-chat"></div>' : ''; }

function aicfab_check( $condition, $message ) {
	global $aicfab_failures;
	if ( ! $condition ) {
		$aicfab_failures[] = $message;
	}
}

function aicfab_render() {
	ob_start();
	include dirname( __DIR__ ) . '/admin/partials/ai-chat-bedrock-admin-test.php';
	return ob_get_clean();
}

$none = 'No site content or knowledge base is selected';
$off  = 'Show sources is off';
$can  = 'Sources can be listed under an answer when the question matches';

$cases = array(
	'non-array option'               => array( 'broken', 'warning', $none ),
	'nothing saved'                  => array( array(), 'warning', $none ),
	'no content, sources on'         => array( array( 'show_sources' => '1' ), 'warning', $none ),
	'empty content values'           => array(
		array(
			'enable_site_context' => false,
			'knowledge_base_id'   => '',
			'show_sources'        => '1',
		),
		'warning',
		$none,
	),
	'site content, sources absent'   => array( array( 'enable_site_context' => '1' ), 'warning', $off ),
	'knowledge base, sources empty'  => array(
		array(
			'knowledge_base_id' => 'EXAMPLEKB1',
			'show_sources'      => '',
		),
		'warning',
		$off,
	),
	'site content, sources on'       => array(
		array(
			'enable_site_context' => '1',
			'show_sources'        => '1',
		),
		'info',
		$can,
	),
	'knowledge base, sources on'     => array(
		array(
			'knowledge_base_id' => 'EXAMPLEKB1',
			'show_sources'      => '1',
		),
		'info',
		$can,
	),
	// The answering code treats any non-empty value as on, and so must the notice.
	'string off counts as on'        => array(
		array(
			'enable_site_context' => 'off',
			'show_sources'        => 'off',
		),
		'info',
		$can,
	),
);

$link = 'href="' . esc_url( admin_url( 'admin.php?page=ai-chat-for-amazon-bedrock-settings&tab=knowledge' ) ) . '"';

foreach ( $cases as $name => $case ) {
	list( $aicfab_option, $type, $expected ) = $case;

	$html  = aicfab_render();
	$count = preg_match_all( '#<div class="notice notice-(warning|info) inline">(.*?)</div>#s', $html, $notices );
	aicfab_check( 1 === $count, "$name: exactly one inline notice." );
	if ( 1 === $count ) {
		$body = $notices[2][0];
		aicfab_check( $type === $notices[1][0], "$name: the notice is $type." );
		foreach ( array( $none, $off, $can ) as $status ) {
			aicfab_check( ( $status === $expected ) === ( false !== strpos( $body, $status ) ), "$name: only the matching status is shown ($status)." );
		}
		aicfab_check( false !== strpos( $body, $link ), "$name: the notice links to the knowledge tab." );
		aicfab_check( false !== strpos( $body, 'Open the Answer grounding settings</a>' ), "$name: the link names the settings." );
		aicfab_check( strpos( $html, 'same secured endpoint' ) < strpos( $html, 'class="notice ' ), "$name: the notice follows the introduction." );
		aicfab_check( strpos( $html, 'class="notice ' ) < strpos( $html, 'stub-chat' ), "$name: the notice comes before the chat." );
	}
	aicfab_check( false !== strpos( $html, 'stub-chat' ), "$name: the chat is still shown." );
	aicfab_check( false !== strpos( $html, 'Current model settings' ) && false !== strpos( $html, 'widefat striped' ), "$name: the model table is still shown." );
}

aicfab_check( array() === $aicfab_effects, 'Rendering writes no option and makes no request.' );

if ( $aicfab_failures ) {
	fwrite( STDERR, "FAILED\n- " . implode( "\n- ", $aicfab_failures ) . "\n" );
	exit( 1 );
}
echo "OK: Test chat source status checks passed\n";
