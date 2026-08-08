<?php
/**
 * Homepage template.
 *
 * @package ThePost
 */
get_header();

$featured_query = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 4,
	'ignore_sticky_posts' => true,
) );
?>

<?php if ( $featured_query->have_posts() ) : ?>
<section class="hero-featured">
	<div class="container hero-featured__grid">

		<?php $featured_query->the_post(); ?>
		<div class="hero-featured__main">
			<a href="<?php the_permalink(); ?>">
				<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'thepost-hero' ); endif; ?>
			</a>
			<?php
			$terms = get_the_terms( get_the_ID(), 'story_category' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				echo '<span class="eyebrow">' . esc_html( $terms[0]->name ) . '</span>';
			}
			?>
			<a href="<?php the_permalink(); ?>"><h1><?php the_title(); ?></h1></a>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
			<span class="post-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( thepost_reading_time( get_the_ID() ) ); ?></span>
		</div>

		<div class="hero-featured__side">
			<?php while ( $featured_query->have_posts() ) : $featured_query->the_post(); ?>
				<article>
					<a href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'thepost-card' ); endif; ?>
					</a>
					<a href="<?php the_permalink(); ?>"><h3><?php the_title(); ?></h3></a>
					<span class="post-meta"><?php echo esc_html( get_the_date() ); ?></span>
				</article>
			<?php endwhile; ?>
		</div>

	</div>
</section>
<?php wp_reset_postdata(); endif; ?>

<?php
thepost_render_section( 'post', __( 'পড়ুন — সাম্প্রতিক নিবন্ধ', 'thepost' ), home_url( '/articles' ), 3 );
thepost_render_section( 'video', __( 'দেখুন — ভিডিও', 'thepost' ), home_url( '/videos' ), 3 );
thepost_render_section( 'podcast', __( 'শুনুন — পডকাস্ট', 'thepost' ), home_url( '/podcasts' ), 3 );
?>

<section class="content-section content-section--alt">
	<div class="container">
		<div class="section-heading">
			<h2><?php esc_html_e( 'বিভাগ', 'thepost' ); ?></h2>
			<a href="<?php echo esc_url( home_url( '/browse' ) ); ?>"><?php esc_html_e( 'সব বিভাগ →', 'thepost' ); ?></a>
		</div>
		<div class="category-pills">
			<?php
			$cats = get_terms( array( 'taxonomy' => 'story_category', 'hide_empty' => false ) );
			if ( ! is_wp_error( $cats ) ) {
				foreach ( $cats as $cat ) {
					echo '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
				}
			}
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
