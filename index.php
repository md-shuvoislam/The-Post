<?php
/**
 * The main template file — required fallback for WordPress's template
 * hierarchy. front-page.php, single.php, page.php, archive.php, etc.
 * take priority whenever they apply; this only renders when none of
 * the more specific templates match.
 *
 * @package ThePost
 */
get_header();
?>

<div class="container" style="padding-top: var(--space-xl);">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<h1><?php single_post_title(); ?></h1>
	<?php endif; ?>
</div>

<section class="content-section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( have_posts() ) : the_post(); thepost_render_card( get_post() ); endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'কোনো কনটেন্ট পাওয়া যায়নি।', 'thepost' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
