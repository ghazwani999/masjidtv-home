<?php
/**
 * Site header.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip" href="#main">تخطَّ إلى المحتوى</a>

<header class="site-header">
	<div class="wrap header-row">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" rel="home"><?php bloginfo( 'name' ); ?></a>
		<?php endif; ?>
		<nav class="nav" id="nav" aria-label="القائمة الرئيسية">
			<?php masjidtv_nav_links( 'primary' ); ?>
		</nav>
		<a href="<?php echo esc_url( is_front_page() ? '#contact' : home_url( '/#contact' ) ); ?>" class="btn btn-yellow btn-sm header-cta"><?php echo esc_html( mtv( 'hero_btn1' ) ); ?></a>
		<button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="nav" aria-label="القائمة">
			<span></span><span></span><span></span>
		</button>
	</div>
</header>
