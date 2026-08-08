<?php
/**
 * Podcasts archive — /podcasts
 *
 * @package ThePost
 */
get_header();
?>
<div class="container" style="padding-top: var(--space-xl);">
	<h1><?php esc_html_e( 'অডিও', 'thepost' ); ?></h1>
</div>

<section class="content-section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( have_posts() ) : the_post(); thepost_render_card( get_post() ); endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'কোনো পডকাস্ট পাওয়া যায়নি।', 'thepost' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
