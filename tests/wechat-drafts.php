<?php
/**
 * Standalone tests for sending posts to a WeChat Official Account's draft box.
 *
 * Run: php tests/wechat-drafts.php
 *
 * @package AI_Chat_Bedrock
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );

// Generated protocol-shaped offline values, never account credentials.
define( 'AICFAB_APP_ID', 'wx' . str_repeat( '0', 16 ) );
define( 'AICFAB_SECRET', str_repeat( 'f', 32 ) );

$GLOBALS['aicfab_options']    = array();
$GLOBALS['aicfab_store']      = array();
$GLOBALS['aicfab_transients'] = array();
$GLOBALS['aicfab_meta']       = array();
$GLOBALS['aicfab_posts']      = array();
$GLOBALS['aicfab_http']       = array();
$GLOBALS['aicfab_replies']    = array();
$GLOBALS['aicfab_queries']    = array();
$GLOBALS['aicfab_cron']       = array();
$GLOBALS['aicfab_mail']       = array();
$GLOBALS['aicfab_caps']       = array( 'publish_posts' => true, 'edit_post' => true );

// An uploads folder with real images.
$aicfab_uploads = sys_get_temp_dir() . '/aicfab-drafts-' . getmypid();
@mkdir( $aicfab_uploads . '/2026/10', 0777, true );
$aicfab_jpeg = base64_decode( '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCAABAAEDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwDiKKKK9g8s/9k=' );
$aicfab_png = base64_decode( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=' );
file_put_contents( $aicfab_uploads . '/2026/10/robot.jpg', $aicfab_jpeg . str_repeat( 'a', 2000 ) );
file_put_contents( $aicfab_uploads . '/2026/10/arm.png', $aicfab_png . str_repeat( 'b', 3000 ) );
file_put_contents( $aicfab_uploads . '/2026/10/huge.jpg', $aicfab_jpeg . str_repeat( 'c', 1100000 ) );
file_put_contents( $aicfab_uploads . '/2026/10/huge-1024x768.jpg', $aicfab_jpeg . str_repeat( 'd', 5000 ) );
file_put_contents( $aicfab_uploads . '/2026/10/anim.gif', 'GIF89a' );
file_put_contents( $aicfab_uploads . '/2026/10/cover.jpg', $aicfab_jpeg . str_repeat( 'e', 4000 ) );

class WP_Error {
	private $code;
	private $message;
	private $data;
	public function __construct( $code, $message = '', $data = array() ) {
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
class WP_REST_Request_Stub {
	private $params;
	public function __construct( $params ) {
		$this->params = $params;
	}
	public function get_param( $name ) {
		return isset( $this->params[ $name ] ) ? $this->params[ $name ] : null;
	}
}
class WP_Post {
	public $ID;
	public $post_type     = 'post';
	public $post_status   = 'publish';
	public $post_password = '';
	public $post_title    = '';
	public $post_content  = '';
	public $post_excerpt  = '';
	public $language      = 'zh';
	public $thumbnail     = 0;
	public $post_modified_gmt = '2026-10-01 00:00:00';
	public function __construct( $fields ) {
		foreach ( $fields as $key => $value ) {
			$this->$key = $value;
		}
	}
}
function get_option( $name, $fallback = false ) {
	if ( 'ai_chat_bedrock_settings' === $name ) {
		return $GLOBALS['aicfab_options'];
	}
	if ( 'date_format' === $name || 'time_format' === $name ) {
		return 'date_format' === $name ? 'Y-m-d' : 'H:i';
	}
	if ( 'admin_email' === $name ) {
		return 'owner@example.test';
	}
	return array_key_exists( $name, $GLOBALS['aicfab_store'] ) ? $GLOBALS['aicfab_store'][ $name ] : $fallback;
}
function add_option( $name, $value, $deprecated = '', $autoload = null ) {
	if ( array_key_exists( $name, $GLOBALS['aicfab_store'] ) ) {
		return false;
	}
	$GLOBALS['aicfab_store'][ $name ] = $value;
	return true;
}
function delete_option( $name ) {
	unset( $GLOBALS['aicfab_store'][ $name ] );
	return true;
}
function update_option( $name, $value, $autoload = null ) {
	if ( isset( $GLOBALS['aicfab_before_option_write'] ) && is_callable( $GLOBALS['aicfab_before_option_write'] ) ) {
		call_user_func( $GLOBALS['aicfab_before_option_write'], $name, $value );
	}
	if ( isset( $GLOBALS['aicfab_option_fail'] ) && is_callable( $GLOBALS['aicfab_option_fail'] ) && call_user_func( $GLOBALS['aicfab_option_fail'], $name, $value ) ) {
		return false;
	}
	$GLOBALS['aicfab_store'][ $name ] = $value;
	return true;
}
function get_transient( $key ) {
	return array_key_exists( $key, $GLOBALS['aicfab_transients'] ) ? $GLOBALS['aicfab_transients'][ $key ] : false;
}
function set_transient( $key, $value, $ttl = 0 ) {
	$GLOBALS['aicfab_transients'][ $key ] = $value;
	return true;
}
function delete_transient( $key ) {
	unset( $GLOBALS['aicfab_transients'][ $key ] );
	return true;
}
function get_post_meta( $id, $key, $single = false ) {
	return isset( $GLOBALS['aicfab_meta'][ $id ][ $key ] ) ? $GLOBALS['aicfab_meta'][ $id ][ $key ] : '';
}
function metadata_exists( $type, $id, $key ) {
	return isset( $GLOBALS['aicfab_meta'][ $id ] ) && array_key_exists( $key, $GLOBALS['aicfab_meta'][ $id ] );
}
function update_post_meta( $id, $key, $value ) {
	$GLOBALS['aicfab_meta'][ $id ][ $key ] = $value;
	return true;
}
function get_post( $id = null ) {
	return isset( $GLOBALS['aicfab_posts'][ (int) $id ] ) ? $GLOBALS['aicfab_posts'][ (int) $id ] : null;
}
function get_posts( $args ) {
	if ( isset( $args['meta_key'] ) ) {
		$ids = array();
		foreach ( $GLOBALS['aicfab_meta'] as $id => $meta ) {
			if ( isset( $meta[ $args['meta_key'] ] ) ) {
				$ids[] = $id;
			}
		}
		return $ids;
	}
	if ( isset( $args['meta_query'][0]['key'] ) ) {
		$ids = array();
		foreach ( $GLOBALS['aicfab_meta'] as $id => $meta ) {
			if ( isset( $meta[ $args['meta_query'][0]['key'] ] ) && false !== strpos( serialize( $meta[ $args['meta_query'][0]['key'] ] ), $args['meta_query'][0]['value'] ) ) {
				$ids[] = $id;
			}
		}
		return $ids;
	}
	$GLOBALS['aicfab_queries'][] = $args;
	$posts                       = array_values( $GLOBALS['aicfab_posts'] );
	usort(
		$posts,
		function ( $a, $b ) {
			return $b->ID - $a->ID;
		}
	);
	return $posts;
}
function get_the_title( $post ) {
	$post = is_object( $post ) ? $post : get_post( $post );
	return $post->post_title;
}
function get_permalink( $post ) {
	$post = is_object( $post ) ? $post : get_post( $post );
	return 'https://example.test/?p=' . $post->ID;
}
function get_the_excerpt( $post ) {
	return $post->post_excerpt;
}
function get_post_thumbnail_id( $post ) {
	return $post->thumbnail;
}
function wp_get_attachment_url( $id ) {
	if ( ! empty( $GLOBALS['aicfab_cdn_attachments'] ) ) {
		return 'https://cdn.example.test/offloaded-' . $id . '.jpg';
	}
	return 'https://example.test/wp-content/uploads/2026/10/' . ( 7 === $id ? 'cover.jpg' : 'anim.gif' );
}
function wp_get_upload_dir() {
	return array(
		'basedir' => $GLOBALS['aicfab_uploads'],
		'baseurl' => 'https://example.test/wp-content/uploads',
	);
}
function attachment_url_to_postid( $url ) {
	return false !== strpos( $url, 'huge.jpg' ) ? 9 : 0;
}
function wp_get_attachment_image_src( $id, $size ) {
	return 9 === $id && 'large' === $size ? array( 'https://example.test/wp-content/uploads/2026/10/huge-1024x768.jpg', 1024, 768, true ) : false;
}
function current_user_can( $cap, $id = 0 ) {
	return ! empty( $GLOBALS['aicfab_caps'][ $cap ] ) && ( 'edit_post' !== $cap || 99 !== $id );
}
function wp_register_ability( $name, $definition ) {
	$GLOBALS['aicfab_registered_abilities'][ $name ] = $definition;
}
function wp_safe_remote_post( $url, $args ) {
	$path                     = substr( strtok( $url, '?' ), strlen( 'https://api.weixin.qq.com/cgi-bin/' ) );
	$GLOBALS['aicfab_http'][] = array(
		'path' => $path,
		'url'  => $url,
		'body' => $args['body'],
		'type' => $args['headers']['Content-Type'],
	);
	if ( isset( $GLOBALS['aicfab_on_http'] ) && is_callable( $GLOBALS['aicfab_on_http'] ) ) {
		call_user_func( $GLOBALS['aicfab_on_http'], $path );
	}
	if ( ! empty( $GLOBALS['aicfab_replies'][ $path ] ) ) {
		return array( 'body' => array_shift( $GLOBALS['aicfab_replies'][ $path ] ) );
	}
	// By default WeChat lists every draft the plugin sent, as last changed when it was sent.
	if ( 'draft/batchget' === $path ) {
		$items = array();
		foreach ( $GLOBALS['aicfab_meta'] as $meta ) {
			foreach ( isset( $meta['_aicfab_distribution'] ) ? $meta['_aicfab_distribution'] : array() as $entry ) {
				if ( 'wechat' === $entry['platform'] && 'planned' === $entry['status'] ) {
					$items[ $entry['item_id'] ] = array(
						'media_id'    => $entry['item_id'],
						'update_time' => $entry['updated_at'],
					);
				}
			}
		}
		return array( 'body' => json_encode( array( 'total_count' => count( $items ), 'item_count' => count( $items ), 'item' => array_values( $items ) ) ) );
	}
	$n       = count( $GLOBALS['aicfab_http'] );
	$replies = array(
		'stable_token'          => '{"access_token":"AT","expires_in":7200}',
		'media/uploadimg'       => '{"url":"http://mmbiz.qpic.cn/img/' . $n . '"}',
		'material/add_material' => '{"media_id":"COVER_MEDIA_' . $n . '","url":"http://mmbiz.qpic.cn/c"}',
		'draft/add'             => '{"media_id":"DRAFT_MEDIA_ID_' . $n . '"}',
		'draft/update'          => '{"errcode":0,"errmsg":"ok"}',
		'draft/delete'          => '{"errcode":0,"errmsg":"ok"}',
		'material/batchget_material' => '{"total_count":0,"item_count":0,"item":[]}',
	);
	return array( 'body' => $replies[ $path ] );
}
$GLOBALS['aicfab_remote'] = array();
function wp_safe_remote_get( $url, $args ) {
	$GLOBALS['aicfab_fetched'][] = $url;
	return isset( $GLOBALS['aicfab_remote'][ $url ] ) ? array( 'body' => $GLOBALS['aicfab_remote'][ $url ], 'code' => 200 ) : array( 'body' => '', 'code' => 404 );
}
function wp_tempnam( $name ) {
	return tempnam( sys_get_temp_dir(), $name );
}
function wp_delete_file( $path ) {
	$GLOBALS['aicfab_deleted'][] = $path;
	unlink( $path );
}
function wp_remote_retrieve_body( $response ) {
	return $response['body'];
}
function wp_remote_retrieve_response_code( $response ) {
	return isset( $response['code'] ) ? $response['code'] : 200;
}
function wp_json_encode( $value, $flags = 0 ) {
	return json_encode( $value, $flags );
}
/** Enough of wp_kses for these tests: the tags kept, and only src and alt on images. */
function wp_kses( $html, $allowed ) {
	$html = strip_tags( $html, '<' . implode( '><', array_keys( $allowed ) ) . '>' );
	return preg_replace_callback(
		'#<(\w+)(\s[^>]*)?>#',
		function ( $m ) {
			if ( 'img' !== strtolower( $m[1] ) ) {
				return '<' . $m[1] . '>';
			}
			preg_match_all( '#\s(src|alt)="([^"]*)"#', isset( $m[2] ) ? $m[2] : '', $attrs, PREG_SET_ORDER );
			$out = '<img';
			foreach ( $attrs as $attr ) {
				$out .= ' ' . $attr[1] . '="' . $attr[2] . '"';
			}
			return $out . '>';
		},
		$html
	);
}
function wp_list_pluck( $list, $field ) {
	return array_map(
		function ( $item ) use ( $field ) {
			return $item->$field;
		},
		$list
	);
}
function wp_next_scheduled( $hook ) {
	return isset( $GLOBALS['aicfab_cron'][ $hook ] ) ? $GLOBALS['aicfab_cron'][ $hook ][0] : false;
}
function wp_get_schedule( $hook ) {
	return isset( $GLOBALS['aicfab_cron'][ $hook ] ) ? $GLOBALS['aicfab_cron'][ $hook ][1] : false;
}
function wp_schedule_event( $time, $recurrence, $hook ) {
	$GLOBALS['aicfab_cron'][ $hook ] = array( $time, $recurrence );
	return true;
}
function wp_clear_scheduled_hook( $hook ) {
	unset( $GLOBALS['aicfab_cron'][ $hook ] );
}
function wp_mail( $to, $subject, $body ) {
	$GLOBALS['aicfab_mail'][] = compact( 'to', 'subject', 'body' );
	return true;
}
function wp_strip_all_tags( $text ) {
	return trim( strip_tags( (string) $text ) );
}
function sanitize_text_field( $value ) {
	return trim( preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( (string) $value ) ) );
}
function sanitize_textarea_field( $value ) {
	return trim( strip_tags( (string) $value ) );
}
function sanitize_key( $value ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $value ) );
}
function esc_url_raw( $url, $protocols = null ) {
	return (string) $url;
}
function esc_url( $url ) {
	return (string) $url;
}
function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES );
}
function esc_html__( $text, $domain = null ) {
	return isset( $GLOBALS['aicfab_translations'][ $text ] ) ? $GLOBALS['aicfab_translations'][ $text ] : $text;
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES );
}
function do_action( $hook, ...$args ) {
	if ( 'ai_chat_bedrock_distribution_box' === $hook ) {
		AI_Chat_Bedrock_WeChat_Drafts::render_box_section( $args[0] );
	}
}
function get_current_user_id() {
	return isset( $GLOBALS['aicfab_user_id'] ) ? $GLOBALS['aicfab_user_id'] : 1;
}
function wp_nonce_url( $url, $action ) {
	return $url . '&_wpnonce=nonce';
}
function admin_url( $path ) {
	return 'https://example.test/wp-admin/' . $path;
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function absint( $value ) {
	return abs( (int) $value );
}
function apply_filters( $hook, $value ) {
	return $value;
}
function wp_verify_nonce( $nonce, $action ) {
	return 'good' === $nonce;
}
function wp_unslash( $value ) {
	return $value;
}
function wp_slash( $value ) {
	return $value;
}
function wp_is_post_revision( $id ) {
	return false;
}
function delete_post_meta( $id, $key ) {
	unset( $GLOBALS['aicfab_meta'][ $id ][ $key ] );
	return true;
}
function wp_nonce_field( $action, $name ) {
	echo '<input type="hidden" name="' . $name . '" value="nonce-' . $action . '">';
}
$GLOBALS['aicfab_attachments'] = array(
	7 => array( $aicfab_uploads . '/2026/10/cover.jpg', 'image/jpeg' ),
	8 => array( $aicfab_uploads . '/2026/10/robot.jpg', 'image/jpeg' ),
	9 => array( $aicfab_uploads . '/2026/10/huge.jpg', 'image/jpeg' ),
	10 => array( $aicfab_uploads . '/2026/10/arm.png', 'image/png' ),
);
function wp_getimagesize( $path ) {
	return @getimagesize( $path );
}
function get_attached_file( $id ) {
	return isset( $GLOBALS['aicfab_attachments'][ $id ] ) ? $GLOBALS['aicfab_attachments'][ $id ][0] : false;
}
function get_post_mime_type( $id ) {
	return isset( $GLOBALS['aicfab_attachments'][ $id ] ) ? $GLOBALS['aicfab_attachments'][ $id ][1] : false;
}
function rest_ensure_response( $data ) {
	return $data;
}
function is_wp_error( $value ) {
	return $value instanceof WP_Error;
}
function __( $text, $domain = null ) {
	return $text;
}
function _n( $single, $plural, $number, $domain = null ) {
	return 1 === (int) $number ? $single : $plural;
}
function number_format_i18n( $number ) {
	return (string) $number;
}
function human_time_diff( $from, $to ) {
	return max( 1, (int) round( ( $to - $from ) / 60 ) ) . ' mins';
}
function wp_salt() {
	return 'test-salt';
}

class AI_Chat_Bedrock_Content {
	public static function is_public( $post ) {
		return 'publish' === $post->post_status && '' === (string) $post->post_password && 'members' !== $post->post_title;
	}
	public static function render_as_guest( $post ) {
		$GLOBALS['aicfab_guest_renders'] = isset( $GLOBALS['aicfab_guest_renders'] ) ? $GLOBALS['aicfab_guest_renders'] + 1 : 1;
		return preg_replace( '#\[member-answer\].*?\[/member-answer\]#s', '', $post->post_content );
	}
	public static function language( $post ) {
		return $post->language;
	}
	public static function public_text( $post ) {
		return $post->post_title . "\n\n" . trim( strip_tags( $post->post_content ) );
	}
	public static function title( $post ) {
		return $post->post_title;
	}
}
class AI_Chat_Bedrock_Abilities {
	const CATEGORY = 'ai-chat-bedrock';
}

require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-security.php';
require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-wechat.php';
require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-wechat-api.php';
require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-wechat-game.php';
require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-distribution.php';
require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-ontology.php';
require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-wechat-drafts.php';
require dirname( __DIR__ ) . '/includes/class-ai-chat-bedrock-wp-mcp-server.php';

$failures = array();
$draft_checks = 0;
function check_drafts( $condition, $message ) {
	global $failures, $draft_checks;
	++$draft_checks;
	if ( ! $condition ) {
		$failures[] = $message;
	}
}
function drafts_settings( $extra = array() ) {
	$GLOBALS['aicfab_options'] = array_merge(
		array(
			'wechat_app_id'          => AICFAB_APP_ID,
			'wechat_drafts_enabled'  => true,
			'wechat_app_secret'      => AI_Chat_Bedrock_Security::encrypt_secret( AICFAB_SECRET ),
			'wechat_drafts_category' => 4,
			'wechat_drafts_author'   => '物理AI实验室编辑部的很长很长的名字',
		),
		$extra
	);
}
function drafts_posts() {
	$GLOBALS['aicfab_posts'] = array(
		1 => new WP_Post(
			array(
				'ID'           => 1,
				'post_title'   => '具身智能入门：从感知到动作的完整路线图，以及为什么机器人需要世界模型来规划',
				'post_excerpt' => str_repeat( '摘要', 80 ),
				'thumbnail'    => 7,
				'post_content' => '<p>' . str_repeat( '具身智能，', 140 ) . '</p><p>See <a href="https://example.test/robots/">our robots</a>.</p><script>alert(1)</script><p class="x" style="color:red">Text</p><img class="wp-image-3" src="https://example.test/wp-content/uploads/2026/10/robot.jpg" alt="A robot"><img src="https://cdn.other.test/remote.jpg"><img src="https://example.test/wp-content/uploads/2026/10/huge.jpg" alt="Huge"><img src="https://example.test/wp-content/uploads/2026/10/anim.gif"><img src="https://example.test/wp-content/uploads/2026/10/../../../../etc/passwd"><p></p>',
			)
		),
		2 => new WP_Post(
			array(
				'ID'           => 2,
				'post_title'   => 'Arms',
				'post_excerpt' => 'Robot arms.',
				'post_content' => '<p>Arms.</p><img src="https://example.test/wp-content/uploads/2026/10/arm.png" alt="">',
			)
		),
		3 => new WP_Post(
			array(
				'ID'           => 3,
				'post_title'   => 'No pictures',
				'post_content' => '<p>Nothing to show.</p>',
			)
		),
		4 => new WP_Post(
			array(
				'ID'          => 4,
				'post_title'  => 'members',
				'thumbnail'   => 7,
			)
		),
	);
}
function drafts_reset() {
	$GLOBALS['aicfab_store']      = array();
	$GLOBALS['aicfab_transients'] = array();
	$GLOBALS['aicfab_meta']       = array();
	$GLOBALS['aicfab_http']       = array();
	$GLOBALS['aicfab_replies']    = array();
	$GLOBALS['aicfab_queries']    = array();
	$GLOBALS['aicfab_mail']       = array();
	unset( $GLOBALS['aicfab_on_http'], $GLOBALS['aicfab_before_option_write'], $GLOBALS['aicfab_option_fail'] );
	drafts_posts();
}
// WeChat's copy of the day's draft, as draft/get would return it: the sent articles, rewritten the
// way the platform does (styles, image addresses), with the fields given replaced.
function drafts_native_copy( $changes = array(), $index = 0 ) {
	$sent = drafts_sent_body()['articles'];
	$items = array();
	foreach ( $sent as $i => $article ) {
		$item = array(
			'title'              => $article['title'],
			'content_source_url' => $article['content_source_url'],
			'content'            => '<section style="font-size:16px"><p>' . str_replace( 'https://example.test/wp-content/uploads/', 'https://mmbiz.qpic.cn/mmbiz_jpg/', $article['content'] ) . "</p>\n</section>",
		);
		$items[] = $i === $index ? array_merge( $item, $changes ) : $item;
	}
	return json_encode( array( 'news_item' => $items ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
}
function drafts_paths() {
	return array_column( $GLOBALS['aicfab_http'], 'path' );
}
function drafts_sent_body() {
	foreach ( array_reverse( $GLOBALS['aicfab_http'] ) as $call ) {
		if ( 'draft/add' === $call['path'] ) {
			return json_decode( $call['body'], true );
		}
	}
	return null;
}

// Each automatic fixture records a real, digest-bound attestation through the public method.
function drafts_review_input( $id ) {
	$drafts = new AI_Chat_Bedrock_WeChat_Drafts();
	$current = $drafts->ability_get_review( array( 'post_id' => $id ) );
	$reasons = array(
		'topic_fit' => 'The public lesson explains embodied robot perception and action for PhysicalAI Lab readers.',
		'original_value' => 'Its worked experiment gives readers a reproducible comparison rather than a copied announcement.',
		'evidence' => 'The described experiment and measurements are checked against the cited public engineering report.',
		'rights' => 'The editorial pipeline checked permission for the public text and each locally stored image.',
		'mobile_readability' => 'The Chinese lesson, diagrams and concise headings were checked for the WeChat mobile reading context.',
		'safety' => 'Claims are bounded by the experiment and the content contains no unsafe instructions or private data.',
		'public_only' => 'Only guest-visible material is selected, with member answers and gated solution details excluded.',
	);
	return array(
		'post_id' => $id,
		'digest' => is_wp_error( $current ) ? '' : $current['digest'],
		'review_identity' => 'editorial-fixture-reviewer',
		'evidence' => 'offline-fixture-audit/robot-experiment-review-001',
		'checks' => array_fill_keys( AI_Chat_Bedrock_WeChat_Drafts::REVIEW_CHECKS, true ),
		'reasons' => $reasons,
	);
}
function drafts_review( $id ) {
	$drafts = new AI_Chat_Bedrock_WeChat_Drafts();
	$result = $drafts->ability_review( drafts_review_input( $id ) );
	check_drafts( ! is_wp_error( $result ), 'Automatic fixture ' . $id . ' has an explicit current-version review.' );
	return $result;
}
function drafts_edition_input( $id = 1, $extra = array() ) {
	return array_merge( array(
		'post_id' => $id,
		'title' => AI_Chat_Bedrock_WeChat_Drafts::title( get_the_title( $id ) ),
		'excerpt' => 'A public robot experiment prepared for mobile readers.',
		'html' => '<p>' . str_repeat( '具身机器人实验。', 140 ) . '</p><img src="attachment:8" alt="Robot">',
		'cover_id' => 7,
	), $extra );
}
function drafts_local_article( $id = 1, $extra = array() ) {
	// Explicit editorial input, independent of the canonical/manual guest fixture.
	$drafts = new AI_Chat_Bedrock_WeChat_Drafts();
	$result = $drafts->ability_set_edition( drafts_edition_input( $id, $extra ) );
	check_drafts( ! is_wp_error( $result ), 'Automatic fixture ' . $id . ' explicitly prepares a protected local edition.' );
	return $result;
}

// The day's pick, through the public ability, bound to the post's current review digest.
function drafts_pick( $id, $extra = array() ) {
	$drafts  = new AI_Chat_Bedrock_WeChat_Drafts();
	$current = $drafts->ability_get_review( array( 'post_id' => $id ) );
	return $drafts->ability_pick( array_merge( array(
		'post_id'       => $id,
		'review_digest' => is_wp_error( $current ) ? str_repeat( '0', 64 ) : $current['digest'],
		'pick_identity' => 'editorial-fixture-picker',
		'reason'        => 'An original practical increment with a reproducible experiment, in the Physical AI Lab tone.',
	), $extra ) );
}
// The ledger's next day, for tests that make another new draft: the limit is one a day.
function drafts_new_day() {
	unset( $GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION ] );
}

// --- Settings -------------------------------------------------------------------------------

check_drafts( ! AI_Chat_Bedrock_WeChat_Drafts::enabled( array() ), 'Off unless turned on.' );
check_drafts( ! AI_Chat_Bedrock_WeChat_Drafts::enabled( array( 'wechat_drafts_enabled' => true, 'wechat_app_id' => AICFAB_APP_ID ) ), 'Not without the AppSecret.' );
drafts_settings();
drafts_posts();
check_drafts( AI_Chat_Bedrock_WeChat_Drafts::enabled() && AICFAB_SECRET === AI_Chat_Bedrock_WeChat_Drafts::app_secret(), 'On with the AppID and AppSecret, which is stored encrypted.' );
check_drafts( 3 === AI_Chat_Bedrock_WeChat_Drafts::count() && 8 === AI_Chat_Bedrock_WeChat_Drafts::count( array( 'wechat_drafts_count' => 40 ) ) && 'off' === AI_Chat_Bedrock_WeChat_Drafts::schedule() && 'off' === AI_Chat_Bedrock_WeChat_Drafts::schedule( array( 'wechat_drafts_schedule' => 'hourly' ) ), 'Three articles a draft by default and eight at most; no schedule unless chosen.' );
check_drafts( 16 === mb_strlen( AI_Chat_Bedrock_WeChat_Drafts::author() ), 'The author is cut to the 16 characters WeChat allows.' );

// --- A draft --------------------------------------------------------------------------------

$done = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1, 2 ), null, 'manual' );
$body = drafts_sent_body();
check_drafts( is_array( $done ) && 'DRAFT_MEDIA_ID_' . count( $GLOBALS['aicfab_http'] ) === $done['media_id'] && array( 1, 2 ) === $done['posts'], 'Two posts become one draft.' );
check_drafts( 'stable_token' === drafts_paths()[0] && 'draft/add' === end( $GLOBALS['aicfab_http'] )['path'] && false !== strpos( end( $GLOBALS['aicfab_http'] )['url'], 'access_token=AT' ), 'The draft is added with the account\'s access token.' );
$first = $body['articles'][0];
check_drafts( '具身智能入门：从感知到动作的完整路线图' === $first['title'] && 120 === mb_strlen( $first['digest'] ) && 'https://example.test/?p=1' === $first['content_source_url'] && 'news' === $first['article_type'], 'A long title ends at its last break and the digest is cut to WeChat\'s limits, and Read more leads to the post.' );
check_drafts( '物理AI实验室 0.5：人形机器人热潮' === AI_Chat_Bedrock_WeChat_Drafts::title( '物理AI实验室 0.5：人形机器人热潮，把 Tesla 季度报告的一段话拆到演示、样机、量产与上岗' ) && 'Short title' === AI_Chat_Bedrock_WeChat_Drafts::title( 'Short title' ) && 32 === mb_strlen( AI_Chat_Bedrock_WeChat_Drafts::title( str_repeat( '字', 40 ) ) ), 'Titles: cut at a break, kept when short, and ended with … when there is no break.' );
$lesson = new WP_Post( array( 'ID' => 30, 'post_title' => 'L', 'post_excerpt' => '' ) );
check_drafts( '机器人认出了杯子，为什么伸手去拿，反而更难？这一集讲运动学。' === AI_Chat_Bedrock_WeChat_Drafts::digest( $lesson, '<h2>本节视频</h2><blockquote><p>▶ This lesson has a video, insert it here in the editor please, thank you very much.</p></blockquote><p>配音由 AI 合成。</p><p>机器人认出了杯子，为什么伸手去拿，反而更难？这一集讲运动学。' . str_repeat( '它管一件事：把手要去哪翻译成每个关节转多少', 5 ) . '</p>' ), 'The digest skips the video note and credit line, and ends at a sentence.' );
check_drafts( 0 === strpos( $first['thumb_media_id'], 'COVER_MEDIA_' ) && 'Arms' === $body['articles'][1]['title'], 'The featured image is the cover; a post without one has its first image.' );
check_drafts( false !== strpos( $first['content'], 'See our robots.' ) && false === strpos( $first['content'], '<a ' ) && false === strpos( $first['content'], 'alert' ) && false === strpos( $first['content'], 'color:red' ) && false === strpos( $first['content'], 'class=' ), 'Links become text, and the post\'s scripts, styles and classes go.' );
preg_match_all( '#<img src="([^"]+)"#', $first['content'], $images );
check_drafts( 2 === count( $images[1] ) && 0 === strpos( $images[1][0], 'http://mmbiz.qpic.cn/img/' ), 'Uploaded images take WeChat\'s address; remote, GIF and outside-uploads images are left out.' );
$uploads = array_values( array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'media/uploadimg' === $c['path']; } ) );
check_drafts( false !== strpos( $uploads[1]['body'], str_repeat( 'd', 50 ) ) && false === strpos( $uploads[1]['body'], str_repeat( 'c', 50 ) ) && 0 === strpos( $uploads[0]['type'], 'multipart/form-data; boundary=' ), 'An image over 1 MB is sent in its large size, as a multipart upload.' );
check_drafts( false !== strpos( $first['content'], 'Read more' ) && false === strpos( $first['content'], '<p></p>' ), 'The text ends by pointing to Read more, without empty paragraphs.' );
$record = AI_Chat_Bedrock_Distribution::entries( 1 );
check_drafts( 'wechat' === $record[0]['platform'] && 'planned' === $record[0]['status'] && $done['media_id'] === $record[0]['item_id'] && 'wechat' === $record[0]['source'] && AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ), 'The draft is noted in each post\'s publishing record.' );
check_drafts( false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::status_summary(), '2 articles are in the WeChat draft box' ), 'The settings screen says what was sent.' );

