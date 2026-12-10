<?php
/**
 * Site footer.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer tone-paper">
	<div class="wrap footer-row">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo"><?php bloginfo( 'name' ); ?></a>
		<span class="meta">
			<?php if ( mtv( 'email' ) ) : ?>
				<a href="<?php echo esc_url( 'mailto:' . mtv( 'email' ) ); ?>"><?php echo esc_html( mtv( 'email' ) ); ?></a>
			<?php endif; ?>
			<?php if ( mtv( 'city' ) ) : ?>
				· <?php echo esc_html( mtv( 'city' ) ); ?>
			<?php endif; ?>
		</span>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="meta footer-nav" aria-label="قائمة التذييل"><?php masjidtv_nav_links( 'footer' ); ?></nav>
		<?php endif; ?>
		<span class="meta" dir="ltr"><?php echo esc_html( mtv( 'domain' ) ); ?></span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
