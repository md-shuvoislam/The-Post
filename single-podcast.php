<?php
/**
 * Single podcast template.
 *
 * Expects a post meta field `audio_url` pointing to an mp3/audio file,
 * OR simply use the native WordPress Audio block inside the editor —
 * either will render.
 *
 * @package ThePost
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class(); ?>>

	<header class="single-article__header container">
		<span class="eyebrow"><?php esc_html_e( 'অডিও', 'thepost' ); ?></span>
		<h1><?php the_title(); ?></h1>
		<div class="single-article__meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="single-article__thumb container">
			<?php the_post_thumbnail( 'thepost-hero' ); ?>
		</div>
	<?php endif; ?>

	<div class="podcast-player container">
		<?php
		$audio_url = get_post_meta( get_the_ID(), 'audio_url', true );
		if ( $audio_url ) {
			echo wp_audio_shortcode( array( 'src' => esc_url( $audio_url ) ) );
		}
		?>
	</div>

	<div class="single-article__body">
		<?php the_content(); ?>
	</div>

</article>
<?php endwhile; ?>

<?php get_footer(); ?>