$calls = count( $GLOBALS['aicfab_http'] );
$again = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( array( 'draft/update' ) === array_slice( drafts_paths(), $calls ) && true === $again['updated'] && $done['media_id'] === $again['media_id'], 'Sending a post again replaces its article in the draft it is in, reusing the images, the cover and the token.' );
$update = json_decode( end( $GLOBALS['aicfab_http'] )['body'], true );
check_drafts( $done['media_id'] === $update['media_id'] && 0 === $update['index'] && 'https://example.test/?p=1' === $update['articles']['content_source_url'], 'The update names the draft and the article\'s place in it.' );
check_drafts( 1 === count( array_filter( AI_Chat_Bedrock_Distribution::entries( 1 ), function ( $e ) { return 'wechat' === $e['platform']; } ) ), 'And the record keeps one entry for it.' );
$GLOBALS['aicfab_replies']['draft/update'] = array( '{"errcode":40007,"errmsg":"invalid media_id"}' );
$calls = count( $GLOBALS['aicfab_http'] );
$limit = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( is_wp_error( $limit ) && 'wx_daily_done' === $limit->get_error_code() && 'draft/update' === end( $GLOBALS['aicfab_http'] )['path'] && ! in_array( 'draft/add', array_slice( drafts_paths(), $calls ), true ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::describe( $limit ), 'one draft for today' ), 'A post whose draft is gone needs a new draft, and the account already has its one for the day: none is made, and the screen says why.' );
drafts_new_day();
$GLOBALS['aicfab_replies']['draft/update'] = array( '{"errcode":40007,"errmsg":"invalid media_id"}' );
$anew = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( false === $anew['updated'] && $done['media_id'] !== $anew['media_id'] && 'draft/add' === end( $GLOBALS['aicfab_http'] )['path'], 'A draft already published or deleted is made anew.' );
// Two drafts of one post, as when an update failed before: the older one goes.
drafts_reset();
AI_Chat_Bedrock_Distribution::record( 2, array( 'platform' => 'wechat', 'item_id' => 'OLDCOPY_A1', 'status' => 'planned', 'version' => 'idx:0' ), 'wechat' );
AI_Chat_Bedrock_Distribution::record( 2, array( 'platform' => 'wechat', 'item_id' => 'NEWCOPY_B2', 'status' => 'planned', 'version' => 'idx:0' ), 'wechat' );
AI_Chat_Bedrock_Distribution::record( 3, array( 'platform' => 'wechat', 'item_id' => 'SHARED_C3', 'status' => 'planned', 'version' => 'idx:1' ), 'wechat' );
AI_Chat_Bedrock_Distribution::record( 2, array( 'platform' => 'wechat', 'item_id' => 'SHARED_C3', 'status' => 'planned', 'version' => 'idx:0' ), 'wechat' );
AI_Chat_Bedrock_Distribution::record( 2, array( 'platform' => 'wechat', 'item_id' => 'NEWCOPY_B2', 'status' => 'planned', 'version' => 'idx:0' ), 'wechat' );
$GLOBALS['aicfab_meta'][2][ AI_Chat_Bedrock_Distribution::META ] = array_values( array_merge( array_filter( AI_Chat_Bedrock_Distribution::entries( 2 ), function ( $e ) { return 'NEWCOPY_B2' === $e['item_id']; } ), array_filter( AI_Chat_Bedrock_Distribution::entries( 2 ), function ( $e ) { return 'NEWCOPY_B2' !== $e['item_id']; } ) ) );
$sent    = AI_Chat_Bedrock_WeChat_Drafts::create( array( 2 ), null, 'manual' );
$deletes = array_values( array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'draft/delete' === $c['path']; } ) );
$status  = array();
foreach ( AI_Chat_Bedrock_Distribution::entries( 2 ) as $e ) {
	$status[ $e['item_id'] ] = $e['status'];
}
check_drafts( true === $sent['updated'] && 'NEWCOPY_B2' === $sent['media_id'] && 1 === count( $deletes ) && false !== strpos( $deletes[0]['body'], 'OLDCOPY_A1' ), 'The older copy of a post is deleted in WeChat once it is sent again.' );
ksort( $status );
check_drafts( array( 'NEWCOPY_B2' => 'planned', 'OLDCOPY_A1' => 'removed', 'SHARED_C3' => 'planned' ) === $status, 'It is marked removed, and a draft another post shares is kept.' );
drafts_reset();
AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );

$GLOBALS['aicfab_replies']['draft/update'] = array( '{"errcode":45003,"errmsg":"title size out of limit"}' );
$calls   = count( $GLOBALS['aicfab_http'] );
$refused = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( is_wp_error( $refused ) && 'wx_45003' === $refused->get_error_code() && 'draft/update' === end( $GLOBALS['aicfab_http'] )['path'] && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::status_summary(), 'wx_45003' ), 'Any other refusal of the update is reported, and no second draft is made.' );

drafts_new_day();
$skip = AI_Chat_Bedrock_WeChat_Drafts::create( array( 3, 4 ), null, 'manual' );
check_drafts( is_wp_error( $skip ) && 'wx_nothing' === $skip->get_error_code() && array( 3 => 'no_cover', 4 => 'not_public' ) === $skip->get_error_data()['skipped'], 'A post without any image, or not public, is skipped with the reason.' );

$long                                  = new WP_Post( array( 'ID' => 5, 'post_title' => 'Long', 'thumbnail' => 7, 'post_content' => str_repeat( '<p>' . str_repeat( '字', 300 ) . '</p>', 80 ) ) );
$GLOBALS['aicfab_posts'][5]            = $long;
$article                               = AI_Chat_Bedrock_WeChat_Drafts::article( $long, $GLOBALS['aicfab_options'] );
check_drafts( mb_strlen( $article['content'] ) <= AI_Chat_Bedrock_WeChat_Drafts::MAX_CONTENT && mb_strlen( $article['content'] ) > 18000 && false !== strpos( $article['content'], '字字</p><p style="margin:0 0 16px;line-height:1.75;font-size:16px;color:#333;">Tap' ), 'A long Chinese post is cut at a paragraph, counting characters, near WeChat\'s limit.' );
check_drafts( 0 === strpos( $article['digest'], '字字' ) && 120 === mb_strlen( $article['digest'] ), 'Without a written excerpt, the digest comes from what a guest reads.' );
$list = AI_Chat_Bedrock_WeChat_Drafts::fit( '<ul><li>' . str_repeat( '项', 25000 ) . '</li></ul>', '<p>Read more</p>' );
check_drafts( 0 === strpos( $list, '<p>项项' ) && false !== strpos( $list, '…</p><p>Read more</p>' ) && mb_strlen( $list ) <= AI_Chat_Bedrock_WeChat_Drafts::MAX_CONTENT, 'Content with no whole block that fits keeps its text instead of going empty.' );

// --- The editor's box ---------------------------------------------------------------------

check_drafts( ! AI_Chat_Bedrock_Distribution::enabled() && AI_Chat_Bedrock_Distribution::box_needed(), 'The editor shows the box for drafts even with the publishing record off.' );
ob_start();
( new AI_Chat_Bedrock_Distribution() )->render_meta_box( get_post( 1 ) );
$box = ob_get_clean();
check_drafts( false !== strpos( $box, 'WeChat Official Account (zh)</li>' ) || false !== strpos( $box, 'WeChat Official Account (zh) — planned' ), 'A draft is listed without a link, as it has no address yet.' );
check_drafts( false === strpos( $box, 'href=""' ) && false !== strpos( $box, 'action=ai_chat_bedrock_wechat_draft&post=1&_wpnonce=' ) && false !== strpos( $box, 'Send to the WeChat draft box again' ), 'The box offers to send the post again, with a nonce.' );
drafts_settings( array( 'wechat_drafts_enabled' => false ) );
check_drafts( ! AI_Chat_Bedrock_Distribution::box_needed(), 'With drafts and the record off, there is no box.' );
drafts_settings();

// --- WeChat's article format -------------------------------------------------------------------

