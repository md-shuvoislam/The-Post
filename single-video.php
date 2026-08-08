<?php
/**
 * Single video template.
 *
 * Expects a post meta field `video_url` (YouTube/Vimeo URL) set per video.
 * Add a custom field named `video_url` when publishing, or wire this up
 * to Advanced Custom Fields if you prefer a nicer editor UI.
 *
 * @package ThePost
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class(); ?>>

	<header class="single-article__header container">
		<span class="eyebrow"><?php esc_html_e( 'ভিডিও', 'thepost' ); ?></span>
		<h1><?php the_title(); ?></h1>
		<div class="single-article__meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
		</div>
	</header>

	<div class="video-embed container">
		<?php
		$video_url = get_post_meta( get_the_ID(), 'video_url', true );
		if ( $video_url ) {
			echo '<div class="ratio-16-9">' . wp_oembed_get( esc_url( $video_url ) ) . '</div>';
		} elseif ( has_post_thumbnail() ) {
			the_post_thumbnail( 'thepost-hero' );
		}
		?>
	</div>

	<div class="single-article__body">
		<?php the_content(); ?>
	</div>

</article>
<?php endwhile; ?>

<?php get_footer(); ?>
