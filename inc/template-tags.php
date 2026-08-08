<?php
/**
 * Reusable template tags / helper markup.
 *
 * @package ThePost
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Render a single content card (article / video / podcast) for use in
 * homepage rows, archives, and the /browse grid.
 *
 * @param WP_Post $post_obj
 */
function thepost_render_card( $post_obj ) {
	$type = get_post_type( $post_obj );
	$permalink = get_permalink( $post_obj );
	$terms = get_the_terms( $post_obj, 'story_category' );
	$category_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	?>
	<article class="card">
		<a href="<?php echo esc_url( $permalink ); ?>" class="card__thumb">
			<?php if ( has_post_thumbnail( $post_obj ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_obj, 'thepost-card' ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/placeholder.jpg' ); ?>" alt="" />
			<?php endif; ?>
			<?php if ( 'video' === $type ) : ?>
				<span class="play-badge"><span>&#9654;</span></span>
			<?php endif; ?>
		</a>
		<?php if ( $category_name ) : ?>
			<span class="eyebrow"><?php echo esc_html( $category_name ); ?></span>
		<?php endif; ?>
		<h3><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title( $post_obj ) ); ?></a></h3>
		<p class="excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post_obj ), 18 ) ); ?></p>
		<span class="post-meta"><?php echo esc_html( get_the_date( '', $post_obj ) ); ?></span>
	</article>
	<?php
}

/**
 * A row of cards for a given post type, used on the homepage.
 *
 * @param string $post_type post|video|podcast
 * @param string $heading   Section heading text
 * @param string $archive_link
 * @param int    $count
 */
function thepost_render_section( $post_type, $heading, $archive_link, $count = 3 ) {
	$q = new WP_Query( array(
		'post_type'      => $post_type,
		'posts_per_page' => $count,
		'ignore_sticky_posts' => true,
	) );

	if ( ! $q->have_posts() ) {
		wp_reset_postdata();
		return;
	}
	?>
	<section class="content-section">
		<div class="container">
			<div class="section-heading">
				<h2><?php echo esc_html( $heading ); ?></h2>
				<a href="<?php echo esc_url( $archive_link ); ?>"><?php esc_html_e( 'সব দেখুন →', 'thepost' ); ?></a>
			</div>
			<div class="card-grid">
				<?php while ( $q->have_posts() ) : $q->the_post(); ?>
					<?php thepost_render_card( get_post() ); ?>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
}

/**
 * Simple বাংলা | EN language switch UI.
 *
 * This is a presentational stub only. For real multilingual content
 * (separate Bangla/English post content, not just a UI label), pair
 * this theme with Polylang or WPML — the switcher below should be
 * wired to whatever plugin you choose, e.g. via pll_the_languages()
 * if using Polylang.
 */
function thepost_language_switch() {
	$is_en = ( 'en' === get_query_var( 'lang', 'bn' ) );
	?>
	<div class="lang-switch">
		<a href="?lang=bn" class="<?php echo ! $is_en ? 'is-active' : ''; ?>">বাংলা</a>
		<span>|</span>
		<a href="?lang=en" class="<?php echo $is_en ? 'is-active' : ''; ?>">EN</a>
	</div>
	<?php
}

/**
 * Social links, pulled from Customizer settings (see inc/customizer.php).
 */
function thepost_social_links( $context = 'header' ) {
	$facebook  = get_theme_mod( 'thepost_facebook_url', 'https://www.facebook.com/thepost360' );
	$youtube   = get_theme_mod( 'thepost_youtube_url', 'https://www.youtube.com/@thepost-live' );
	$instagram = get_theme_mod( 'thepost_instagram_url', 'https://www.instagram.com/thepost.live/' );

	$class = 'header' === $context ? 'header-social' : 'site-footer__social';
	?>
	<div class="<?php echo esc_attr( $class ); ?>">
		<?php if ( $facebook ) : ?><a href="<?php echo esc_url( $facebook ); ?>" aria-label="Facebook" target="_blank" rel="noopener">FB</a><?php endif; ?>
		<?php if ( $youtube ) : ?><a href="<?php echo esc_url( $youtube ); ?>" aria-label="YouTube" target="_blank" rel="noopener">YT</a><?php endif; ?>
		<?php if ( $instagram ) : ?><a href="<?php echo esc_url( $instagram ); ?>" aria-label="Instagram" target="_blank" rel="noopener">IG</a><?php endif; ?>
	</div>
	<?php
}