$clean = AI_Chat_Bedrock_WeChat_Drafts::clean_html( "<h1>Title</h1>\n<ul class=\"wp-block-list\">\n<li><strong>One.</strong> first</li>\n\n<li>  </li>\n\n<li>Two</li>\n</ul>\n\n<p> </p><p>Text<br><br><br>more</p>\n<figure class=\"wp-block-image\"><img src=\"x.jpg\" alt=\"\"><figcaption> Caption </figcaption></figure>\n<pre><code>a = 1\n  b = 2</code></pre>" );
check_drafts( false === strpos( $clean, "\n<li" ) && false === strpos( $clean, '</li><li></li>' ) && false !== strpos( $clean, '<ul><li><strong>One.</strong> first</li><li>Two</li></ul>' ), 'No white space or empty items in lists, which WeChat shows as empty bullet points.' );
check_drafts( false !== strpos( $clean, '<h2>Title</h2>' ) && false === strpos( $clean, '<p></p>' ) && false !== strpos( $clean, '<p>Text<br>more</p>' ), 'Headings start at h2, and empty paragraphs and repeated breaks go.' );
check_drafts( false === strpos( $clean, 'figure' ) && false !== strpos( $clean, '<p class="aicfab-caption">Caption</p>' ) && false !== strpos( $clean, "<pre><code>a = 1\n  b = 2</code></pre>" ), 'Figures become their image and caption; code keeps its spacing.' );
$styled = AI_Chat_Bedrock_WeChat_Drafts::style( $clean );
check_drafts( false !== strpos( $styled, '<ul style="margin:0 0 16px;padding-left:24px;"><li style="' ) && false !== strpos( $styled, '<pre style="' ) && false !== strpos( $styled, '<code style="font-family:Menlo,Consolas,monospace;font-size:13px;background:none' ) && false !== strpos( $styled, '<p style="margin:-8px 0 16px' ), 'Every block is styled inline, as WeChat takes no style sheet.' );
$folded = AI_Chat_Bedrock_WeChat_Drafts::clean_html( "<details><summary>文字稿</summary>\n<h2>文字稿</h2>\n<p>正文</p></details><details><summary>出处</summary><p>链接</p></details><div>loose text</div><p>After</p><svg><title>icon</title></svg>" );
$gate = AI_Chat_Bedrock_WeChat_Drafts::clean_html( '<div><p>登录后继续阅读。</p><div>  <a class="fs_auth_btn fs_auth_google" href="https://example.test/wp-login.php?x=1"><svg></svg> 使用 Google </a>   <a href="https://example.test/wp-login.php">Log in</a><a class="wp-block-button__link" href="/x">Buy</a> <a href="https://example.test/page">a page</a></div></div>' );
check_drafts( '<p>登录后继续阅读。</p><p>a page</p>' === $gate, 'Sign-in and other buttons go whole, an ordinary link keeps its text, and runs of spaces collapse.' );
check_drafts( '<h2>文字稿</h2><p>正文</p><p><strong>出处</strong></p><p>链接</p><p>loose text</p><p>After</p>' === $folded, 'A folded section is shown open without repeating its heading, loose text becomes a paragraph, and icons go.' );
$players = AI_Chat_Bedrock_WeChat_Drafts::without_players( '<figure class="wp-block-video"><video controls src="https://cdn.test/a.mp4" poster="https://cdn.test/poster.jpg"></video><figcaption>Lesson</figcaption></figure><p>After</p><figure class="wp-block-embed is-type-video"><div><iframe src="https://player.bilibili.com/x"></iframe></div></figure>' );
check_drafts( 2 === substr_count( $players, 'Watch this lesson\'s video on the site' ) && false !== strpos( $players, '<img src="https://cdn.test/poster.jpg"' ) && false === strpos( $players, '<video' ) && false === strpos( $players, '<iframe' ) && false !== strpos( $players, '<p>After</p>' ), 'A video or embedded player becomes its poster and a note to insert the video in WeChat.' );

drafts_reset();
$png                                               = base64_decode( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=' );
$GLOBALS['aicfab_remote']['https://cdn.test/poster.png'] = $png;
$GLOBALS['aicfab_remote']['https://cdn.test/fake.jpg']   = 'not an image at all';
$GLOBALS['aicfab_posts'][6]                        = new WP_Post( array( 'ID' => 6, 'post_title' => 'Video lesson', 'thumbnail' => 7, 'post_content' => '<figure class="wp-block-video"><video src="https://cdn.test/a.mp4" poster="https://cdn.test/poster.png"></video></figure><p>Text</p><img src="https://cdn.test/fake.jpg"><img src="http://cdn.test/poster.png">' ) );
$GLOBALS['aicfab_deleted']                         = array();
$article                                           = AI_Chat_Bedrock_WeChat_Drafts::article( $GLOBALS['aicfab_posts'][6], $GLOBALS['aicfab_options'] );
check_drafts( 1 === substr_count( $article['content'], '<img src="http://mmbiz.qpic.cn/img/' ) && false !== strpos( $article['content'], 'Watch this lesson\'s video on the site' ), 'A poster on a CDN is fetched and uploaded to WeChat; a file that is not an image, and plain http, are not.' );
check_drafts( 1 === count( $GLOBALS['aicfab_deleted'] ) && ! file_exists( $GLOBALS['aicfab_deleted'][0] ), 'The fetched file is deleted after the upload.' );
drafts_reset();

// --- Videos uploaded to WeChat, quizzes, and keeping drafts current -------------------------

check_drafts( 'wxv_3712345678901234567' === AI_Chat_Bedrock_WeChat_Drafts::clean_video( ' wxv_3712345678901234567 ' ) && '' === AI_Chat_Bedrock_WeChat_Drafts::clean_video( 'https://evil.test/"><script>' ), 'A WeChat video ID is wxv_ and letters or digits.' );
$_POST = array( 'aicfab_wechat_video_nonce' => 'good', 'aicfab_wechat_video' => 'wxv_3712345678901234567' );
AI_Chat_Bedrock_WeChat_Drafts::save_video( 6 );
check_drafts( 'wxv_3712345678901234567' === AI_Chat_Bedrock_WeChat_Drafts::video_id( 6 ), 'The video ID entered in the box is kept when the post is saved.' );
$_POST = array( 'aicfab_wechat_video_nonce' => 'forged', 'aicfab_wechat_video' => '' );
AI_Chat_Bedrock_WeChat_Drafts::save_video( 6 );
check_drafts( '' !== AI_Chat_Bedrock_WeChat_Drafts::video_id( 6 ), 'Not without the box\'s nonce.' );
$_POST = array();
$GLOBALS['aicfab_remote']['https://cdn.test/poster.png'] = base64_decode( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=' );
$GLOBALS['aicfab_posts'][6] = new WP_Post( array( 'ID' => 6, 'post_title' => 'Video lesson', 'thumbnail' => 7, 'post_content' => '<figure class="wp-block-video"><video src="https://cdn.test/a.mp4" poster="https://cdn.test/poster.png"></video></figure><p>Text</p><video src="https://cdn.test/b.mp4"></video><ul><li><a href="https://cdn.test/quiz.html">互动小测（5 题）</a></li><li><a href="https://cdn.test/lab/">浏览器实验</a></li></ul><p><a href="https://cdn.test/quiz.html">Take the quiz</a></p><p>See <a href="/a">one</a> and <a href="/b">two</a>.</p>' ) );
$html = AI_Chat_Bedrock_WeChat_Drafts::content( $GLOBALS['aicfab_posts'][6], array( 'app_id' => AICFAB_APP_ID, 'secret' => AICFAB_SECRET, 'cache' => 'aicfab_wechat_access' ) );
check_drafts( 1 === substr_count( $html, '<iframe class="video_iframe rich_pages" data-vidtype="2" data-mpvid="wxv_3712345678901234567"' ) && false !== strpos( $html, 'vid=wxv_3712345678901234567' ) && false !== strpos( $html, 'If the video does not show' ), 'With a video ID, the first video is WeChat\'s own player, with a line for when it does not show.' );
check_drafts( 1 === substr_count( $html, 'Watch this lesson\'s video on the site' ) && false === strpos( $html, '[[aicfab' ), 'A further video still points readers to the site.' );
check_drafts( false !== strpos( $html, '互动小测（5 题）</li><li style="margin:0 0 8px;line-height:1.75;font-size:16px;color:#333;">浏览器实验</li></ul><p style="margin:0 0 16px;line-height:1.75;font-size:16px;color:#333;">(tap "Read more" at the end to open it)</p>' ), 'A list of links, such as a quiz and a lab, is followed once by where to open them.' );
check_drafts( false !== strpos( $html, 'Take the quiz (tap "Read more" at the end to open it)</p>' ) && false !== strpos( $html, 'See one and two.</p>' ), 'A link that is a whole paragraph gets the hint; links within a sentence do not.' );

drafts_reset();
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_sync' => true, 'wechat_drafts_category' => 99 ) );
AI_Chat_Bedrock_Distribution::record( 2, array( 'platform' => 'wechat', 'item_id' => 'CURRENT_D1', 'status' => 'planned', 'version' => 'idx:0' ), 'wechat' );
AI_Chat_Bedrock_Distribution::record( 4, array( 'platform' => 'wechat', 'item_id' => 'CURRENT_D2', 'status' => 'planned', 'version' => 'idx:0' ), 'wechat' );
$GLOBALS['aicfab_posts'][2]->post_content     = '<p>' . str_repeat( '新增小测。', 200 ) . '</p><img src="https://example.test/wp-content/uploads/2026/10/arm.png" alt="">';
$GLOBALS['aicfab_posts'][2]->post_modified_gmt = gmdate( 'Y-m-d H:i:s', time() - 60 );
foreach ( array( 2, 4 ) as $aicfab_id ) {
	$GLOBALS['aicfab_meta'][ $aicfab_id ][ AI_Chat_Bedrock_Distribution::META ][0]['updated_at'] = time() - 3600;
}
$GLOBALS['aicfab_posts'][2]->thumbnail         = 7;
drafts_local_article( 2, array( 'html' => '<p>' . str_repeat( '新增小测。', 200 ) . '</p><img src="attachment:10" alt="">' ) );
drafts_review( 2 );
AI_Chat_Bedrock_WeChat_Drafts::run();
$updates = array_values( array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'draft/update' === $c['path']; } ) );
check_drafts( 1 === count( $updates ) && false !== strpos( $updates[0]['body'], 'CURRENT_D1' ) && false !== strpos( $updates[0]['body'], '新增小测' ), 'A scheduled run replaces the article of a draft whose post changed, as when a quiz is added.' );
$GLOBALS['aicfab_http'] = array();
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() === array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'draft/update' === $c['path']; } ), 'An unchanged post is left alone on the next run.' );

// The post changes again, but its owner has edited the draft in WeChat since.
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_sync' => true, 'wechat_drafts_notify' => true, 'wechat_drafts_category' => 99 ) );
$aicfab_sent = AI_Chat_Bedrock_WeChat_Drafts::draft_of( 2 );
$GLOBALS['aicfab_posts'][2]->post_modified_gmt = gmdate( 'Y-m-d H:i:s', $aicfab_sent['updated_at'] + 600 );
$GLOBALS['aicfab_replies']['draft/batchget']   = array( '{"total_count":1,"item_count":1,"item":[{"media_id":"' . $aicfab_sent['media_id'] . '","update_time":' . ( $aicfab_sent['updated_at'] + 300 ) . '}]}' );
$GLOBALS['aicfab_http']                        = array();
$GLOBALS['aicfab_mail']                        = array();
function get_edit_post_link( $id, $context ) {
	return 'https://example.test/wp-admin/post.php?post=' . $id . '&action=edit';
}
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() === array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'draft/update' === $c['path']; } ), 'A draft edited in WeChat after it was sent is not replaced.' );
check_drafts( 1 === count( $GLOBALS['aicfab_mail'] ) && false !== strpos( $GLOBALS['aicfab_mail'][0]['body'], 'post.php?post=2' ) && false !== strpos( $GLOBALS['aicfab_mail'][0]['body'], 'were not replaced' ), 'The site is emailed which posts changed while their drafts hold edits.' );
$GLOBALS['aicfab_replies']['draft/batchget'] = array( '{"total_count":1,"item_count":1,"item":[{"media_id":"' . $aicfab_sent['media_id'] . '","update_time":' . ( $aicfab_sent['updated_at'] + 300 ) . '}]}' );
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( 1 === count( $GLOBALS['aicfab_mail'] ), 'Once for each change of the post.' );
$GLOBALS['aicfab_replies']['draft/batchget'] = array( '{"errcode":-1,"errmsg":"system error"}' );
$aicfab_cache = new ReflectionProperty( 'AI_Chat_Bedrock_WeChat_Drafts', 'draft_times' );
if ( PHP_VERSION_ID < 80100 ) {
	$aicfab_cache->setAccessible( true );
}
$aicfab_cache->setValue( null, null );
check_drafts( 'unknown' === AI_Chat_Bedrock_WeChat_Drafts::draft_state( $aicfab_sent, $GLOBALS['aicfab_options'] ) && true === AI_Chat_Bedrock_WeChat_Drafts::edited_in_wechat( $aicfab_sent, $GLOBALS['aicfab_options'] ), 'When WeChat cannot say, nothing is replaced on a guess.' );
$aicfab_cache->setValue( null, array( $aicfab_sent['media_id'] => $aicfab_sent['updated_at'] + 30 ) );
check_drafts( false === AI_Chat_Bedrock_WeChat_Drafts::edited_in_wechat( $aicfab_sent, $GLOBALS['aicfab_options'] ), 'The update the plugin itself made is not taken for an edit.' );

// WeChat unreachable on a run: nothing replaced, nobody told of edits that may not exist.
$GLOBALS['aicfab_posts'][2]->post_modified_gmt = gmdate( 'Y-m-d H:i:s', $aicfab_sent['updated_at'] + 900 );
$GLOBALS['aicfab_replies']['draft/batchget']   = array( '{"errcode":40164,"errmsg":"invalid ip 198.51.100.9, not in whitelist"}' );
$GLOBALS['aicfab_http']                        = array();
$GLOBALS['aicfab_mail']                        = array();
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() === array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'draft/update' === $c['path'] || 'draft/add' === $c['path']; } ) && array() === $GLOBALS['aicfab_mail'] && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::status_summary(), '198.51.100.9' ), 'When WeChat cannot be asked, nothing is replaced, no edit is claimed, and the reason is shown.' );

// The draft was published (or deleted) in WeChat: it is not made again when the post changes.
$GLOBALS['aicfab_replies']['draft/batchget'] = array( '{"total_count":0,"item_count":0,"item":[]}' );
$GLOBALS['aicfab_http']                      = array();
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_after = AI_Chat_Bedrock_Distribution::entries( 2 );
check_drafts( array() === array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'draft/update' === $c['path'] || 'draft/add' === $c['path']; } ) && 'planned' === $aicfab_after[0]['status'] && null !== AI_Chat_Bedrock_WeChat_Drafts::draft_of( 2 ) && AI_Chat_Bedrock_WeChat_Drafts::sent( 2 ) && 'wx_reconcile' === get_option( AI_Chat_Bedrock_WeChat_Drafts::STATUS_OPTION )['error'], 'A missing native draft is held for reconciliation; its original record is preserved without inferring publication.' );
drafts_settings();
drafts_reset();

// --- When WeChat refuses --------------------------------------------------------------------

drafts_reset();
$GLOBALS['aicfab_replies']['stable_token'] = array( '{"errcode":40164,"errmsg":"invalid ip 198.51.100.7 ipv6 ::ffff:198.51.100.7, not in whitelist rid: 9"}' );
$refused                                   = AI_Chat_Bedrock_WeChat_Drafts::create( array( 2 ), null, 'manual' );
check_drafts( is_wp_error( $refused ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::status_summary(), 'Add it to the IP whitelist' ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::status_summary(), '198.51.100.7' ), 'An address WeChat refuses is named, with where to add it.' );
check_drafts( ! AI_Chat_Bedrock_WeChat_Drafts::sent( 2 ), 'Nothing is recorded when the draft fails.' );
check_drafts( false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::describe( new WP_Error( 'wx_48001' ) ), 'may not use' ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::describe( new WP_Error( 'wx_40125' ) ), 'AppSecret' ), 'Other refusals say what to do.' );

// --- Featured posts and the schedule --------------------------------------------------------

drafts_reset();
AI_Chat_Bedrock_Distribution::record( 2, array( 'platform' => 'wechat', 'item_id' => 'OLDDRAFT123', 'status' => 'public' ), 'wechat' );
$GLOBALS['aicfab_posts'][5] = $long;
drafts_local_article();
drafts_local_article( 5 );
drafts_review( 1 );
drafts_review( 5 );
$ids                        = AI_Chat_Bedrock_WeChat_Drafts::candidates();
check_drafts( array( 5, 1 ) === $ids, 'Candidates are the newest public posts with a cover and enough text, not sent before.' );
$GLOBALS['aicfab_posts'][3]->post_content = '<p>' . str_repeat( '字', 900 ) . '</p>';
$GLOBALS['aicfab_posts'][31] = new WP_Post( array( 'ID' => 31, 'post_title' => 'Brief', 'thumbnail' => 7, 'post_content' => '<p>Two lines.</p>' ) );
drafts_local_article( 31, array( 'html' => '<p>Two lines.</p>' ) );
check_drafts( 'edition_missing' === AI_Chat_Bedrock_WeChat_Drafts::shortfall( $GLOBALS['aicfab_posts'][3] ) && 'too_short' === AI_Chat_Bedrock_WeChat_Drafts::shortfall( $GLOBALS['aicfab_posts'][31] ) && '' === AI_Chat_Bedrock_WeChat_Drafts::shortfall( $long ), 'The schedule holds missing editions and short editorial text.' );
foreach ( array( 599 => 'too_short', 600 => 'review_missing' ) as $length => $reason ) {
	drafts_local_article( 31, array( 'html' => '<p>' . str_repeat( '&#97;', $length ) . str_repeat( '&nbsp;', 100 ) . '</p>' ) );
	check_drafts( $reason === AI_Chat_Bedrock_WeChat_Drafts::shortfall( $GLOBALS['aicfab_posts'][31] ), 'Editorial text threshold counts decoded readable characters, excluding entity whitespace: ' . $length );
}
check_drafts( 4 === $GLOBALS['aicfab_queries'][0]['cat'] && isset( $GLOBALS['aicfab_queries'][0]['date_query'] ) && 'publish' === $GLOBALS['aicfab_queries'][0]['post_status'], 'Only the featured category, recent and published.' );

AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() === $GLOBALS['aicfab_http'], 'Nothing runs while the schedule is off.' );
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_notify' => true, 'wechat_drafts_count' => 2 ) );
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() === AI_Chat_Bedrock_WeChat_Drafts::daily_candidates() && ! in_array( 'draft/add', drafts_paths(), true ) && ! empty( get_option( AI_Chat_Bedrock_WeChat_Drafts::STATUS_OPTION )['nothing'] ) && array() === $GLOBALS['aicfab_mail'], 'With no post picked for the day, a scheduled run makes no draft, however many posts qualify.' );
$aicfab_pick = drafts_pick( 5 );
check_drafts( ! is_wp_error( $aicfab_pick ) && 5 === $aicfab_pick['post_id'] && AI_Chat_Bedrock_WeChat_Drafts::today() === $aicfab_pick['date'] && array( 5 ) === AI_Chat_Bedrock_WeChat_Drafts::daily_candidates(), 'The day\'s pick is the scheduled run\'s one candidate.' );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_adds = array_values( array_filter( $GLOBALS['aicfab_http'], function ( $c ) { return 'draft/add' === $c['path']; } ) );
$aicfab_firsts = array_map( function ( $c ) { return json_decode( $c['body'], true )['articles']; }, $aicfab_adds );
check_drafts( 1 === count( $aicfab_adds ) && 1 === count( $aicfab_firsts[0] ) && 'Long' === $aicfab_firsts[0][0]['title'], 'A scheduled run sends the picked post as a draft of its own; the other qualified post waits for a day of its own.' );
check_drafts( 1 === count( $GLOBALS['aicfab_mail'] ) && 'owner@example.test' === $GLOBALS['aicfab_mail'][0]['to'] && false !== strpos( $GLOBALS['aicfab_mail'][0]['body'], '· Long' ) && false !== strpos( $GLOBALS['aicfab_mail'][0]['body'], 'mp.weixin.qq.com' ), 'The site is emailed to check and publish them.' );
$GLOBALS['aicfab_posts'] = array_intersect_key( $GLOBALS['aicfab_posts'], array( 2 => 1, 4 => 1 ) );
$calls                   = count( $GLOBALS['aicfab_http'] );
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( count( $GLOBALS['aicfab_http'] ) === $calls && ! empty( get_option( AI_Chat_Bedrock_WeChat_Drafts::STATUS_OPTION )['nothing'] ) && 1 === count( $GLOBALS['aicfab_mail'] ), 'With nothing new, nothing is sent and nobody is emailed.' );

