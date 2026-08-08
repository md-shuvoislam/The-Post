<?php
/**
 * Browse by category — taxonomy-story_category.php
 *
 * Handles /browse/{term-slug}/ (default WP taxonomy URL). To also support
 * the live site's /browse?category=Post%20Politics query-string pattern,
 * see page-browse.php, which reads the `category` query var directly.
 *
 * @package ThePost
 */
get_header();
$current_term = get_queried_object();
?>

<div class="container" style="padding-top: var(--space-xl);">
	<h1><?php echo esc_html( $current_term->name ); ?></h1>
</div>

<section class="content-section">
	<div class="container">

		<div class="category-pills">
			<a href="<?php echo esc_url( home_url( '/browse' ) ); ?>"><?php esc_html_e( 'সব বিভাগ', 'thepost' ); ?></a>
			<?php
			$all_terms = get_terms( array( 'taxonomy' => 'story_category', 'hide_empty' => false ) );
			if ( ! is_wp_error( $all_terms ) ) {
				foreach ( $all_terms as $t ) {
					$active = ( $t->term_id === $current_term->term_id ) ? 'is-active' : '';
					echo '<a class="' . esc_attr( $active ) . '" href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
				}
			}
			?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( have_posts() ) : the_post(); thepost_render_card( get_post() ); endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'এই বিভাগে কোনো কনটেন্ট পাওয়া যায়নি।', 'thepost' ); ?></p>
		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
