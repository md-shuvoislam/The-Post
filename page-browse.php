<?php
/**
 * Browse — automatically used for a Page with slug "browse".
 * Supports thepost.bd's ?category=Post%20Politics URL pattern by
 * reading the `category` query var (falls back to showing everything).
 *
 * @package ThePost
 */
get_header();

$category_param = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';
$paged = max( 1, get_query_var( 'paged' ) );

$args = array(
	'post_type'      => array( 'post', 'video', 'podcast' ),
	'posts_per_page' => 12,
	'paged'          => $paged,
);

if ( $category_param ) {
	$args['tax_query'] = array( array(
		'taxonomy' => 'story_category',
		'field'    => 'name',
		'terms'    => $category_param,
	) );
}

$q = new WP_Query( $args );
?>

<div class="container" style="padding-top: var(--space-xl);">
	<h1><?php esc_html_e( 'সব বিভাগ', 'thepost' ); ?></h1>
</div>

<section class="content-section">
	<div class="container">

		<div class="category-pills">
			<a href="<?php echo esc_url( home_url( '/browse' ) ); ?>" class="<?php echo ! $category_param ? 'is-active' : ''; ?>"><?php esc_html_e( 'সব', 'thepost' ); ?></a>
			<?php
			$all_terms = get_terms( array( 'taxonomy' => 'story_category', 'hide_empty' => false ) );
			if ( ! is_wp_error( $all_terms ) ) {
				foreach ( $all_terms as $t ) {
					$active = ( $t->name === $category_param ) ? 'is-active' : '';
					$url = add_query_arg( 'category', rawurlencode( $t->name ), home_url( '/browse' ) );
					echo '<a class="' . esc_attr( $active ) . '" href="' . esc_url( $url ) . '">' . esc_html( $t->name ) . '</a>';
				}
			}
			?>
		</div>

		<?php if ( $q->have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( $q->have_posts() ) : $q->the_post(); thepost_render_card( get_post() ); endwhile; ?>
			</div>
			<div class="pagination">
				<?php echo paginate_links( array( 'total' => $q->max_num_pages, 'current' => $paged ) ); ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'কোনো কনটেন্ট পাওয়া যায়নি।', 'thepost' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>

	</div>
</section>

<?php get_footer(); ?>