drafts_settings( array( 'wechat_drafts_schedule' => 'weekly' ) );
AI_Chat_Bedrock_WeChat_Drafts::sync_schedule();
$cron = $GLOBALS['aicfab_cron'][ AI_Chat_Bedrock_WeChat_Drafts::CRON ];
check_drafts( 'weekly' === $cron[1] && $cron[0] > time() && $cron[0] - time() <= DAY_IN_SECONDS, 'The schedule is set, starting at the next 9:00.' );
drafts_settings( array( 'wechat_drafts_schedule' => 'daily' ) );
AI_Chat_Bedrock_WeChat_Drafts::sync_schedule();
check_drafts( 'daily' === $GLOBALS['aicfab_cron'][ AI_Chat_Bedrock_WeChat_Drafts::CRON ][1], 'A changed schedule replaces the old one.' );
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_enabled' => false ) );
AI_Chat_Bedrock_WeChat_Drafts::sync_schedule();
check_drafts( ! isset( $GLOBALS['aicfab_cron'][ AI_Chat_Bedrock_WeChat_Drafts::CRON ] ), 'Turning drafts off removes the schedule.' );
drafts_settings();

// --- One run at a time ------------------------------------------------------------------------

drafts_reset();
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_count' => 2 ) );
$GLOBALS['aicfab_posts'][5] = $long;
drafts_local_article();
drafts_local_article( 5 );
drafts_review( 1 );
drafts_review( 5 );
drafts_pick( 1 );
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::LOCK_OPTION ] = time() + 600;
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() === $GLOBALS['aicfab_http'], 'A run while another holds the lock does nothing, so no post gets two drafts.' );
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::LOCK_OPTION ] = time() - 1;
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() !== $GLOBALS['aicfab_http'] && ! isset( $GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::LOCK_OPTION ] ), 'A lock left by a run that died is taken over once expired, and released after.' );
drafts_settings();
drafts_reset();

// --- The day's one curated article ------------------------------------------------------------

// Days are Asia/Singapore dates, whatever the site's timezone setting.
check_drafts( '2026-01-01' === AI_Chat_Bedrock_WeChat_Drafts::today( 1767283199 ) && '2026-01-02' === AI_Chat_Bedrock_WeChat_Drafts::today( 1767283200 ) && 1 === preg_match( '/^\d{4}-\d{2}-\d{2}$/', AI_Chat_Bedrock_WeChat_Drafts::today() ), 'The daily limit turns over at midnight Singapore time.' );

drafts_reset();
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_count' => 2 ) );
$GLOBALS['aicfab_posts'][5] = $long;
drafts_local_article();
drafts_local_article( 5 );
drafts_review( 1 );
drafts_review( 5 );
$drafts = new AI_Chat_Bedrock_WeChat_Drafts();
$aicfab_today = AI_Chat_Bedrock_WeChat_Drafts::today();

// Picking: only a qualifying post, bound to its current review, one per account and day.
$aicfab_wrong = drafts_pick( 1, array( 'review_digest' => str_repeat( '1', 64 ) ) );
$aicfab_unreviewed = drafts_pick( 2 );
$aicfab_short = drafts_pick( 1, array( 'reason' => 'too short' ) );
check_drafts( is_wp_error( $aicfab_wrong ) && 'review_changed' === $aicfab_wrong->get_error_code() && 409 === $aicfab_wrong->get_error_data()['status'] && is_wp_error( $aicfab_unreviewed ) && 'edition_missing' === $aicfab_unreviewed->get_error_code() && is_wp_error( $aicfab_short ) && 'pick_invalid' === $aicfab_short->get_error_code() && null === AI_Chat_Bedrock_WeChat_Drafts::pick_for( AICFAB_APP_ID, $aicfab_today ), 'A pick needs the current review digest, a qualifying post and a real reason; none of these is recorded.' );
$aicfab_pick = drafts_pick( 5 );
$aicfab_other = drafts_pick( 1 );
$aicfab_again = drafts_pick( 5 );
check_drafts( ! is_wp_error( $aicfab_pick ) && 5 === $aicfab_pick['post_id'] && $aicfab_today === $aicfab_pick['date'] && AICFAB_APP_ID === $aicfab_pick['account'] && 'editorial-fixture-picker' === $aicfab_pick['pick_identity'] && 1 === $aicfab_pick['picked_by_user_id'] && is_wp_error( $aicfab_other ) && 'pick_taken' === $aicfab_other->get_error_code() && ! is_wp_error( $aicfab_again ) && 5 === $aicfab_again['post_id'], 'One post is picked per account and day; picking it again is harmless, another post is refused.' );
check_drafts( 5 === $drafts->ability_get_review( array( 'post_id' => 5 ) )['pick']['post_id'] && null === $drafts->ability_get_review( array( 'post_id' => 1 ) )['pick'] && array() === $GLOBALS['aicfab_http'], 'The review read shows the pick; picking contacts WeChat for nothing.' );
check_drafts( false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::daily_summary(), $aicfab_today ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::daily_summary(), 'post 5 is picked' ), 'The settings screen names the day and the pick.' );

// A pick whose post changed is no longer the candidate: no draft, no fallback to another post.
$GLOBALS['aicfab_posts'][5]->post_content .= '<p>Edited after the pick.</p>';
check_drafts( array() === AI_Chat_Bedrock_WeChat_Drafts::daily_candidates(), 'A picked post that changed is not drafted on the old pick.' );
$GLOBALS['aicfab_posts'][5]->post_content = $long->post_content = str_replace( '<p>Edited after the pick.</p>', '', $GLOBALS['aicfab_posts'][5]->post_content );
drafts_local_article( 5 );
drafts_review( 5 );
drafts_pick( 5 );

// Every way of making a draft shares the day: schedule, editor and agent.
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_day = AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ];
check_drafts( 1 === count( array_filter( drafts_paths(), function ( $p ) { return 'draft/add' === $p; } ) ) && 'accepted' === $aicfab_day['status'] && array( 5 ) === $aicfab_day['post_ids'] && 'schedule' === $aicfab_day['source'] && AI_Chat_Bedrock_WeChat_Drafts::sent( 5 ) && $aicfab_day['media_id'] === AI_Chat_Bedrock_WeChat_Drafts::draft_of( 5 )['media_id'], 'The scheduled run takes the day: reserved before the draft is sent, accepted with WeChat\'s media_id.' );
$calls = count( $GLOBALS['aicfab_http'] );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_manual = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
$aicfab_agent = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
check_drafts( count( $GLOBALS['aicfab_http'] ) === $calls && is_wp_error( $aicfab_manual ) && 'wx_daily_done' === $aicfab_manual->get_error_code() && is_wp_error( $aicfab_agent ) && 'wx_daily_done' === $aicfab_agent->get_error_code() && ! AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ), 'Another run, the editor and an agent make no second draft that day, and upload nothing trying.' );
check_drafts( false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::daily_summary(), 'accepted' ), 'The screen shows the day\'s draft.' );

// A concurrent reservation: whoever holds the lock wins, the other makes nothing.
drafts_new_day();
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_LOCK ] = ( time() + 60 ) . '|held';
$aicfab_busy = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( is_wp_error( $aicfab_busy ) && 'wx_daily_busy' === $aicfab_busy->get_error_code() && count( $GLOBALS['aicfab_http'] ) === $calls, 'While another request holds the day\'s lock, nothing is reserved or sent.' );
unset( $GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_LOCK ] );

// A day left reserved by a run that died before saving WeChat's answer holds the day, and every
// later day, until the owner has looked.
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION ] = array( 'drafts' => array( AICFAB_APP_ID => array( $aicfab_today => array( 'status' => 'reserved', 'post_ids' => array( 1 ), 'source' => 'agent', 'at' => time() - 3600 ) ) ) );
$aicfab_crashed = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( is_wp_error( $aicfab_crashed ) && 'wx_daily_done' === $aicfab_crashed->get_error_code() && AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ) && array() === AI_Chat_Bedrock_WeChat_Drafts::daily_candidates(), 'A reservation without an answer holds the day, and its post counts as sent.' );
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION ] = array( 'drafts' => array( AICFAB_APP_ID => array( '2001-01-01' => array( 'status' => 'reserved', 'post_ids' => array( 7 ), 'source' => 'agent', 'at' => 978307200 ) ) ) );
$aicfab_old = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( is_wp_error( $aicfab_old ) && 'wx_daily_unknown' === $aicfab_old->get_error_code() && 'wx_daily_unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, $aicfab_today ) && count( $GLOBALS['aicfab_http'] ) === $calls && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::daily_summary(), 'no known result' ), 'An earlier day without an answer holds later days too; time does not settle it.' );

// A lost answer: the draft may exist in WeChat, so the post counts as sent and nothing retries.
drafts_new_day();
drafts_pick( 1 );
$GLOBALS['aicfab_replies']['draft/add'] = array( 'gateway timeout, not JSON' );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_day = AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ];
check_drafts( 'unknown' === $aicfab_day['status'] && array( 1 ) === $aicfab_day['post_ids'] && 'wx_http' === $aicfab_day['code'] && AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ) && null === AI_Chat_Bedrock_WeChat_Drafts::draft_of( 1 ), 'A draft request without an answer is unknown: the post counts as sent, no record claims a draft.' );
$calls = count( $GLOBALS['aicfab_http'] );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_retry = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
check_drafts( count( $GLOBALS['aicfab_http'] ) === $calls && is_wp_error( $aicfab_retry ) && 'wx_daily_done' === $aicfab_retry->get_error_code(), 'Nothing retries a draft whose answer was lost.' );

// The owner reconciles from the draft box: accepted only when that draft holds the reviewed article.
$aicfab_reconcile_input = array( 'date' => $aicfab_today, 'outcome' => 'accepted', 'media_id' => 'RECOVERED_DRAFT_1', 'evidence' => 'Draft box opened in the Official Accounts Platform; one draft dated today.' );
$GLOBALS['aicfab_caps']['manage_options'] = false;
$aicfab_denied = $drafts->ability_reconcile( $aicfab_reconcile_input );
$GLOBALS['aicfab_caps']['manage_options'] = true;
$GLOBALS['aicfab_replies']['draft/get'] = array( '{"news_item":[{"title":"Some other article","content_source_url":"https://example.test/?p=77"}]}' );
$aicfab_differs = $drafts->ability_reconcile( $aicfab_reconcile_input );
check_drafts( is_wp_error( $aicfab_denied ) && 'forbidden' === $aicfab_denied->get_error_code() && is_wp_error( $aicfab_differs ) && 'draft_differs' === $aicfab_differs->get_error_code() && 'unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'] && ! AI_Chat_Bedrock_WeChat_Drafts::draft_of( 1 ), 'Reconciling needs the owner, and a draft that does not match the reviewed article settles nothing.' );
$aicfab_title = AI_Chat_Bedrock_WeChat_Drafts::title( get_the_title( 1 ) );
$GLOBALS['aicfab_replies']['draft/get'] = array( '{"news_item":[{"title":"' . $aicfab_title . '","content_source_url":"https://example.test/?p=1"},{"title":"A second article","content_source_url":"https://example.test/?p=2"}]}' );
$aicfab_more = $drafts->ability_reconcile( $aicfab_reconcile_input );
$GLOBALS['aicfab_replies']['draft/get'] = array( '{"news_item":[{"title":"' . $aicfab_title . '","content_source_url":"https://example.test/?p=77"}]}' );
$aicfab_elsewhere = $drafts->ability_reconcile( $aicfab_reconcile_input );
check_drafts( is_wp_error( $aicfab_more ) && 'draft_differs' === $aicfab_more->get_error_code() && is_wp_error( $aicfab_elsewhere ) && 'draft_differs' === $aicfab_elsewhere->get_error_code() && 'unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'], 'A draft with more articles than the day\'s, or the right title over another post\'s address, settles nothing.' );
$GLOBALS['aicfab_replies']['draft/get'] = array( drafts_native_copy( array( 'content' => '<p>Same title and address, other text.</p>' ) ) );
$aicfab_other_text = $drafts->ability_reconcile( $aicfab_reconcile_input );
check_drafts( is_wp_error( $aicfab_other_text ) && 'draft_differs' === $aicfab_other_text->get_error_code() && 'unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'] && ! AI_Chat_Bedrock_WeChat_Drafts::draft_of( 1 ), 'A draft with the right title and address but other text is not the reviewed article: nothing is adopted.' );
$GLOBALS['aicfab_replies']['draft/get'] = array( drafts_native_copy() );
$aicfab_settled = $drafts->ability_reconcile( $aicfab_reconcile_input );
check_drafts( ! is_wp_error( $aicfab_settled ) && 'accepted' === $aicfab_settled['status'] && 'RECOVERED_DRAFT_1' === $aicfab_settled['media_id'] && 'RECOVERED_DRAFT_1' === AI_Chat_Bedrock_WeChat_Drafts::draft_of( 1 )['media_id'] && AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ) && 'wx_daily_done' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, $aicfab_today ) && '' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, '2099-01-01' ) && 'draft/get' === end( $GLOBALS['aicfab_http'] )['path'], 'A matching draft is adopted into the post\'s record; the day is done and later days are free; only a read went to WeChat.' );
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION ]['drafts'][ AICFAB_APP_ID ]['2001-01-01'] = array( 'status' => 'unknown', 'post_ids' => array( 5 ), 'source' => 'schedule', 'at' => 978307200, 'code' => 'wx_timeout' );
$aicfab_not_landed = $drafts->ability_reconcile( array( 'date' => '2001-01-01', 'outcome' => 'not-landed', 'evidence' => 'Draft box opened in the Official Accounts Platform; no draft of that day.' ) );
$aicfab_nothing = $drafts->ability_reconcile( array( 'date' => '2001-01-02', 'outcome' => 'not-landed', 'evidence' => 'Draft box opened in the Official Accounts Platform; no draft of that day.' ) );
check_drafts( ! is_wp_error( $aicfab_not_landed ) && 'not-landed' === $aicfab_not_landed['status'] && '' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, '2099-01-01' ) && is_wp_error( $aicfab_nothing ) && 'nothing_to_reconcile' === $aicfab_nothing->get_error_code(), 'An owner can clear a day WeChat shows nothing for; a day with nothing unknown has nothing to reconcile.' );

// WeChat refusing the draft made nothing: the day stays open.
drafts_reset();
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_count' => 2 ) );
$GLOBALS['aicfab_posts'][5] = $long;
drafts_local_article( 5 );
drafts_review( 5 );
drafts_pick( 5 );
$GLOBALS['aicfab_replies']['draft/add'] = array( '{"errcode":45009,"errmsg":"api freq out of limit"}' );
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( 'refused' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'] && '' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, $aicfab_today ) && ! AI_Chat_Bedrock_WeChat_Drafts::sent( 5 ), 'An errcode is a known refusal: the day is open and the post is not sent.' );
$aicfab_after = AI_Chat_Bedrock_WeChat_Drafts::create( array( 5 ), null, 'manual' );
check_drafts( ! is_wp_error( $aicfab_after ) && 'accepted' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'], 'So the editor can still send the day\'s draft.' );

// Drafts made outside the plugin: the owner records them, and the post is never picked or drafted again.
drafts_new_day();
AI_Chat_Bedrock_Distribution::record( 2, array( 'platform' => 'wechat', 'item_id' => 'HISTORICAL_OUTSIDE_1', 'status' => 'submitted', 'note' => 'Sent before the plugin; result unknown.' ), 'manual' );
drafts_local_article( 2, array( 'html' => '<p>' . str_repeat( '机器人实验。', 140 ) . '</p><img src="attachment:8" alt="Robot">' ) );
drafts_review( 2 );
$aicfab_history = drafts_pick( 2 );
check_drafts( AI_Chat_Bedrock_WeChat_Drafts::sent( 2 ) && null === AI_Chat_Bedrock_WeChat_Drafts::draft_of( 2 ) && is_wp_error( $aicfab_history ) && 'already_sent' === $aicfab_history->get_error_code() && ! in_array( 2, AI_Chat_Bedrock_WeChat_Drafts::candidates(), true ), 'A recorded outside draft keeps its post out of picks and drafts, without the plugin touching that draft.' );


// --- The day's record under contention (R58-1..4) ----------------------------------------------

function drafts_fresh_day( $long ) {
	drafts_reset();
	drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_count' => 2 ) );
	$GLOBALS['aicfab_posts'][5] = $long;
	drafts_local_article();
	drafts_local_article( 5 );
	drafts_review( 1 );
	drafts_review( 5 );
}

// Reconciliation keeps out of a ledger another request holds, like every other ledger write.
drafts_fresh_day( $long );
$GLOBALS['aicfab_replies']['draft/add'] = array( 'lost answer, not JSON' );
$aicfab_unknown = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
$aicfab_held = ( time() + 120 ) . '|independent-writer-holder';
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_LOCK ] = $aicfab_held;
$aicfab_not_landed_input = array( 'date' => $aicfab_today, 'outcome' => 'not-landed', 'evidence' => 'Draft box opened in the Official Accounts Platform; no draft of that day.' );
$aicfab_locked_out = $drafts->ability_reconcile( $aicfab_not_landed_input );
check_drafts( is_wp_error( $aicfab_unknown ) && 'unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'] && is_wp_error( $aicfab_locked_out ) && 'wx_daily_busy' === $aicfab_locked_out->get_error_code() && 'unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'] && $aicfab_held === get_option( AI_Chat_Bedrock_WeChat_Drafts::DAILY_LOCK ), 'While another request holds the ledger, the owner\'s reconciliation waits its turn and changes nothing.' );
unset( $GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_LOCK ] );

// A reservation a writer is still working on cannot be cleared from under it: while the first
// draft/add is in flight, the owner's not-landed is refused and a second create finds the day taken.
drafts_fresh_day( $long );
$aicfab_inner = array();
$GLOBALS['aicfab_on_http'] = function ( $path ) use ( &$aicfab_inner, $drafts, $aicfab_not_landed_input ) {
	if ( 'draft/add' !== $path ) {
		return;
	}
	unset( $GLOBALS['aicfab_on_http'] );
	$entry = AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ AI_Chat_Bedrock_WeChat_Drafts::today() ];
	$aicfab_inner['reserved'] = 'reserved' === $entry['status'] && isset( $entry['attempt'], $entry['payload'][0]['text_sha256'] );
	$aicfab_inner['reconcile'] = $drafts->ability_reconcile( $aicfab_not_landed_input );
	$aicfab_inner['second'] = AI_Chat_Bedrock_WeChat_Drafts::create( array( 5 ), null, 'manual' );
};
$aicfab_first = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'agent' );
$aicfab_day = AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ];
check_drafts( $aicfab_inner['reserved'] && is_wp_error( $aicfab_inner['reconcile'] ) && 'reservation_live' === $aicfab_inner['reconcile']->get_error_code() && is_wp_error( $aicfab_inner['second'] ) && 'wx_daily_done' === $aicfab_inner['second']->get_error_code() && ! is_wp_error( $aicfab_first ) && 1 === count( array_filter( drafts_paths(), function ( $p ) { return 'draft/add' === $p; } ) ) && 'accepted' === $aicfab_day['status'] && array( 1 ) === $aicfab_day['post_ids'], 'A live reservation is neither reconciled away nor taken over: one draft/add, and the day settles to the writer that made it.' );

