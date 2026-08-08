<?php
/**
 * Simple meta boxes so editors can paste a video/podcast URL from the
 * post editor screen, instead of using the raw Custom Fields panel.
 *
 * @package ThePost
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function thepost_add_meta_boxes() {
	add_meta_box(
		'thepost_video_url',
		__( 'Video URL (YouTube/Vimeo)', 'thepost' ),
		'thepost_render_video_meta_box',
		'video',
		'normal',
		'high'
	);

	add_meta_box(
		'thepost_audio_url',
		__( 'Audio File URL (mp3)', 'thepost' ),
		'thepost_render_audio_meta_box',
		'podcast',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'thepost_add_meta_boxes' );

function thepost_render_video_meta_box( $post ) {
	wp_nonce_field( 'thepost_save_meta', 'thepost_meta_nonce' );
	$value = get_post_meta( $post->ID, 'video_url', true );
	echo '<label for="thepost_video_url" style="display:block;margin-bottom:6px;">' . esc_html__( 'Paste the full YouTube or Vimeo URL:', 'thepost' ) . '</label>';
	echo '<input type="url" id="thepost_video_url" name="thepost_video_url" value="' . esc_attr( $value ) . '" style="width:100%;" placeholder="https://www.youtube.com/watch?v=..." />';
}

function thepost_render_audio_meta_box( $post ) {
	wp_nonce_field( 'thepost_save_meta', 'thepost_meta_nonce' );
	$value = get_post_meta( $post->ID, 'audio_url', true );
	echo '<label for="thepost_audio_url" style="display:block;margin-bottom:6px;">' . esc_html__( 'Paste the direct .mp3 file URL:', 'thepost' ) . '</label>';
	echo '<input type="url" id="thepost_audio_url" name="thepost_audio_url" value="' . esc_attr( $value ) . '" style="width:100%;" placeholder="https://example.com/episode.mp3" />';
}

function thepost_save_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['thepost_meta_nonce'] ) || ! wp_verify_nonce( $_POST['thepost_meta_nonce'], 'thepost_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( isset( $_POST['thepost_video_url'] ) ) {
		update_post_meta( $post_id, 'video_url', esc_url_raw( wp_unslash( $_POST['thepost_video_url'] ) ) );
	}
	if ( isset( $_POST['thepost_audio_url'] ) ) {
		update_post_meta( $post_id, 'audio_url', esc_url_raw( wp_unslash( $_POST['thepost_audio_url'] ) ) );
	}
}
add_action( 'save_post', 'thepost_save_meta_boxes' );
