<?php
/**
 * 404 template.
 *
 * @package ThePost
 */
get_header();
?>

<div class="container text-center" style="padding: var(--space-2xl) 0;">
	<h1><?php esc_html_e( '৪০৪ — পাতাটি খুঁজে পাওয়া যায়নি', 'thepost' ); ?></h1>
	<p><?php esc_html_e( 'দুঃখিত, আপনি যে পাতাটি খুঁজছেন তা পাওয়া যায়নি।', 'thepost' ); ?></p>
	<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'হোমপেজে ফিরে যান', 'thepost' ); ?></a>
</div>

<?php get_footer(); ?>