// A reservation whose writer died is the owner's to clear, but only after the grace period.
drafts_fresh_day( $long );
$GLOBALS['aicfab_store'][ AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION ] = array( 'drafts' => array( AICFAB_APP_ID => array( $aicfab_today => array( 'status' => 'reserved', 'attempt' => 'dead0000dead0000', 'post_ids' => array( 1 ), 'source' => 'agent', 'at' => time() - AI_Chat_Bedrock_WeChat_Drafts::DAILY_GRACE - 1 ) ) ) );
$aicfab_dead_accepted = $drafts->ability_reconcile( array( 'date' => $aicfab_today, 'outcome' => 'accepted', 'media_id' => 'SOMETHING_IN_THE_BOX', 'evidence' => 'Draft box opened in the Official Accounts Platform; one draft dated today.' ) );
$aicfab_dead_cleared = $drafts->ability_reconcile( $aicfab_not_landed_input );
check_drafts( is_wp_error( $aicfab_dead_accepted ) && 'reconcile_unbound' === $aicfab_dead_accepted->get_error_code() && ! in_array( 'draft/get', drafts_paths(), true ) && ! is_wp_error( $aicfab_dead_cleared ) && 'not-landed' === $aicfab_dead_cleared['status'] && '' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, $aicfab_today ), 'A dead reservation that never asked WeChat anything cannot be recorded as accepted, and the owner clears it after the grace period.' );

// A reservation the database did not keep sends nothing: no upload, no draft/add.
drafts_fresh_day( $long );
$calls = count( $GLOBALS['aicfab_http'] );
$GLOBALS['aicfab_option_fail'] = function ( $name ) {
	return AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION === $name;
};
$aicfab_unkept = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'agent' );
unset( $GLOBALS['aicfab_option_fail'] );
check_drafts( is_wp_error( $aicfab_unkept ) && 'wx_daily_store' === $aicfab_unkept->get_error_code() && count( $GLOBALS['aicfab_http'] ) === $calls && ! isset( AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ] ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::describe( $aicfab_unkept ), 'nothing was sent' ), 'When the reservation is not durably stored, nothing is uploaded or sent and the day stays open.' );

// WeChat accepted, but the day's settlement could not be stored: the acceptance is not reported
// as recorded, the post's record keeps the draft, and the day stays reserved for the owner.
drafts_fresh_day( $long );
$GLOBALS['aicfab_option_fail'] = function ( $name, $value ) {
	return AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION === $name && 'accepted' === ( $value['drafts'][ AICFAB_APP_ID ][ AI_Chat_Bedrock_WeChat_Drafts::today() ]['status'] ?? '' );
};
$aicfab_unsettled = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'agent' );
unset( $GLOBALS['aicfab_option_fail'] );
$aicfab_day = AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ];
check_drafts( is_wp_error( $aicfab_unsettled ) && 'wx_settle' === $aicfab_unsettled->get_error_code() && '' !== $aicfab_unsettled->get_error_data()['media_id'] && 'reserved' === $aicfab_day['status'] && AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ) && 'wx_daily_done' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, $aicfab_today ) && 'wx_daily_unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_block( AICFAB_APP_ID, '2099-01-01' ), 'An accepted draft whose settlement failed is reported as unsettled, not as recorded; the day holds until reconciled.' );

// A pick saved by a concurrent request between settlement's read and write survives it.
drafts_fresh_day( $long );
$aicfab_concurrent_pick = null;
$GLOBALS['aicfab_before_option_write'] = function ( $name, $value ) use ( &$aicfab_concurrent_pick ) {
	if ( AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION === $name && 'accepted' === ( $value['drafts'][ AICFAB_APP_ID ][ AI_Chat_Bedrock_WeChat_Drafts::today() ]['status'] ?? '' ) ) {
		unset( $GLOBALS['aicfab_before_option_write'] );
		$aicfab_concurrent_pick = drafts_pick( 5 );
	}
};
$aicfab_settled_draft = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'agent' );
check_drafts( ! is_wp_error( $aicfab_settled_draft ) && is_wp_error( $aicfab_concurrent_pick ) && 'wx_daily_busy' === $aicfab_concurrent_pick->get_error_code() && 'accepted' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'], 'Settlement holds the ledger from read to write, so a pick arriving in between is told to wait rather than being lost.' );
$aicfab_late_pick = drafts_pick( 5 );
check_drafts( ! is_wp_error( $aicfab_late_pick ) && 5 === AI_Chat_Bedrock_WeChat_Drafts::pick_for( AICFAB_APP_ID, $aicfab_today )['post_id'] && 'accepted' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'], 'The pick made afterwards and the settled day both stand.' );

// Reconciliation recognises the frozen draft only: same title and address with other text, or an
// unrelated title once the local edition is gone, settle nothing.
drafts_fresh_day( $long );
$GLOBALS['aicfab_replies']['draft/add'] = array( 'lost answer, not JSON' );
$drafts->ability_create( array( 'post_ids' => array( 5 ) ) );
$aicfab_accept_input = array( 'date' => $aicfab_today, 'outcome' => 'accepted', 'media_id' => 'OFFLINE_RECOVERED', 'evidence' => 'Draft box opened in the Official Accounts Platform; one draft dated today.' );
$GLOBALS['aicfab_replies']['draft/get'] = array( drafts_native_copy( array( 'content' => '<p>Unreviewed changed body: offline negative fixture.</p>' ) ) );
$aicfab_body_differs = $drafts->ability_reconcile( $aicfab_accept_input );
unset( $GLOBALS['aicfab_meta'][5][ AI_Chat_Bedrock_WeChat_Drafts::EDITION_META ] );
$GLOBALS['aicfab_replies']['draft/get'] = array( drafts_native_copy( array( 'title' => 'Unrelated unreviewed title', 'content' => '<p>Different body.</p>' ) ) );
$aicfab_title_differs = $drafts->ability_reconcile( $aicfab_accept_input );
$GLOBALS['aicfab_replies']['draft/get'] = array( drafts_native_copy( array( 'title' => 'Unrelated unreviewed title' ) ) );
$aicfab_title_only = $drafts->ability_reconcile( $aicfab_accept_input );
check_drafts( is_wp_error( $aicfab_body_differs ) && 'draft_differs' === $aicfab_body_differs->get_error_code() && is_wp_error( $aicfab_title_differs ) && 'draft_differs' === $aicfab_title_differs->get_error_code() && is_wp_error( $aicfab_title_only ) && 'draft_differs' === $aicfab_title_only->get_error_code() && 'unknown' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'] && null === AI_Chat_Bedrock_WeChat_Drafts::draft_of( 5 ), 'Other text behind the same title and address, or another title with the edition gone, is not the reviewed draft: nothing is adopted.' );
$GLOBALS['aicfab_replies']['draft/get'] = array( drafts_native_copy() );
$aicfab_frozen_match = $drafts->ability_reconcile( $aicfab_accept_input );
check_drafts( ! is_wp_error( $aicfab_frozen_match ) && 'accepted' === $aicfab_frozen_match['status'] && 'OFFLINE_RECOVERED' === AI_Chat_Bedrock_WeChat_Drafts::draft_of( 5 )['media_id'], 'The draft WeChat rewrote but did not change in text, title or address is the frozen one, even with the local edition gone.' );
check_drafts( 'abc' === AI_Chat_Bedrock_WeChat_Drafts::article_text( "<p>a&nbsp;b</p>\n<img src=\"x\"> <b>c</b><script>no()</script>" ), 'Article text drops markup, entities and whitespace before hashing.' );

// The scheduled run writes the pick as picked: a newer reviewed edition of the picked post is not
// sent on the old pick, before uploads or right before draft/add.
drafts_reset();
drafts_settings( array( 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_count' => 2 ) );
$GLOBALS['aicfab_posts'][5] = $long;
drafts_local_article();
drafts_review( 1 );
drafts_pick( 1 );
$aicfab_selected = AI_Chat_Bedrock_WeChat_Drafts::daily_candidates();
drafts_local_article( 1, array( 'title' => 'Changed edition B' ) );
drafts_review( 1 );
$calls = count( $GLOBALS['aicfab_http'] );
$aicfab_stale = AI_Chat_Bedrock_WeChat_Drafts::create( $aicfab_selected, null, 'schedule' );
check_drafts( array( 1 ) === $aicfab_selected && array() === AI_Chat_Bedrock_WeChat_Drafts::daily_candidates() && is_wp_error( $aicfab_stale ) && 'wx_pick' === $aicfab_stale->get_error_code() && count( $GLOBALS['aicfab_http'] ) === $calls && 'nothing' === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ]['status'] && ! AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ), 'A scheduled write of a post whose review moved on from the pick uploads and sends nothing; the day stays open.' );
drafts_new_day();
drafts_pick( 1 );
$GLOBALS['aicfab_on_http'] = function ( $path ) {
	if ( 0 === strpos( $path, 'material/add_material' ) || 'media/uploadimg' === $path ) {
		unset( $GLOBALS['aicfab_on_http'] );
		drafts_local_article( 1, array( 'title' => 'Changed edition C' ) );
		drafts_review( 1 );
	}
};
$aicfab_moved = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'schedule' );
unset( $GLOBALS['aicfab_on_http'] );
check_drafts( is_wp_error( $aicfab_moved ) && in_array( $aicfab_moved->get_error_code(), array( 'wx_pick', 'wx_review' ), true ) && ! in_array( 'draft/add', drafts_paths(), true ) && ! AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ), 'A pick or review that moves during the uploads stops the scheduled draft before draft/add.' );
drafts_new_day();
drafts_pick( 1 );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_day = AI_Chat_Bedrock_WeChat_Drafts::daily_drafts()[ AICFAB_APP_ID ][ $aicfab_today ];
check_drafts( 'accepted' === $aicfab_day['status'] && 'schedule' === $aicfab_day['source'] && 1 === $aicfab_day['pick']['post_id'] && AI_Chat_Bedrock_WeChat_Drafts::pick_for( AICFAB_APP_ID, $aicfab_today )['review_digest'] === $aicfab_day['pick']['review_digest'] && 'Changed edition C' === drafts_sent_body()['articles'][0]['title'], 'Picked again at its current review, the post is sent, and the day\'s record names the pick it fulfilled.' );
// A pick can be for tomorrow: the content pipeline publishes after 09:00, so its pick feeds the next
// run. Never further than tomorrow; today's and tomorrow's picks are independent; a reader sees both.
drafts_fresh_day( $long );
$aicfab_tomorrow = AI_Chat_Bedrock_WeChat_Drafts::today( time() + DAY_IN_SECONDS );
$aicfab_yesterday = AI_Chat_Bedrock_WeChat_Drafts::today( time() - DAY_IN_SECONDS );
$aicfab_far = AI_Chat_Bedrock_WeChat_Drafts::today( time() + 2 * DAY_IN_SECONDS );
$aicfab_pick_tomorrow = drafts_pick( 5, array( 'date' => $aicfab_tomorrow ) );
$aicfab_pick_past = drafts_pick( 1, array( 'date' => $aicfab_yesterday ) );
$aicfab_pick_far = drafts_pick( 1, array( 'date' => $aicfab_far ) );
$aicfab_pick_bad = drafts_pick( 1, array( 'date' => 'tomorrow' ) );
check_drafts( ! is_wp_error( $aicfab_pick_tomorrow ) && $aicfab_tomorrow === $aicfab_pick_tomorrow['date'] && 5 === AI_Chat_Bedrock_WeChat_Drafts::pick_for( AICFAB_APP_ID, $aicfab_tomorrow )['post_id'] && null === AI_Chat_Bedrock_WeChat_Drafts::pick_for( AICFAB_APP_ID, $aicfab_today ) && array() === AI_Chat_Bedrock_WeChat_Drafts::daily_candidates() && is_wp_error( $aicfab_pick_past ) && 'pick_date' === $aicfab_pick_past->get_error_code() && is_wp_error( $aicfab_pick_far ) && 'pick_date' === $aicfab_pick_far->get_error_code() && is_wp_error( $aicfab_pick_bad ) && 'pick_date' === $aicfab_pick_bad->get_error_code(), 'A pick for tomorrow is recorded for tomorrow and is not today\'s candidate; yesterday, the day after tomorrow and a malformed date are refused.' );
$aicfab_pick_other_tomorrow = drafts_pick( 1, array( 'date' => $aicfab_tomorrow ) );
$aicfab_pick_today = drafts_pick( 1 );
check_drafts( is_wp_error( $aicfab_pick_other_tomorrow ) && 'pick_taken' === $aicfab_pick_other_tomorrow->get_error_code() && ! is_wp_error( $aicfab_pick_today ) && 1 === AI_Chat_Bedrock_WeChat_Drafts::pick_for( AICFAB_APP_ID, $aicfab_today )['post_id'] && 5 === AI_Chat_Bedrock_WeChat_Drafts::pick_for( AICFAB_APP_ID, $aicfab_tomorrow )['post_id'] && array( 1 ) === AI_Chat_Bedrock_WeChat_Drafts::daily_candidates(), 'Each day has its own one pick: tomorrow stays taken by post 5 while today takes post 1.' );
$aicfab_read_today = $drafts->ability_get_pick( array() );
$aicfab_read_tomorrow = $drafts->ability_get_pick( array( 'date' => $aicfab_tomorrow ) );
$aicfab_read_far = $drafts->ability_get_pick( array( 'date' => $aicfab_far ) );
$GLOBALS['aicfab_caps']['publish_posts'] = false;
$aicfab_read_denied = $drafts->ability_get_pick( array() );
$GLOBALS['aicfab_caps']['publish_posts'] = true;
check_drafts( ! is_wp_error( $aicfab_read_today ) && 1 === $aicfab_read_today['pick']['post_id'] && $aicfab_today === $aicfab_read_today['date'] && AICFAB_APP_ID === $aicfab_read_today['account'] && null === $aicfab_read_today['draft'] && 5 === $aicfab_read_tomorrow['pick']['post_id'] && is_wp_error( $aicfab_read_far ) && 'pick_date' === $aicfab_read_far->get_error_code() && is_wp_error( $aicfab_read_denied ) && 'forbidden' === $aicfab_read_denied->get_error_code() && array() === $GLOBALS['aicfab_http'], 'The pick of today or tomorrow can be read, with the day\'s draft record, by an editor and without contacting WeChat.' );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_read_after = $drafts->ability_get_pick( array() );
check_drafts( 'accepted' === $aicfab_read_after['draft']['status'] && array( 1 ) === $aicfab_read_after['draft']['post_ids'] && ! isset( $aicfab_read_after['draft']['attempt'], $aicfab_read_after['draft']['payload'] ), 'After the run the reader sees the day\'s accepted draft without the writer\'s attempt or frozen payload.' );
// A run that makes no draft leaves a code, which a reader sees without contacting WeChat.
function drafts_last_run( $drafts ) {
	$read = $drafts->ability_get_pick( array() );
	return $read['last_run'];
}
function drafts_code_case( $code, $setup, $drafts, $long ) {
	drafts_fresh_day( $long );
	delete_option( AI_Chat_Bedrock_WeChat_Drafts::STATUS_OPTION );
	$setup();
	AI_Chat_Bedrock_WeChat_Drafts::run();
	$last = drafts_last_run( $drafts );
	check_drafts( is_array( $last ) && 'nothing' === $last['result'] && $code === $last['code'] && 'schedule' === $last['source'] && ! isset( $last['later_skip'] ) && array() === AI_Chat_Bedrock_WeChat_Drafts::daily_drafts(), 'A run with no draft leaves the code ' . $code . ' for the reader.' );
	return $last;
}
drafts_code_case( 'no_pick', function () {}, $drafts, $long );
drafts_code_case( 'disabled', function () { drafts_settings( array( 'wechat_drafts_enabled' => false, 'wechat_drafts_schedule' => 'daily' ) ); }, $drafts, $long );
drafts_code_case( 'no_credentials', function () { drafts_settings( array( 'wechat_app_secret' => '', 'wechat_drafts_schedule' => 'daily' ) ); }, $drafts, $long );
drafts_code_case( 'schedule_off', function () { drafts_settings( array( 'wechat_drafts_schedule' => 'off' ) ); }, $drafts, $long );
drafts_code_case( 'locked', function () { AI_Chat_Bedrock_Security::acquire_lock( AI_Chat_Bedrock_WeChat_Drafts::LOCK_OPTION, 600 ); }, $drafts, $long );
drafts_code_case( 'pick_post_missing', function () { drafts_pick( 1 ); unset( $GLOBALS['aicfab_posts'][1] ); }, $drafts, $long );
drafts_code_case( 'shortfall', function () { drafts_pick( 1 ); $GLOBALS['aicfab_posts'][1]->post_status = 'draft'; }, $drafts, $long );
drafts_code_case( 'no_review_digest', function () {
	drafts_pick( 1 );
	$ledger = AI_Chat_Bedrock_WeChat_Drafts::ledger();
	unset( $ledger['picks'][ AICFAB_APP_ID ][ AI_Chat_Bedrock_WeChat_Drafts::today() ]['review_digest'] );
	update_option( AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION, $ledger, false );
}, $drafts, $long );
drafts_code_case( 'review_changed', function () {
	drafts_pick( 1 );
	$ledger = AI_Chat_Bedrock_WeChat_Drafts::ledger();
	$ledger['picks'][ AICFAB_APP_ID ][ AI_Chat_Bedrock_WeChat_Drafts::today() ]['review_digest'] = str_repeat( '0', 64 );
	update_option( AI_Chat_Bedrock_WeChat_Drafts::DAILY_OPTION, $ledger, false );
}, $drafts, $long );
// A post sent already: the run ends with already_sent after its own accepted draft.
drafts_fresh_day( $long );
drafts_pick( 1 );
AI_Chat_Bedrock_WeChat_Drafts::run();
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_again = drafts_last_run( $drafts );
check_drafts( 'nothing' === $aicfab_again['result'] && 'already_sent' === $aicfab_again['code'], 'A second run the same day after the draft leaves already_sent.' );
// An error is reported by its code only: no address, no media id.
drafts_fresh_day( $long );
drafts_pick( 1 );
$GLOBALS['aicfab_replies']['draft/add'] = array( '{"errcode":40164,"errmsg":"invalid ip 203.0.113.9, not in whitelist"}' );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_err = drafts_last_run( $drafts );
check_drafts( 'error' === $aicfab_err['result'] && 'wx_40164' === $aicfab_err['code'] && ! isset( $aicfab_err['ip'], $aicfab_err['media_id'] ) && false === strpos( wp_json_encode( $aicfab_err ), '203.0.113.9' ), 'An error run reads as its error code, without the address or a media id.' );
// R1: a skip after an error keeps the error, on the screen and in last_run.
drafts_settings( array( 'wechat_drafts_enabled' => false ) );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_kept = drafts_last_run( $drafts );
$aicfab_screen = AI_Chat_Bedrock_WeChat_Drafts::status_summary();
check_drafts( 'error' === $aicfab_kept['result'] && 'wx_40164' === $aicfab_kept['code'] && 'disabled' === $aicfab_kept['later_skip']['code'] && false !== strpos( $aicfab_screen, 'failed' ) && false !== strpos( $aicfab_screen, 'switched off' ), 'A run that does not go on keeps the last error and names why beside it.' );
// R2: a day's reason beside a refresh result that is kept.
drafts_fresh_day( $long );
drafts_pick( 1 );
AI_Chat_Bedrock_WeChat_Drafts::run();
$aicfab_note = new ReflectionMethod( 'AI_Chat_Bedrock_WeChat_Drafts', 'note_skip' );
if ( PHP_VERSION_ID < 80100 ) {
	$aicfab_note->setAccessible( true ); // Needed before PHP 8.1; deprecated since 8.5.
}
$aicfab_status_before = get_option( AI_Chat_Bedrock_WeChat_Drafts::STATUS_OPTION );
// Same run (a refresh wrote the result, no post qualified): the day's reason is this run's candidate outcome, not a later run.
$aicfab_note->invoke( null, 'schedule', 'no_pick', true );
$aicfab_beside = drafts_last_run( $drafts );
check_drafts( 'draft' === $aicfab_beside['result'] && 'no_pick' === $aicfab_beside['candidates']['code'] && ! isset( $aicfab_beside['later_skip'] ), 'A refresh result is kept and the day\'s reason is labelled as that run\'s candidate outcome.' );
// A real later run that lost the lock: the holder's result is untouched and the skip is read beside it (01: no race can replace a result).
$aicfab_note->invoke( null, 'schedule', 'locked' );
$aicfab_later = drafts_last_run( $drafts );
check_drafts( $aicfab_status_before === get_option( AI_Chat_Bedrock_WeChat_Drafts::STATUS_OPTION ) && 'draft' === $aicfab_later['result'] && 'locked' === $aicfab_later['later_skip']['code'], 'A skip never rewrites the status option: the holder\'s result survives a later skip.' );
// A skip older than a result (the loser wrote first, the holder finished after) is not shown as later.
$aicfab_old = get_option( AI_Chat_Bedrock_WeChat_Drafts::SKIP_OPTION );
$aicfab_old['time'] -= 100;
update_option( AI_Chat_Bedrock_WeChat_Drafts::SKIP_OPTION, $aicfab_old, false );
check_drafts( ! isset( drafts_last_run( $drafts )['later_skip'] ) && 'draft' === drafts_last_run( $drafts )['result'], 'A skip older than the last result is not reported as a later run.' );
check_drafts( false !== strpos( (string) file_get_contents( dirname( __DIR__ ) . '/uninstall.php' ), "'aicfab_wechat_drafts_skip'" ), 'Uninstalling removes the skip record too.' );
check_drafts( false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::describe( new WP_Error( 'wx_pick' ) ), 'picked' ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::describe( new WP_Error( 'wx_settle' ) ), 'Reconcile' ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::describe( new WP_Error( 'wx_daily_lost' ) ), 'nothing was written' ), 'The screen explains the new outcomes.' );

