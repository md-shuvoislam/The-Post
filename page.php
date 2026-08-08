<?php
/**
 * Generic page template (About, etc.)
 *
 * @package ThePost
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class(); ?>>
	<header class="single-article__header container">
		<h1><?php the_title(); ?></h1>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="single-article__thumb container">
			<?php the_post_thumbnail( 'thepost-hero' ); ?>
		</div>
	<?php endif; ?>

	<div class="single-article__body">
		<?php the_content(); ?>
	</div>
</article>
<?php endwhile; ?>

<?php get_footer(); ?>
