</main><!-- #main -->

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">

			<div class="site-footer__brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<strong><?php bloginfo( 'name' ); ?></strong>
				<?php endif; ?>
				<p><?php bloginfo( 'description' ); ?></p>
				<h4 style="margin-top:24px;"><?php esc_html_e( 'অনুসরণ করুন', 'thepost' ); ?></h4>
				<?php thepost_social_links( 'footer' ); ?>
			</div>

			<div class="site-footer__col">
				<h4><?php esc_html_e( 'পড়ুন', 'thepost' ); ?></h4>
				<?php if ( has_nav_menu( 'footer-read' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer-read', 'container' => false ) ); ?>
				<?php else : ?>
					<ul><li><a href="<?php echo esc_url( home_url( '/articles' ) ); ?>"><?php esc_html_e( 'নিবন্ধ', 'thepost' ); ?></a></li></ul>
				<?php endif; ?>
			</div>

			<div class="site-footer__col">
				<h4><?php esc_html_e( 'দেখুন ও শুনুন', 'thepost' ); ?></h4>
				<?php if ( has_nav_menu( 'footer-watch' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer-watch', 'container' => false ) ); ?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/podcasts' ) ); ?>"><?php esc_html_e( 'অডিও', 'thepost' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/videos' ) ); ?>"><?php esc_html_e( 'ভিডিও', 'thepost' ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="site-footer__col">
				<h4><?php esc_html_e( 'অন্বেষণ', 'thepost' ); ?></h4>
				<?php if ( has_nav_menu( 'footer-explore' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer-explore', 'container' => false ) ); ?>
				<?php else : ?>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/browse' ) ); ?>"><?php esc_html_e( 'সব বিভাগ', 'thepost' ); ?></a></li>
						<?php
						$terms = get_terms( array( 'taxonomy' => 'story_category', 'hide_empty' => false, 'number' => 5 ) );
						if ( ! is_wp_error( $terms ) ) {
							foreach ( $terms as $term ) {
								echo '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
							}
						}
						?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="site-footer__col">
				<h4><?php esc_html_e( 'সম্পর্কে', 'thepost' ); ?></h4>
				<?php if ( has_nav_menu( 'footer-about' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer-about', 'container' => false ) ); ?>
				<?php else : ?>
					<ul><li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'আমাদের সম্পর্কে', 'thepost' ); ?></a></li></ul>
				<?php endif; ?>
			</div>

		</div>

		<div class="site-footer__bottom">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'সর্বস্বত্ব সংরক্ষিত।', 'thepost' ); ?></span>
			<?php thepost_language_switch(); ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
