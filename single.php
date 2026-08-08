<?php
/**
 * Single article (native post) template.
 *
 * @package ThePost
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class(); ?>>

	<header class="single-article__header container">
		<?php
		$terms = get_the_terms( get_the_ID(), 'story_category' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			echo '<span class="eyebrow">' . esc_html( $terms[0]->name ) . '</span>';
		}
		?>
		<h1><?php the_title(); ?></h1>
		<div class="single-article__meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<span>&middot;</span>
			<span><?php echo esc_html( thepost_reading_time( get_the_ID() ) ); ?></span>
			<span>&middot;</span>
			<span><?php the_author(); ?></span>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="single-article__thumb container">
			<?php the_post_thumbnail( 'thepost-hero' ); ?>
		</div>
	<?php endif; ?>

	<div class="single-article__body">
		<?php the_content(); ?>
	</div>

	<div class="share-row">
		<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Share on Facebook', 'thepost' ); ?></a>
		<a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Share on X', 'thepost' ); ?></a>
	</div>

</article>

<?php
// Related stories from the same category.
$terms = get_the_terms( get_the_ID(), 'story_category' );
if ( $terms && ! is_wp_error( $terms ) ) {
	$related = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'tax_query'      => array( array(
			'taxonomy' => 'story_category',
			'field'    => 'term_id',
			'terms'    => $terms[0]->term_id,
		) ),
	) );
	if ( $related->have_posts() ) : ?>
		<section class="content-section content-section--alt">
			<div class="container">
				<div class="section-heading"><h2><?php esc_html_e( 'সম্পর্কিত নিবন্ধ', 'thepost' ); ?></h2></div>
				<div class="card-grid">
					<?php while ( $related->have_posts() ) : $related->the_post(); thepost_render_card( get_post() ); endwhile; ?>
				</div>
			</div>
		</section>
	<?php endif;
	wp_reset_postdata();
}

if ( comments_open() || get_comments_number() ) :
	echo '<div class="container">';
	comments_template();
	echo '</div>';
endif;
?>

<?php endwhile; ?>

<?php get_footer(); ?>
