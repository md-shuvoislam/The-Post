<?php
/**
 * Search results template.
 *
 * @package ThePost
 */
get_header();
?>

<div class="container" style="padding-top: var(--space-xl);">
	<h1>
		<?php
		printf(
			/* translators: %s: search query */
			esc_html__( 'অনুসন্ধানের ফলাফল: %s', 'thepost' ),
			'<span>' . esc_html( get_search_query() ) . '</span>'
		);
		?>
	</h1>
</div>

<section class="content-section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( have_posts() ) : the_post(); thepost_render_card( get_post() ); endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'কোনো ফলাফল পাওয়া যায়নি।', 'thepost' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
