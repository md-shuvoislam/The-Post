<?php
/**
 * Articles listing — automatically used for a Page with the slug "articles"
 * (WordPress's page-{slug}.php template hierarchy). Create a Page titled
 * "Articles" with slug "articles" in wp-admin — no manual template
 * selection needed, this file is picked up automatically. Lists native
 * WordPress posts (= "Articles" in this theme's content model).
 *
 * @package ThePost
 */
get_header();

$paged = max( 1, get_query_var( 'paged' ) );
$q = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 12,
	'paged'          => $paged,
) );
?>

<div class="container" style="padding-top: var(--space-xl);">
	<h1><?php esc_html_e( 'নিবন্ধ', 'thepost' ); ?></h1>
</div>

<section class="content-section">
	<div class="container">
		<?php if ( $q->have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( $q->have_posts() ) : $q->the_post(); thepost_render_card( get_post() ); endwhile; ?>
			</div>
			<div class="pagination">
				<?php
				echo paginate_links( array(
					'total'   => $q->max_num_pages,
					'current' => $paged,
				) );
				?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'কোনো নিবন্ধ পাওয়া যায়নি।', 'thepost' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>

<?php get_footer(); ?>