// Wiring.
$aicfab_abilities = isset( $GLOBALS['aicfab_registered_abilities'] ) ? $GLOBALS['aicfab_registered_abilities'] : array();
$drafts->register_abilities();
check_drafts( isset( $GLOBALS['aicfab_registered_abilities']['ai-chat-bedrock/pick-wechat-post'], $GLOBALS['aicfab_registered_abilities']['ai-chat-bedrock/reconcile-wechat-draft'] ) && array( $drafts, 'can_review' ) === $GLOBALS['aicfab_registered_abilities']['ai-chat-bedrock/pick-wechat-post']['permission_callback'] && array( $drafts, 'can_reconcile' ) === $GLOBALS['aicfab_registered_abilities']['ai-chat-bedrock/reconcile-wechat-draft']['permission_callback'], 'Picking and reconciling are abilities with the editor\'s and the owner\'s permission checks.' );
check_drafts( isset( $GLOBALS['aicfab_registered_abilities']['ai-chat-bedrock/get-wechat-pick'] ) && true === $GLOBALS['aicfab_registered_abilities']['ai-chat-bedrock/get-wechat-pick']['meta']['annotations']['readonly'] && array( $drafts, 'can_read_pick' ) === $GLOBALS['aicfab_registered_abilities']['ai-chat-bedrock/get-wechat-pick']['permission_callback'], 'Reading the pick is a read-only ability with the editor\'s permission check.' );
$GLOBALS['aicfab_registered_abilities'] = $aicfab_abilities;
$GLOBALS['aicfab_caps']['publish_posts'] = false;
check_drafts( 'forbidden' === drafts_pick( 5 )->get_error_code() && ! $drafts->can_reconcile( array( 'date' => $aicfab_today, 'outcome' => 'not-landed' ) ), 'Picking needs the right to publish; reconciling needs its fields and the owner.' );
$GLOBALS['aicfab_caps']['publish_posts'] = true;
$uninstall = (string) file_get_contents( dirname( __DIR__ ) . '/uninstall.php' );
check_drafts( false !== strpos( $uninstall, "'_aicfab_wechat_pick'" ) && false !== strpos( $uninstall, "'aicfab_wechat_daily', 'aicfab_wechat_daily_lock'" ), 'Uninstalling removes the picks and the ledger.' );
drafts_settings();
drafts_reset();

// --- The schedule, as the settings screen shows it ----------------------------------------------

function wp_date( $format, $timestamp = null ) {
	return gmdate( 'Y-m-d H:i', null === $timestamp ? time() : $timestamp );
}
$GLOBALS['aicfab_cron'][ AI_Chat_Bedrock_WeChat_Drafts::CRON ] = array( time() + 3600, 'daily' );
check_drafts( 0 === strpos( AI_Chat_Bedrock_WeChat_Drafts::schedule_summary(), 'Next scheduled run: ' ) && false === strpos( AI_Chat_Bedrock_WeChat_Drafts::schedule_summary(), 'overdue' ), 'The settings screen says when the next run is due.' );
$GLOBALS['aicfab_cron'][ AI_Chat_Bedrock_WeChat_Drafts::CRON ] = array( time() - 7200, 'daily' );
check_drafts( false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::schedule_summary(), 'overdue' ), 'And that WordPress\'s scheduler is not running when the run is long overdue.' );
unset( $GLOBALS['aicfab_cron'][ AI_Chat_Bedrock_WeChat_Drafts::CRON ] );
check_drafts( '' === AI_Chat_Bedrock_WeChat_Drafts::schedule_summary(), 'Nothing while there is no schedule.' );

// --- Agents ---------------------------------------------------------------------------------

$drafts = new AI_Chat_Bedrock_WeChat_Drafts();
check_drafts( $drafts->can_send( array( 'post_ids' => array( 1, 2 ) ) ) && ! $drafts->can_send( array( 'post_ids' => array( 1, 99 ) ) ) && ! $drafts->can_send( array( 'post_ids' => range( 1, 9 ) ) ) && ! $drafts->can_send( array() ), 'An agent needs to be able to edit every post, and may send up to eight.' );
$GLOBALS['aicfab_caps']['publish_posts'] = false;
check_drafts( ! $drafts->can_send( array( 'post_ids' => array( 1 ) ) ), 'And to publish posts.' );
$GLOBALS['aicfab_caps']['publish_posts'] = true;
$schema                                  = AI_Chat_Bedrock_WeChat_Drafts::schema();
check_drafts( 8 === $schema['properties']['post_ids']['maxItems'] && array( 'post_ids' ) === $schema['required'], 'The ability takes up to eight post IDs.' );

$root = dirname( __DIR__ );
$mcp  = (string) file_get_contents( $root . '/includes/class-ai-chat-bedrock-wp-mcp-server.php' );
check_drafts( false !== strpos( $mcp, "case 'create_wechat_draft':" ) && false !== strpos( $mcp, '$drafts->can_send( $arguments )' ), 'The MCP server offers it, with the same permission check.' );
$bootstrap = (string) file_get_contents( $root . '/includes/class-ai-chat-bedrock.php' );
check_drafts( false !== strpos( $bootstrap, "add_action( 'ai_chat_bedrock_wechat_drafts', 'AI_Chat_Bedrock_WeChat_Drafts', 'run' )" ) && false !== strpos( $bootstrap, "add_action( 'init', 'AI_Chat_Bedrock_WeChat_Drafts', 'sync_schedule' )" ) && false !== strpos( $bootstrap, "'admin_post_ai_chat_bedrock_wechat_draft'" ), 'The schedule, the run and the editor\'s button are wired.' );
check_drafts( false !== strpos( (string) file_get_contents( $root . '/includes/class-ai-chat-bedrock-transfer.php' ), "'wechat_app_secret'" ), 'Exports leave out the AppSecret.' );
$uninstall = (string) file_get_contents( $root . '/uninstall.php' );
check_drafts( false !== strpos( $uninstall, "'ai_chat_bedrock_wechat_drafts'," ) && false !== strpos( $uninstall, "'_aicfab_wechat_images', '_aicfab_wechat_cover'" ) && false !== strpos( $uninstall, "'aicfab_wechat_access'" ) && false !== strpos( (string) file_get_contents( $root . '/includes/class-ai-chat-bedrock-deactivator.php' ), "'ai_chat_bedrock_wechat_drafts'" ), 'Deactivating and uninstalling remove the schedule and the token.' );

// --- Curated current-version gate: automatic paths never substitute a quality score ----------

// The setter is a local protected editorial preparation step, never a post writer.
drafts_reset();
drafts_settings();
$drafts = new AI_Chat_Bedrock_WeChat_Drafts();
$canonical = serialize( $GLOBALS['aicfab_posts'] );
$GLOBALS['aicfab_fetched'] = array();
$missing = $drafts->ability_get_edition( array( 'post_id' => 1 ) );
check_drafts( 'edition_missing' === $missing->get_error_code() && 409 === $missing->get_error_data()['status'] && 'edition_missing' === $missing->get_error_data()['shortfall']['code'] && array() === AI_Chat_Bedrock_WeChat_Drafts::candidates() && is_wp_error( $drafts->ability_create( array( 'post_ids' => array( 1 ) ) ) ) && array() === $GLOBALS['aicfab_http'], 'Missing edition is a structured 409 and blocks automatic selection/create before any API.' );
$r = drafts_local_article( 1, array( 'title' => 'Independent editorial title', 'excerpt' => 'Independent mobile excerpt.', 'html' => '<p onclick="bad()" class="private-gate" style="display:none">' . str_repeat( 'Public robotics experiment. ', 40 ) . '</p><img src="attachment:8" alt="attachment:8" onerror="bad()">' ) );
check_drafts( $canonical === serialize( $GLOBALS['aicfab_posts'] ) && 4 === count( $GLOBALS['aicfab_posts'] ) && false === strpos( $r['edition']['html'], 'onclick' ) && false === strpos( $r['edition']['html'], 'private-gate' ) && false === strpos( $r['edition']['html'], 'onerror' ) && false !== strpos( $r['input']['guest_html'], 'alt="attachment:8"' ) && array() === $GLOBALS['aicfab_http'] && array() === $GLOBALS['aicfab_fetched'], 'Setter sanitizes static attributes, resolves local markers precisely and never changes or duplicates canonical posts or fetches remotely.' );
$saved = get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::EDITION_META, true );
foreach ( array( 'publish_posts', 'edit_post', 'anonymous', 'other_post' ) as $case ) {
	$input = drafts_edition_input();
	if ( 'anonymous' === $case ) {
		$GLOBALS['aicfab_user_id'] = 0; // Even a misleading capabilities stub cannot authorize nobody.
	} elseif ( 'other_post' === $case ) {
		$input['post_id'] = 99;
	} else {
		$GLOBALS['aicfab_caps'][ $case ] = false;
	}
	$denied = $drafts->ability_set_edition( $input );
	check_drafts( is_wp_error( $denied ) && 'forbidden' === $denied->get_error_code() && 403 === $denied->get_error_data()['status'] && $saved === get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::EDITION_META, true ), 'Direct setter repeats authenticated publish/edit permissions: ' . $case );
	$GLOBALS['aicfab_caps'] = array( 'publish_posts' => true, 'edit_post' => true );
	unset( $GLOBALS['aicfab_user_id'] );
}
foreach ( array(
	'title' => array( 'title' => str_repeat( '字', 33 ) ),
	'excerpt' => array( 'excerpt' => str_repeat( 'x', 121 ) ),
	'empty' => array( 'html' => '' ),
	'array' => array( 'html' => array( 'text' ) ),
	'utf8' => array( 'html' => "\xFF" ),
	'large' => array( 'html' => str_repeat( 'x', 1000001 ) ),
	'shortcode' => array( 'html' => '<p>[member-answer]synthetic placeholder[/member-answer]</p>' ),
	'encoded_shortcode' => array( 'html' => '<p>&#91;member-answer&#93;</p>' ),
	'block' => array( 'html' => '<!-- wp:dynamic/private --><p>Public test.</p>' ),
	'script' => array( 'html' => '<p>Public.</p><script>bad()</script>' ),
	'iframe' => array( 'html' => '<p>Public.</p><iframe src="https://example.test/"></iframe>' ),
	'remote' => array( 'html' => '<p>Public.</p><img src="https://cdn.example.test/x.jpg">' ),
	'file_url' => array( 'html' => '<p>Public.</p><img src="file:///etc/passwd">' ),
	'local_url' => array( 'html' => '<p>Public.</p><img src="https://example.test/wp-content/uploads/2026/10/robot.jpg">' ),
	'duplicate_src' => array( 'html' => '<p>Public.</p><img src="https://cdn.example.test/x.jpg" src="attachment:8">' ),
	'too_many_images' => array( 'html' => '<p>Public.</p>' . str_repeat( '<img src="attachment:8">', 21 ) ),
	'cover_string' => array( 'cover_id' => '7' ),
	'cover_missing' => array( 'cover_id' => 7000 ),
	'forged_source' => array( 'source_digest' => str_repeat( 'a', 64 ) ),
	'forged_actor' => array( 'author_user_id' => 500 ),
) as $case => $extra ) {
	$result = $drafts->ability_set_edition( drafts_edition_input( 1, $extra ) );
	check_drafts( is_wp_error( $result ) && ( 'large' === $case ? 413 : 422 ) === $result->get_error_data()['status'] && $saved === get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::EDITION_META, true ) && array() === $GLOBALS['aicfab_http'] && array() === $GLOBALS['aicfab_fetched'], 'Malformed preparation is a structured input error, never stored or remotely fetched: ' . $case );
}
foreach ( array( 'private', 'password', 'members' ) as $case ) {
	$post = clone $GLOBALS['aicfab_posts'][1];
	if ( 'private' === $case ) {
		$GLOBALS['aicfab_posts'][1]->post_status = 'private';
	} elseif ( 'password' === $case ) {
		$GLOBALS['aicfab_posts'][1]->post_password = 'synthetic-password';
	} else {
		$GLOBALS['aicfab_posts'][1]->post_title = 'members';
	}
	$result = $drafts->ability_set_edition( drafts_edition_input() );
	check_drafts( 'not_public' === $result->get_error_code() && 422 === $result->get_error_data()['status'] && $saved === get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::EDITION_META, true ), 'Setter rejects nonpublic targets: ' . $case );
	$GLOBALS['aicfab_posts'][1] = $post;
}
foreach ( array( 'array', 'empty', 'false', 'null', 'version', 'extra', 'timestamp', 'html', 'remote', 'cover' ) as $case ) {
	$bad = $saved;
	if ( 'array' === $case ) {
		$bad = 'malformed';
	} elseif ( 'empty' === $case ) {
		$bad = '';
	} elseif ( 'false' === $case ) {
		$bad = false;
	} elseif ( 'null' === $case ) {
		$bad = null;
	} elseif ( 'version' === $case ) {
		$bad['version'] = 99;
	} elseif ( 'extra' === $case ) {
		$bad['unexpected'] = 'synthetic';
	} elseif ( 'timestamp' === $case ) {
		$bad['stored_at'] = time() + 600;
	} elseif ( 'html' === $case ) {
		$bad['html'] .= '<p onclick="bad()">Untrusted attributes.</p>';
	} elseif ( 'remote' === $case ) {
		$bad['html'] .= '<img src="https://cdn.example.test/x.jpg">';
	} else {
		$bad['cover_id'] = 7000;
	}
	update_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::EDITION_META, $bad );
	$read = $drafts->ability_get_review( array( 'post_id' => 1 ) );
	$manual = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
	$auto = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
	check_drafts( is_wp_error( $read ) && 422 === $read->get_error_data()['status'] && is_wp_error( $manual ) && is_wp_error( $auto ) && array() === $GLOBALS['aicfab_http'] && array() === $GLOBALS['aicfab_fetched'], 'Invalid stored edition holds manual and automatic paths without guest fallback: ' . $case );
}
update_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::EDITION_META, $saved );

// Hash the actual selected derivative, not a CDN URL or the original oversized file.
$selected = drafts_local_article( 1, array( 'html' => '<p>' . str_repeat( 'Public experiment. ', 60 ) . '</p><img src="attachment:9">' ) );
$asset = $selected['input']['assets'][1];
check_drafts( '2026/10/huge-1024x768.jpg' === $asset['selected_file'] && hash_file( 'sha256', $aicfab_uploads . '/' . $asset['selected_file'] ) === $asset['sha256'], 'Review binds the smaller local image bytes the existing converter will actually upload.' );
drafts_review( 1 );
$path = $aicfab_uploads . '/2026/10/huge-1024x768.jpg';
$bytes = file_get_contents( $path );
file_put_contents( $path, $bytes . 'derivative drift' );
check_drafts( 'review_changed' === AI_Chat_Bedrock_WeChat_Drafts::shortfall( get_post( 1 ) ) && is_wp_error( $drafts->ability_create( array( 'post_ids' => array( 1 ) ) ) ) && array() === $GLOBALS['aicfab_http'], 'Selected derivative byte drift holds automatic creation before any API.' );
file_put_contents( $path, $bytes );
foreach ( array( 'outside', 'symlink', 'mime', 'corrupt', 'oversize', 'missing' ) as $case ) {
	$outside = sys_get_temp_dir() . '/aicfab-outside-' . getmypid() . '.jpg';
	file_put_contents( $outside, $aicfab_jpeg );
	$path = $aicfab_uploads . '/2026/10/negative.jpg';
	if ( 'symlink' === $case ) {
		symlink( $outside, $path );
	} elseif ( 'missing' !== $case ) {
		file_put_contents( $path, 'corrupt' === $case ? 'invalid JPEG' : $aicfab_jpeg . ( 'oversize' === $case ? str_repeat( 'x', AI_Chat_Bedrock_WeChat_Drafts::COVER_BYTES + 1 ) : '' ) );
	}
	$GLOBALS['aicfab_attachments'][70] = array( 'outside' === $case ? $outside : $path, 'mime' === $case ? 'image/gif' : 'image/jpeg' );
	$result = $drafts->ability_set_edition( drafts_edition_input( 1, array( 'cover_id' => 70 ) ) );
	check_drafts( is_wp_error( $result ) && 'review_assets' === $result->get_error_code() && 422 === $result->get_error_data()['status'] && array() === $GLOBALS['aicfab_fetched'], 'Local attachment validation refuses ' . $case );
	if ( file_exists( $path ) || is_link( $path ) ) {
		unlink( $path );
	}
	unlink( $outside );
}
drafts_local_article( 1, array( 'title' => 'Independent editorial title', 'excerpt' => 'Independent mobile excerpt.' ) );
drafts_review( 1 );
$done = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
check_drafts( ! is_wp_error( $done ) && 'Independent editorial title' === drafts_sent_body()['articles'][0]['title'] && 'Independent mobile excerpt.' === drafts_sent_body()['articles'][0]['digest'] && $canonical === serialize( $GLOBALS['aicfab_posts'] ) && array() === $GLOBALS['aicfab_fetched'], 'Reviewed independent edition reaches the sole native writer without modifying the canonical post or fetching remote course posters.' );

