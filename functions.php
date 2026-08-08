<?php
/**
 * The Post theme functions and definitions.
 *
 * Content model:
 * - "Article" (নিবন্ধ)  → native WP `post`
 * - "Video"   (ভিডিও)   → custom post type `video`
 * - "Podcast" (অডিও)    → custom post type `podcast`
 * - Shared taxonomy `story_category` (রাজনীতি / সংস্কৃতি / জলবায়ু / …)
 *   is registered against all three so /browse?category=... style
 *   filtering works across content types, matching the live site.
 *
 * @package ThePost
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'THEPOST_VERSION', '1.0.0' );

/* ==========================================================================
   1. THEME SETUP
   ========================================================================== */
function thepost_setup() {
	load_theme_textdomain( 'thepost', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// Image sizes used across cards / hero.
	add_image_size( 'thepost-card', 640, 400, true );
	add_image_size( 'thepost-hero', 1200, 750, true );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'thepost' ),
		'footer-read'    => __( 'Footer: Read', 'thepost' ),
		'footer-watch'   => __( 'Footer: Watch & Listen', 'thepost' ),
		'footer-explore' => __( 'Footer: Explore', 'thepost' ),
		'footer-about'   => __( 'Footer: About', 'thepost' ),
	) );
}
add_action( 'after_setup_theme', 'thepost_setup' );

/* ==========================================================================
   2. ENQUEUE STYLES & SCRIPTS
   ========================================================================== */
function thepost_scripts() {
	wp_enqueue_style( 'thepost-style', get_stylesheet_uri(), array(), THEPOST_VERSION );

	// Google Fonts — swap for the real brand font names once confirmed.
	wp_enqueue_style( 'thepost-fonts', 'https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Tiro+Bangla&family=Inter:wght@400;500;600;700&display=swap', array(), null );

	wp_enqueue_script( 'thepost-main', get_template_directory_uri() . '/js/main.js', array(), THEPOST_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'thepost_scripts' );

/* ==========================================================================
   3. CUSTOM POST TYPES: Video, Podcast
   ========================================================================== */
function thepost_register_post_types() {

	register_post_type( 'video', array(
		'labels' => array(
			'name'               => __( 'Videos', 'thepost' ),
			'singular_name'      => __( 'Video', 'thepost' ),
			'add_new_item'       => __( 'Add New Video', 'thepost' ),
			'edit_item'          => __( 'Edit Video', 'thepost' ),
			'all_items'          => __( 'All Videos', 'thepost' ),
		),
		'public'        => true,
		'has_archive'   => 'videos',
		'rewrite'       => array( 'slug' => 'videos', 'with_front' => false ),
		'menu_icon'     => 'dashicons-video-alt3',
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
		'show_in_rest'  => true,
		'menu_position' => 5,
	) );

	register_post_type( 'podcast', array(
		'labels' => array(
			'name'               => __( 'Podcasts', 'thepost' ),
			'singular_name'      => __( 'Podcast', 'thepost' ),
			'add_new_item'       => __( 'Add New Podcast', 'thepost' ),
			'edit_item'          => __( 'Edit Podcast', 'thepost' ),
			'all_items'          => __( 'All Podcasts', 'thepost' ),
		),
		'public'        => true,
		'has_archive'   => 'podcasts',
		'rewrite'       => array( 'slug' => 'podcasts', 'with_front' => false ),
		'menu_icon'     => 'dashicons-microphone',
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
		'show_in_rest'  => true,
		'menu_position' => 6,
	) );
}
add_action( 'init', 'thepost_register_post_types' );

/* ==========================================================================
   4. SHARED TAXONOMY: story_category (Politics / Culture / Climate / …)
   ========================================================================== */
function thepost_register_taxonomies() {
	register_taxonomy( 'story_category', array( 'post', 'video', 'podcast' ), array(
		'labels' => array(
			'name'          => __( 'Categories', 'thepost' ),
			'singular_name' => __( 'Category', 'thepost' ),
		),
		'hierarchical'  => true,
		'public'        => true,
		'show_in_rest'  => true,
		'rewrite'       => array( 'slug' => 'browse' ), // matches /browse?category=... behaviour via query var below
	) );
}
add_action( 'init', 'thepost_register_taxonomies' );

/**
 * Support ?category=Slug on /browse, mirroring the live site's URL pattern
 * (thepost.bd/browse?category=Post%20Politics) instead of only the default
 * /browse/term-slug/ taxonomy URL. Both will work.
 */
function thepost_browse_query_var( $vars ) {
	$vars[] = 'category';
	return $vars;
}
add_filter( 'query_vars', 'thepost_browse_query_var' );

/* ==========================================================================
   5. NAV MENU FALLBACK (so the theme still renders before menus are set)
   ========================================================================== */
function thepost_default_menu() {
	echo '<ul>';
	echo '<li><a href="' . esc_url( home_url( '/videos' ) ) . '">' . esc_html__( 'দেখুন', 'thepost' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/articles' ) ) . '">' . esc_html__( 'পড়ুন', 'thepost' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/podcasts' ) ) . '">' . esc_html__( 'শুনুন', 'thepost' ) . '</a></li>';
	echo '</ul>';
}

/* ==========================================================================
   6. HELPERS
   ========================================================================== */
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/meta-boxes.php';

/**
 * Content-type-aware permalink label, e.g. for share rows / meta.
 */
function thepost_reading_time( $post_id ) {
	$content   = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes   = max( 1, ceil( $word_count / 200 ) );
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'thepost' ), $minutes );
}

/**
 * Excerpt length tuned for card grids.
 */
function thepost_custom_excerpt_length( $length ) {
	return 20;
}
add_filter( 'excerpt_length', 'thepost_custom_excerpt_length' );
