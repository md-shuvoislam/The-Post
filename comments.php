<?php
/**
 * Comments template.
 *
 * @package ThePost
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area" style="max-width:760px;margin:var(--space-xl) auto;">

	<?php if ( have_comments() ) : ?>
		<h2><?php comments_number( __( 'কোনো মন্তব্য নেই', 'thepost' ), __( '১টি মন্তব্য', 'thepost' ), __( '% টি মন্তব্য', 'thepost' ) ); ?></h2>
		<ol class="comment-list">
			<?php
			wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) );
			?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php comment_form(); ?>

</div>