drafts_reset();
drafts_settings();
drafts_local_article();
$read = $drafts->ability_get_review( array( 'post_id' => 1 ) );
check_drafts( is_array( $read ) && 64 === strlen( $read['digest'] ) && null === $read['review'] && 'review_missing' === $read['shortfall'] && array() === $GLOBALS['aicfab_http'], 'A protected read exposes the guest input/current digest and missing status without any API.' );
check_drafts( array() === AI_Chat_Bedrock_WeChat_Drafts::candidates(), 'The candidate query cannot select an unreviewed public article.' );
$blocked = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
check_drafts( is_wp_error( $blocked ) && array() === $GLOBALS['aicfab_http'], 'An unreviewed Agent create performs no upload, add or update.' );
$review_input = drafts_review_input( 1 );
$wrong = $review_input;
$wrong['digest'] = str_repeat( '0', 64 );
check_drafts( 'review_changed' === $drafts->ability_review( $wrong )->get_error_code() && '' === get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META, true ), 'An attestation for the wrong version is not stored.' );
foreach ( array( 'missing_reason', 'false_check', 'string_check', 'brief_reason', 'missing_evidence', 'array_identity', 'bad_digest' ) as $case ) {
	$bad = $review_input;
	switch ( $case ) {
		case 'missing_reason':
			unset( $bad['reasons']['rights'] );
			break;
		case 'false_check':
			$bad['checks']['public_only'] = false;
			break;
		case 'string_check':
			$bad['checks']['safety'] = 'true';
			break;
		case 'brief_reason':
			$bad['reasons']['original_value'] = 'good';
			break;
		case 'missing_evidence':
			unset( $bad['evidence'] );
			break;
		case 'array_identity':
			$bad['review_identity'] = array( 'editorial' );
			break;
		case 'bad_digest':
			$bad['digest'] = array( 'sha256' );
			break;
	}
	$result = $drafts->ability_review( $bad );
	check_drafts( is_wp_error( $result ) && 'review_invalid' === $result->get_error_code() && array() === $GLOBALS['aicfab_http'], 'Malformed review rejected with no API: ' . $case );
}
drafts_review( 1 );
$valid = get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META, true );
check_drafts( 1 === $valid['reviewer_user_id'] && $valid['digest'] === $read['digest'] && '' === $drafts->ability_get_review( array( 'post_id' => 1 ) )['shortfall'], 'Current attestation stores the authenticated WordPress user and exposes valid status.' );
foreach ( array( 'version', 'digest', 'expired', 'future', 'checks', 'reasons', 'actor', 'post_id', 'timestamp' ) as $case ) {
	$bad = $valid;
	switch ( $case ) {
		case 'version':
			$bad['version'] = 99;
			break;
		case 'digest':
			$bad['digest'] = str_repeat( 'f', 64 );
			break;
		case 'expired':
			$bad['reviewed_at'] = time() - AI_Chat_Bedrock_WeChat_Drafts::REVIEW_TTL - 1;
			$bad['expires_at'] = $bad['reviewed_at'] + AI_Chat_Bedrock_WeChat_Drafts::REVIEW_TTL;
			break;
		case 'future':
			$bad['reviewed_at'] = time() + 60;
			$bad['expires_at'] = $bad['reviewed_at'] + AI_Chat_Bedrock_WeChat_Drafts::REVIEW_TTL;
			break;
		case 'checks':
			$bad['checks']['rights'] = 1;
			break;
		case 'reasons':
			unset( $bad['reasons']['evidence'] );
			break;
		case 'actor':
			$bad['reviewer_user_id'] = 0;
			break;
		case 'post_id':
			$bad['post_id'] = 2;
			break;
		case 'timestamp':
			$bad['expires_at'] = (string) $bad['expires_at'];
			break;
	}
	$GLOBALS['aicfab_meta'][1][ AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META ] = $bad;
	$result = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'schedule' );
	check_drafts( is_wp_error( $result ) && array() === $GLOBALS['aicfab_http'], 'Stored invalid/stale attestation prevents every API: ' . $case );
}
$GLOBALS['aicfab_meta'][1][ AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META ] = $valid;
foreach ( array( 'post_content', 'post_title', 'post_excerpt', 'language' ) as $field ) {
	$previous = $GLOBALS['aicfab_posts'][1]->$field;
	$GLOBALS['aicfab_posts'][1]->$field .= ' edited';
	$result = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
	check_drafts( is_wp_error( $result ) && 'edition_stale' === AI_Chat_Bedrock_WeChat_Drafts::shortfall( $GLOBALS['aicfab_posts'][1] ) && array() === $GLOBALS['aicfab_http'], 'Version drift prevents all API: ' . $field );
	$manual = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
	check_drafts( is_wp_error( $manual ) && 'edition_stale' === $manual->get_error_data()['skipped'][1] && array() === $GLOBALS['aicfab_http'], 'Explicit human creation also holds stale stored editions instead of falling back: ' . $field );
	$GLOBALS['aicfab_posts'][1]->$field = $previous;
}
$old_author = $GLOBALS['aicfab_options']['wechat_drafts_author'];
$GLOBALS['aicfab_options']['wechat_drafts_author'] = '新的公众号署名';
check_drafts( is_wp_error( $drafts->ability_create( array( 'post_ids' => array( 1 ) ) ) ) && array() === $GLOBALS['aicfab_http'], 'A conversion option change needs renewed review before any API.' );
$GLOBALS['aicfab_options']['wechat_drafts_author'] = $old_author;
// "Read more" left empty for a site readers cannot open: the article carries no address, and the review made with the address no longer matches.
check_drafts( 'https://example.test/?p=1' === AI_Chat_Bedrock_WeChat_Drafts::source_url( $GLOBALS['aicfab_posts'][1], $GLOBALS['aicfab_options'] ) && 'https://example.test/?p=1' === AI_Chat_Bedrock_WeChat_Drafts::source_url( $GLOBALS['aicfab_posts'][1], array( 'wechat_drafts_no_link' => false ) ), 'By default the post is the address behind "Read more".' );
$GLOBALS['aicfab_options']['wechat_drafts_no_link'] = true;
check_drafts( '' === AI_Chat_Bedrock_WeChat_Drafts::source_url( $GLOBALS['aicfab_posts'][1], $GLOBALS['aicfab_options'] ), 'With the option the address is empty.' );
check_drafts( is_wp_error( $drafts->ability_create( array( 'post_ids' => array( 1 ) ) ) ) && array() === $GLOBALS['aicfab_http'], 'Leaving "Read more" empty changes what WeChat receives, so a review made before needs renewing.' );
unset( $GLOBALS['aicfab_options']['wechat_drafts_no_link'] );
check_drafts( 'https://example.test/?p=1' === AI_Chat_Bedrock_WeChat_Drafts::source_url( $GLOBALS['aicfab_posts'][1], $GLOBALS['aicfab_options'] ) , 'Without the option the address returns.' );
update_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::VIDEO_META, 'wxv_1234567890' );
check_drafts( is_wp_error( $drafts->ability_create( array( 'post_ids' => array( 1 ) ) ) ) && array() === $GLOBALS['aicfab_http'], 'A video player choice change invalidates the reviewed version.' );
delete_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::VIDEO_META );
foreach ( array( 'cover.jpg', 'robot.jpg' ) as $asset ) {
	$path = $aicfab_uploads . '/2026/10/' . $asset;
	$bytes = file_get_contents( $path );
	$mtime = filemtime( $path );
	file_put_contents( $path, $bytes . 'new bytes at the same attachment ID' );
	touch( $path, $mtime );
	$result = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
	check_drafts( is_wp_error( $result ) && array() === $GLOBALS['aicfab_http'], 'Same-ID and same-mtime asset replacement invalidates review: ' . $asset );
	file_put_contents( $path, $bytes );
	touch( $path, $mtime );
}
$GLOBALS['aicfab_posts'][1]->post_content .= '<img src="https://cdn.example.test/mutable-cover.jpg">';
check_drafts( 'edition_stale' === $drafts->ability_get_review( array( 'post_id' => 1 ) )->get_error_code() && array() === $GLOBALS['aicfab_http'], 'Canonical remote asset changes stale the edition without fetching them.' );
drafts_local_article();
$before = get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META, true );
foreach ( array( 'publish_posts', 'edit_post' ) as $cap ) {
	$GLOBALS['aicfab_caps'][ $cap ] = false;
	check_drafts( 'forbidden' === $drafts->ability_get_review( array( 'post_id' => 1 ) )->get_error_code() && 'forbidden' === $drafts->ability_review( $review_input )->get_error_code() && 'forbidden' === $drafts->ability_create( array( 'post_ids' => array( 1 ) ) )->get_error_code() && $before === get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META, true ) && array() === $GLOBALS['aicfab_http'], 'Direct read/review/create entrypoints enforce capability ' . $cap );
	$GLOBALS['aicfab_caps'][ $cap ] = true;
}
check_drafts( ! $drafts->can_review( array( 'post_id' => 99 ) ) && ! $drafts->can_review( array( 'post_id' => '1' ) ) && ! $drafts->can_send( array( 'post_ids' => array( array( 1 ) ) ) ), 'Per-post denial and malformed IDs cannot bypass direct method permissions.' );
foreach ( array( 'private', 'password', 'members' ) as $case ) {
	$post = clone $GLOBALS['aicfab_posts'][1];
	if ( 'private' === $case ) {
		$GLOBALS['aicfab_posts'][1]->post_status = 'private';
	} elseif ( 'password' === $case ) {
		$GLOBALS['aicfab_posts'][1]->post_password = 'offline-password';
	} else {
		$GLOBALS['aicfab_posts'][1]->post_title = 'members';
	}
	$result = $drafts->ability_review( $review_input );
	$manual = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
	check_drafts( is_wp_error( $result ) && 'not_public' === $result->get_error_code() && is_wp_error( $manual ) && array() === $GLOBALS['aicfab_http'], 'Neither review nor manual selection bypasses privacy: ' . $case );
	$GLOBALS['aicfab_posts'][1] = $post;
}
$GLOBALS['aicfab_posts'][1]->post_content .= '[member-answer]MEMBER_SOLUTION_NOT_FOR_WECHAT[/member-answer]';
drafts_local_article();
$renders = $GLOBALS['aicfab_guest_renders'];
$guest_review = drafts_review( 1 );
check_drafts( false === strpos( $guest_review['input']['guest_html'], 'MEMBER_SOLUTION_NOT_FOR_WECHAT' ) && false === strpos( $guest_review['input']['conversion_html'], 'MEMBER_SOLUTION_NOT_FOR_WECHAT' ) && $renders === $GLOBALS['aicfab_guest_renders'], 'Explicit editorial input never renders or returns gated canonical source text.' );
$done = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
check_drafts( ! is_wp_error( $done ) && array( 1 ) === $done['posts'] && false === strpos( wp_json_encode( drafts_sent_body() ), 'MEMBER_SOLUTION_NOT_FOR_WECHAT' ), 'A current reviewed version uses the sole existing draft writer with no member answers.' );

// A newly reviewed cover with the same ID/mtime must not reuse stale upload cache bytes.
$path = $aicfab_uploads . '/2026/10/cover.jpg';
$bytes = file_get_contents( $path );
$mtime = filemtime( $path );
file_put_contents( $path, $bytes . 'reviewed new cover bytes' );
touch( $path, $mtime );
drafts_review( 1 );
$GLOBALS['aicfab_http'] = array();
$done = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
$covers = array_values( array_filter( $GLOBALS['aicfab_http'], function ( $call ) { return 'material/add_material' === $call['path']; } ) );
check_drafts( ! is_wp_error( $done ) && ! empty( $done['updated'] ) && 1 === count( $covers ) && false !== strpos( $covers[0]['body'], 'reviewed new cover bytes' ) && ! in_array( 'draft/delete', drafts_paths(), true ), 'Freshly reviewed same-ID cover bytes replace the upload cache; automatic update never retires older drafts.' );
file_put_contents( $path, $bytes );
touch( $path, $mtime );

// Changed refresh input without renewed review must not even ask/upload to the native draft.
drafts_reset();
drafts_settings( array( 'wechat_drafts_sync' => true, 'wechat_drafts_schedule' => 'daily', 'wechat_drafts_category' => 99 ) );
drafts_local_article();
drafts_review( 1 );
AI_Chat_Bedrock_Distribution::record( 1, array( 'platform' => 'wechat', 'item_id' => 'LEGACY_40007_KEEP', 'status' => 'planned', 'version' => 'idx:0' ), 'wechat' );
$original = AI_Chat_Bedrock_Distribution::entries( 1 );
$GLOBALS['aicfab_posts'][1]->post_content .= '<p>A new experiment not yet reviewed.</p>';
$GLOBALS['aicfab_posts'][1]->post_modified_gmt = gmdate( 'Y-m-d H:i:s', time() + 300 );
AI_Chat_Bedrock_WeChat_Drafts::run();
check_drafts( array() === $GLOBALS['aicfab_http'] && $original === AI_Chat_Bedrock_Distribution::entries( 1 ), 'Refresh with a changed unreviewed version leaves native draft and original effects untouched.' );
drafts_local_article();
drafts_review( 1 );
foreach ( array( 'unknown', 'gone', 'update_40007', 'update_53403' ) as $case ) {
	$GLOBALS['aicfab_http'] = array();
	$GLOBALS['aicfab_replies'] = array();
	if ( 'unknown' === $case ) {
		$GLOBALS['aicfab_replies']['draft/batchget'] = array( '{"errcode":40164,"errmsg":"offline unknown"}' );
	} elseif ( 'gone' === $case ) {
		$GLOBALS['aicfab_replies']['draft/batchget'] = array( '{"total_count":0,"item":[]}' );
	} else {
		$GLOBALS['aicfab_replies']['draft/update'] = array( '{"errcode":' . ( 'update_40007' === $case ? '40007' : '53403' ) . ',"errmsg":"draft unknown"}' );
	}
	$result = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
	$paths = drafts_paths();
	$no_upload = ! in_array( 'media/uploadimg', $paths, true ) && ! in_array( 'material/add_material', $paths, true ) && ! in_array( 'draft/update', $paths, true );
	check_drafts( is_wp_error( $result ) && ! in_array( 'draft/add', $paths, true ) && ! in_array( 'draft/delete', $paths, true ) && $original === AI_Chat_Bedrock_Distribution::entries( 1 ) && ( 0 === strpos( $case, 'update_' ) || $no_upload ), 'Native missing/unknown refuses automatic recreation and preserves the original record: ' . $case );
}
drafts_reset();
drafts_settings();
drafts_local_article();
$GLOBALS['aicfab_posts'][5] = clone $GLOBALS['aicfab_posts'][1];
$GLOBALS['aicfab_posts'][5]->ID = 5;
drafts_local_article( 5 );
drafts_review( 1 );
$done = $drafts->ability_create( array( 'post_ids' => array( 1, 5 ) ) );
check_drafts( ! is_wp_error( $done ) && array( 1 ) === $done['posts'] && 'review_missing' === $done['skipped'][5] && 1 === count( drafts_sent_body()['articles'] ) && ! AI_Chat_Bedrock_WeChat_Drafts::sent( 5 ), 'A batch writes only the individually current reviewed post; no unreviewed article is mixed in.' );
foreach ( array( 'content', 'option', 'review', 'edition', 'body_asset', 'cover_asset' ) as $case ) {
	drafts_reset();
	drafts_settings();
	drafts_local_article();
	drafts_review( 1 );
	$drift_path = $aicfab_uploads . '/2026/10/' . ( 'cover_asset' === $case ? 'cover.jpg' : 'robot.jpg' );
	$drift_bytes = file_get_contents( $drift_path );
	$GLOBALS['aicfab_on_http'] = function ( $path ) use ( $case, $drift_path, $drift_bytes ) {
		if ( 'media/uploadimg' !== $path ) {
			return;
		}
		if ( 'content' === $case ) {
			$GLOBALS['aicfab_posts'][1]->post_content .= '<p>Changed during upload.</p>';
		} elseif ( 'option' === $case ) {
			$GLOBALS['aicfab_options']['wechat_drafts_author'] = '转换时修改的署名';
		} elseif ( 'review' === $case ) {
			delete_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META );
		} elseif ( 'edition' === $case ) {
			$GLOBALS['aicfab_meta'][1][ AI_Chat_Bedrock_WeChat_Drafts::EDITION_META ]['html'] .= '<p>Edited static edition.</p>';
		} else {
			file_put_contents( $drift_path, $drift_bytes . 'asset changed during conversion' );
		}
	};
	try {
		$result = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
	} finally {
		file_put_contents( $drift_path, $drift_bytes );
	}
	check_drafts( is_wp_error( $result ) && 'wx_review' === $result->get_error_code() && ! in_array( 'draft/add', drafts_paths(), true ) && ! in_array( 'draft/update', drafts_paths(), true ) && ! AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ), 'Final revalidation refuses native draft write after mid-conversion drift: ' . $case );
}
unset( $GLOBALS['aicfab_on_http'] );

// A plugin update that changes no byte a reader gets keeps the review: the digest binds the
// converted output, not the code files that produced it.
drafts_reset();
drafts_settings();
drafts_local_article();
drafts_review( 1 );
$aicfab_before = $drafts->ability_get_review( array( 'post_id' => 1 ) );
$aicfab_code   = $root . '/includes/class-ai-chat-bedrock-content.php';
$aicfab_bytes  = file_get_contents( $aicfab_code );
file_put_contents( $aicfab_code, $aicfab_bytes . "\n// Unrelated code change fixture.\n" );
try {
	$aicfab_after = $drafts->ability_get_review( array( 'post_id' => 1 ) );
} finally {
	file_put_contents( $aicfab_code, $aicfab_bytes );
}
check_drafts( ! is_wp_error( $aicfab_after ) && $aicfab_before['digest'] === $aicfab_after['digest'] && '' === $aicfab_after['shortfall'], 'A code change that alters nothing readers get keeps the current review.' );
check_drafts( ! array_intersect( array( 'converter', 'projection', 'excerpt_projection' ), array_keys( $aicfab_after['input'] ) ) && 2 === $aicfab_after['input']['version'], 'The review input names its version and holds no code-file hashes.' );

// What the writer adds after converting, such as the Read more line, is part of what the review
// binds: changing it changes the article readers get, with the converted HTML and images as they were.
$GLOBALS['aicfab_translations']['Tap "Read more" for the full article on the site.'] = 'A changed closing line.';
$aicfab_changed = $drafts->ability_get_review( array( 'post_id' => 1 ) );
unset( $GLOBALS['aicfab_translations'] );
check_drafts( $aicfab_before['input']['conversion_html'] === $aicfab_changed['input']['conversion_html'] && $aicfab_before['input']['assets'] === $aicfab_changed['input']['assets'] && $aicfab_before['digest'] !== $aicfab_changed['digest'] && '' !== $aicfab_changed['shortfall'], 'A change to what the writer adds after conversion needs a fresh review.' );
check_drafts( false !== strpos( $aicfab_before['input']['article']['content'], 'https://image.invalid/' ) && false === strpos( $aicfab_before['input']['article']['content'], 'mmbiz' ) && 'news' === $aicfab_before['input']['article']['article_type'], 'The bound article is the writer\'s own, with images standing in as their bytes\' hashes and nothing uploaded.' );
$aicfab_final = $drafts->ability_get_review( array( 'post_id' => 1 ) );
check_drafts( $aicfab_before['digest'] === $aicfab_final['digest'] && '' === $aicfab_final['shortfall'], 'Restoring the line restores the reviewed article.' );

// The article is fitted to WeChat's limits with every image address at the same length, so a
// long article is cut in the same place whatever addresses the images end up with.
$aicfab_post = new WP_Post( array( 'ID' => 1 ) );
$aicfab_body               = str_repeat( '<p><img src="a.jpg" alt=""></p><p>' . str_repeat( '字', 300 ) . '</p>', 60 );
$aicfab_cuts               = array();
foreach ( array( 'https://image.invalid/' . str_repeat( 'a', 64 ), 'http://mmbiz.qpic.cn/mmbiz_jpg/' . str_repeat( 'b', 120 ) . '/0' ) as $aicfab_address ) {
	$aicfab_text = AI_Chat_Bedrock_WeChat_Drafts::content(
		$aicfab_post,
		array(),
		array( 'html' => $aicfab_body, 'record' => array(), 'assets' => array() ),
		function () use ( $aicfab_address ) {
			return $aicfab_address;
		}
	);
	$aicfab_cuts[] = is_string( $aicfab_text ) ? preg_replace( '#\ssrc="[^"]*"#', '', $aicfab_text ) : $aicfab_text;
}
check_drafts( is_string( $aicfab_cuts[0] ) && $aicfab_cuts[0] === $aicfab_cuts[1] && substr_count( $aicfab_cuts[0], str_repeat( '字', 300 ) ) < 60 && substr_count( $aicfab_cuts[0], str_repeat( '字', 300 ) ) > 10, 'A long article is cut in the same place with a short review address and a long WeChat address.' );
$aicfab_long = AI_Chat_Bedrock_WeChat_Drafts::content(
	$aicfab_post,
	array(),
	array( 'html' => '<p><img src="a.jpg" alt=""></p>', 'record' => array(), 'assets' => array() ),
	function () {
		return 'http://mmbiz.qpic.cn/' . str_repeat( 'c', 300 );
	}
);
check_drafts( is_wp_error( $aicfab_long ) && 'image_url_room' === $aicfab_long->get_error_code(), 'An image address longer than its room holds the draft instead of cutting the article elsewhere.' );
$aicfab_slot   = AI_Chat_Bedrock_WeChat_Drafts::IMAGE_SLOT . str_repeat( '0', AI_Chat_Bedrock_WeChat_Drafts::IMAGE_URL_ROOM - strlen( AI_Chat_Bedrock_WeChat_Drafts::IMAGE_SLOT ) );
$aicfab_quoted = '<p><img src="a.jpg" alt=""></p><p>' . $aicfab_slot . '</p><p><code>&lt;img src="' . $aicfab_slot . '"&gt;</code></p>';
$aicfab_out    = array();
foreach ( array( 'https://image.invalid/' . str_repeat( 'a', 64 ), 'http://mmbiz.qpic.cn/mmbiz_jpg/xyz/0' ) as $aicfab_address ) {
	$aicfab_out[] = AI_Chat_Bedrock_WeChat_Drafts::content(
		$aicfab_post,
		array(),
		array( 'html' => $aicfab_quoted, 'record' => array(), 'assets' => array() ),
		function () use ( $aicfab_address ) {
			return $aicfab_address;
		}
	);
}
check_drafts( 2 === substr_count( $aicfab_out[0], $aicfab_slot ) && 2 === substr_count( $aicfab_out[1], $aicfab_slot ) && preg_replace( '#<img src="[^"]*"#', '', $aicfab_out[0] ) === preg_replace( '#<img src="[^"]*"#', '', $aicfab_out[1] ) && false !== strpos( $aicfab_out[1], '<img src="http://mmbiz.qpic.cn/mmbiz_jpg/xyz/0"' ), 'Text that matches an image slot stays as written; only the generated image addresses differ.' );

drafts_reset();
drafts_settings();
drafts_local_article();
drafts_review( 1 );
$GLOBALS['aicfab_replies']['media/uploadimg'] = array( '{"errcode":-1,"errmsg":"offline rejected image"}' );
$result = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
check_drafts( is_wp_error( $result ) && ! in_array( 'draft/add', drafts_paths(), true ) && ! in_array( 'draft/update', drafts_paths(), true ) && ! AI_Chat_Bedrock_WeChat_Drafts::sent( 1 ), 'Edition image upload failure holds the writer instead of silently omitting a reviewed image.' );

// Real ability registration and MCP dispatch protect both review entrypoints even when
// draft sending is disabled; caller-provided reviewer identity never sets the WP actor.
drafts_reset();
drafts_settings( array( 'wechat_drafts_enabled' => false ) );
drafts_local_article();
$GLOBALS['aicfab_registered_abilities'] = array();
$drafts->register_abilities();
$registered = $GLOBALS['aicfab_registered_abilities'];
check_drafts( isset( $registered['ai-chat-bedrock/get-wechat-review'], $registered['ai-chat-bedrock/review-wechat-post'] ) && ! isset( $registered['ai-chat-bedrock/create-wechat-draft'] ), 'Protected review abilities can prepare input while the existing writer remains disabled.' );
$read_ability = $registered['ai-chat-bedrock/get-wechat-review'];
$write_ability = $registered['ai-chat-bedrock/review-wechat-post'];
$read = call_user_func( $read_ability['execute_callback'], array( 'post_id' => 1 ) );
check_drafts( ! is_wp_error( $read ) && 'review_missing' === $read['shortfall'] && true === $read_ability['meta']['annotations']['readonly'] && false === $write_ability['meta']['annotations']['readonly'], 'Registered callbacks expose read-only input and a separate attestation action.' );
$reflection = new ReflectionClass( 'AI_Chat_Bedrock_WP_MCP_Server' );
$server = $reflection->newInstanceWithoutConstructor();
$dispatch = $reflection->getMethod( 'execute_tool' );
if ( PHP_VERSION_ID < 80100 ) {
	$dispatch->setAccessible( true );
}
$set_ability = $registered['ai-chat-bedrock/set-wechat-edition'];
$get_ability = $registered['ai-chat-bedrock/get-wechat-edition'];
check_drafts( false === $set_ability['meta']['annotations']['readonly'] && true === $get_ability['meta']['annotations']['readonly'] && false === $set_ability['meta']['annotations']['destructive'] && false === $set_ability['input_schema']['additionalProperties'], 'Native edition abilities declare their metadata-only write and protected read accurately.' );
$GLOBALS['aicfab_cdn_attachments'] = true;
$GLOBALS['aicfab_user_id'] = 23;
$canonical = serialize( $GLOBALS['aicfab_posts'] );
$edition_input = drafts_edition_input( 1, array( 'title' => 'MCP curated edition', 'excerpt' => 'MCP public summary.' ) );
$result = $dispatch->invoke( $server, 'set_wechat_edition', $edition_input );
check_drafts( ! is_wp_error( $result ) && 23 === $result['edition']['author_user_id'] && $canonical === serialize( $GLOBALS['aicfab_posts'] ) && array() === $GLOBALS['aicfab_http'], 'Actual MCP setter stores the authenticated actor and independent edition against local attachments even when public attachment URLs are CDN URLs.' );
$result = $dispatch->invoke( $server, 'get_wechat_edition', array( 'post_id' => 1 ) );
check_drafts( ! is_wp_error( $result ) && 'MCP curated edition' === $result['edition']['title'] && 'review_missing' === $result['shortfall'], 'Actual MCP read returns the sanitized edition, exact digest and required independent-review shortfall.' );
$call_tool = $reflection->getMethod( 'call_tool' );
if ( PHP_VERSION_ID < 80100 ) {
	$call_tool->setAccessible( true );
}
$rpc = $call_tool->invoke( $server, 1, array( 'name' => 'get_wechat_edition', 'arguments' => array( 'post_id' => 2 ) ) );
check_drafts( true === $rpc['result']['isError'] && 'edition_missing' === $rpc['result']['structuredContent']['error']['code'] && 409 === $rpc['result']['structuredContent']['error']['data']['status'], 'MCP tool results preserve actionable structured preparation errors.' );
$review_input = drafts_review_input( 1 );
$review_input['reviewer_user_id'] = 999;
$GLOBALS['aicfab_user_id'] = 23;
$result = $dispatch->invoke( $server, 'review_wechat_post', $review_input );
check_drafts( ! is_wp_error( $result ) && 23 === $result['review']['reviewer_user_id'] && array() === $GLOBALS['aicfab_http'], 'The actual MCP review dispatch stores the authenticated actor, not a self-reported user ID, without contacting WeChat.' );
$result = $dispatch->invoke( $server, 'get_wechat_review', array( 'post_id' => 1 ) );
check_drafts( ! is_wp_error( $result ) && '' === $result['shortfall'] && $review_input['digest'] === $result['digest'], 'The actual MCP read dispatch returns current binding and stored review status.' );
foreach ( array( 'publish_posts', 'edit_post' ) as $cap ) {
	$GLOBALS['aicfab_caps'][ $cap ] = false;
	$read = $dispatch->invoke( $server, 'get_wechat_review', array( 'post_id' => 1 ) );
	$write = $dispatch->invoke( $server, 'review_wechat_post', $review_input );
	$set = $dispatch->invoke( $server, 'set_wechat_edition', $edition_input );
	check_drafts( false === call_user_func( $set_ability['permission_callback'], array( 'post_id' => 1 ) ) && false === call_user_func( $read_ability['permission_callback'], array( 'post_id' => 1 ) ) && false === call_user_func( $write_ability['permission_callback'], array( 'post_id' => 1 ) ) && 'forbidden' === $set->get_error_code() && 'forbidden' === $read->get_error_code() && 'forbidden' === $write->get_error_code() && array() === $GLOBALS['aicfab_http'], 'Ability permissions and real MCP dispatch enforce capability ' . $cap );
	$GLOBALS['aicfab_caps'][ $cap ] = true;
}
$GLOBALS['aicfab_caps'] = array();
$GLOBALS['aicfab_user_id'] = 0;
$denied = $server->check_permission( null );
$result = $dispatch->invoke( $server, 'review_wechat_post', $review_input );
$set = $dispatch->invoke( $server, 'set_wechat_edition', $edition_input );
check_drafts( is_wp_error( $denied ) && 'rest_forbidden' === $denied->get_error_code() && 'forbidden' === $set->get_error_code() && 'forbidden' === $result->get_error_code() && 23 === get_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::REVIEW_META, true )['reviewer_user_id'], 'Unauthenticated REST/MCP access cannot read or replace the edition, review actor or attestation.' );
$GLOBALS['aicfab_caps'] = array( 'publish_posts' => true, 'edit_post' => true );
unset( $GLOBALS['aicfab_user_id'] );
drafts_settings();
$result = $dispatch->invoke( $server, 'create_wechat_draft', array( 'post_ids' => array( 1 ) ) );
check_drafts( ! is_wp_error( $result ) && 'MCP curated edition' === drafts_sent_body()['articles'][0]['title'] && 'MCP public summary.' === drafts_sent_body()['articles'][0]['digest'], 'Actual MCP edition → independent review → sole writer flow reaches the native draft API with the independent title and excerpt.' );
unset( $GLOBALS['aicfab_cdn_attachments'] );

$read_more_html = '<p>' . str_repeat( '具身机器人实验。', 140 ) . '</p><ul><li>One</li></ul><img src="attachment:8" alt="Robot">';
$sentences      = array( 'Read more', 'Tap "Read more"', 'tap "Read more"', 'Watch this lesson' );
foreach ( array( 'on' => true, 'off' => false ) as $mode => $no_link ) {
	drafts_reset();
	drafts_settings( array( 'wechat_drafts_no_link' => $no_link ) );
	drafts_local_article( 1, array( 'html' => $read_more_html ) );
	drafts_review( 1 );
	$drafts = new AI_Chat_Bedrock_WeChat_Drafts();
	$snap = $drafts->ability_get_review( array( "post_id" => 1 ) );
	$GLOBALS['aicfab_http'] = array();
	$add    = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
	$sent   = drafts_sent_body();
	$json   = is_array( $sent ) ? $sent['articles'][0] : array( 'content' => '', 'content_source_url' => 'none' );
	check_drafts( ! is_wp_error( $add ) && null !== $sent, 'Fresh review, ' . $mode . ': draft/add is sent.' );
	if ( $no_link ) {
		check_drafts( '' === $json['content_source_url'], 'Option on: draft/add carries an empty content_source_url.' );
		foreach ( $sentences as $needle ) {
			check_drafts( false === strpos( $json['content'], $needle ), 'Option on: draft/add content has no "' . $needle . '" line.' );
		}
		check_drafts( false !== strpos( $json['content'], '具身机器人实验' ), 'Option on: the reviewed text is sent whole.' );
	} else {
		check_drafts( 'https://example.test/?p=1' === $json['content_source_url'] && false !== strpos( $json['content'], 'Tap "Read more" for the full article' ), 'Option off: the address and the Read more line are as before.' );
	}
	$GLOBALS['aicfab_http'] = array();
	$upd = $drafts->ability_create( array( 'post_ids' => array( 1 ) ) );
	$call = null;
	foreach ( $GLOBALS['aicfab_http'] as $c ) {
		if ( 'draft/update' === $c['path'] ) {
			$call = json_decode( $c['body'], true );
		}
	}
	check_drafts( ! is_wp_error( $upd ) && is_array( $call ), 'Fresh review, ' . $mode . ': draft/update is sent.' );
	if ( is_array( $call ) ) {
		$art = $call['articles'];
		check_drafts( $no_link ? ( '' === $art['content_source_url'] && false === strpos( $art['content'], 'Read more' ) ) : ( 'https://example.test/?p=1' === $art['content_source_url'] && false !== strpos( $art['content'], 'Read more' ) ), 'draft/update agrees with draft/add in ' . $mode . ' mode.' );
	}
	check_drafts( $no_link ? ( '' === $snap['input']['permalink'] && false === strpos( $snap['input']['article']['content'], 'Read more' ) ) : ( 'https://example.test/?p=1' === $snap['input']['permalink'] && false !== strpos( $snap['input']['article']['content'], 'Read more' ) ), 'The review snapshot shows what is sent (' . $mode . ').' );
}
// A post without a stored edition (written by hand): native video fallback and a non-native player, both modes.
drafts_reset();
drafts_settings();
$GLOBALS['aicfab_posts'][1]->post_content = '<p>Intro.</p><figure class="wp-block-video"><video src="x.mp4"></video></figure><p><a href="https://example.test/quiz">Take the quiz</a></p>';
foreach ( array( 'native' => 'wxv_1234567890', 'other' => '' ) as $kind => $video_id ) {
	if ( '' !== $video_id ) {
		update_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::VIDEO_META, $video_id );
	} else {
		delete_post_meta( 1, AI_Chat_Bedrock_WeChat_Drafts::VIDEO_META );
	}
	$off = AI_Chat_Bedrock_WeChat_Drafts::content( $GLOBALS['aicfab_posts'][1], array(), null, static function () { return ''; }, true );
	$on  = AI_Chat_Bedrock_WeChat_Drafts::content( $GLOBALS['aicfab_posts'][1], array(), null, static function () { return ''; }, false );
	check_drafts( is_string( $off ) && is_string( $on ) && 3 <= substr_count( $off, 'Read more' ) - ( 'native' === $kind ? 0 : 0 ) && false === strpos( $on, 'Read more' ) && false !== strpos( $on, 'Take the quiz' ), 'Hand-written post, ' . $kind . ' video: no Read more line when it has no address.' );
}
// Non-native players and long text without a link.
check_drafts( false === strpos( AI_Chat_Bedrock_WeChat_Drafts::without_players( '<video src="x.mp4"></video>', '', false ), 'Read more' ) && false !== strpos( AI_Chat_Bedrock_WeChat_Drafts::without_players( '<video src="x.mp4"></video>', '', true ), 'Read more' ), 'A non-native player line names Read more only when it has an address.' );
check_drafts( false === strpos( AI_Chat_Bedrock_WeChat_Drafts::clean_html( '<p><a href="https://example.test/q">Quiz</a></p>', false ), 'Read more' ) && '<p>Quiz</p>' === AI_Chat_Bedrock_WeChat_Drafts::clean_html( '<p><a href="https://example.test/q">Quiz</a></p>', false ), 'A lone link leaves its text without the hint.' );
$long = '<p>' . str_repeat( '长', 20000 ) . '</p>';
$cut  = AI_Chat_Bedrock_WeChat_Drafts::fit( $long, '', false );
check_drafts( is_wp_error( $cut ) && 'content_too_long' === $cut->get_error_code() && is_string( AI_Chat_Bedrock_WeChat_Drafts::fit( $long, '<p>Read more</p>', true ) ) && is_string( AI_Chat_Bedrock_WeChat_Drafts::fit( '<p>短</p>', '', false ) ), 'Over the limit with no address is refused; with one it is cut as before; a short article passes.' );
drafts_reset();
drafts_settings( array( 'wechat_drafts_no_link' => true ) );
drafts_reset();
drafts_settings( array( 'wechat_drafts_no_link' => true ) );
$refused = ( new AI_Chat_Bedrock_WeChat_Drafts() )->ability_set_edition( drafts_edition_input( 1, array( 'html' => $long ) ) );
$GLOBALS['aicfab_http'] = array();
check_drafts( is_wp_error( $refused ) && 'content_too_long' === $refused->get_error_code() && array() === $GLOBALS['aicfab_http'] && 'content_too_long' === ( new AI_Chat_Bedrock_WeChat_Drafts() )->ability_get_review( array( 'post_id' => 1 ) )->get_error_code() && is_wp_error( ( new AI_Chat_Bedrock_WeChat_Drafts() )->ability_create( array( 'post_ids' => array( 1 ) ) ) ) && array() === $GLOBALS['aicfab_http'], 'An oversized edition with the option on cannot be reviewed or sent; no call goes to WeChat.' );

// A manual creation of an oversized article with the address left empty: refused before the cover or any image is uploaded.
drafts_reset();
drafts_settings( array( 'wechat_drafts_no_link' => true ) );
$GLOBALS['aicfab_posts'][1]->post_content = '<p>' . str_repeat( '长', 20000 ) . '</p><img src="https://example.test/wp-content/uploads/2026/10/robot.jpg">';
$manual = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
$wrote  = array_intersect( drafts_paths(), array( 'material/add_material', 'media/uploadimg', 'draft/add', 'draft/update' ) );
check_drafts( is_wp_error( $manual ) && array() === $wrote, 'Manual creation of an oversized no-link article uploads no cover or image and writes no draft.' );
drafts_settings();
drafts_reset();
drafts_settings();
$GLOBALS['aicfab_posts'][1]->post_content = '<p>' . str_repeat( '长', 20000 ) . '</p>';
$linked = AI_Chat_Bedrock_WeChat_Drafts::create( array( 1 ), null, 'manual' );
check_drafts( ! is_wp_error( $linked ) && in_array( 'draft/add', drafts_paths(), true ), 'With the address, the same oversized article is still cut and sent as before.' );
array_map( 'unlink', glob( $aicfab_uploads . '/2026/10/*' ) );
@rmdir( $aicfab_uploads . '/2026/10' );
@rmdir( $aicfab_uploads . '/2026' );
@rmdir( $aicfab_uploads );


// --- A draft entry the plugin did not write is not followed ----------------------------

// Recorded before only the plugin could record a WeChat draft: an update or a deletion must not
// go to the media_id it names.
$aicfab_saved_meta                                     = isset( $GLOBALS['aicfab_meta'][ 990 ] ) ? $GLOBALS['aicfab_meta'][ 990 ] : null;
$GLOBALS['aicfab_meta'][ 990 ]['_aicfab_distribution'] = array(
	array( 'key' => 'wechat:FORGEDmediaid123', 'platform' => 'wechat', 'item_id' => 'FORGEDmediaid123', 'status' => 'planned', 'version' => 'idx:2', 'source' => 'agent' ),
);
check_drafts( null === AI_Chat_Bedrock_WeChat_Drafts::draft_of( 990 ), 'A draft entry an agent wrote is not taken as the post\'s draft.' );
$GLOBALS['aicfab_meta'][ 990 ]['_aicfab_distribution'][] = array( 'key' => 'wechat:REALmediaid12345', 'platform' => 'wechat', 'item_id' => 'REALmediaid12345', 'status' => 'planned', 'version' => 'idx:1', 'source' => 'wechat' );
$aicfab_real = AI_Chat_Bedrock_WeChat_Drafts::draft_of( 990 );
check_drafts( null !== $aicfab_real && 'REALmediaid12345' === $aicfab_real['media_id'] && 1 === $aicfab_real['index'], 'The plugin\'s own entry still is.' );
if ( null === $aicfab_saved_meta ) {
	unset( $GLOBALS['aicfab_meta'][ 990 ] );
} else {
	$GLOBALS['aicfab_meta'][ 990 ] = $aicfab_saved_meta;
}

// --- "Read more" left empty: what WeChat actually receives, in both modes -----------------------

if ( $failures ) {
	echo "FAIL:\n - " . implode( "\n - ", $failures ) . "\n";
	exit( 1 );
}
echo "OK: " . $draft_checks . " WeChat draft checks passed\n";
