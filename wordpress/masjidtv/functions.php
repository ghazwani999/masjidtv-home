<?php
/**
 * MasjidTV theme setup.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

define( 'MASJIDTV_VERSION', '1.0.0' );

require get_template_directory() . '/inc/defaults.php';
require get_template_directory() . '/inc/customizer.php';

function masjidtv_setup() {
	load_theme_textdomain( 'masjidtv', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	register_nav_menus(
		array(
			'primary' => 'القائمة الرئيسية',
			'footer'  => 'قائمة التذييل',
		)
	);
}
add_action( 'after_setup_theme', 'masjidtv_setup' );

function masjidtv_assets() {
	wp_enqueue_style(
		'masjidtv-fonts',
		'https://fonts.googleapis.com/css2?family=Amiri+Quran&family=Baloo+Bhaijaan+2:wght@500;600;700;800&family=Readex+Pro:wght@300;400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'masjidtv-main', get_template_directory_uri() . '/assets/css/main.css', array( 'masjidtv-fonts' ), MASJIDTV_VERSION );
	wp_enqueue_script( 'masjidtv-app', get_template_directory_uri() . '/assets/js/app.js', array(), MASJIDTV_VERSION, true );

	$data = array(
		'schedule' => array_map(
			function ( $p ) {
				return array( $p['name'], $p['time'], $p['iqama'] );
			},
			mtv_schedule()
		),
		'ticker'   => mtv_lines( 'ticker' ),
	);
	wp_add_inline_script( 'masjidtv-app', 'window.MTV_DATA = ' . wp_json_encode( $data ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'masjidtv_assets' );

/** Preconnect to Google Fonts. */
function masjidtv_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'masjidtv_resource_hints', 10, 2 );

function masjidtv_meta() {
	echo '<meta name="theme-color" content="#f8efdb">' . "\n";
	if ( is_front_page() ) {
		echo '<meta name="description" content="' . esc_attr( mtv( 'hero_lead' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'masjidtv_meta', 1 );

/** Fallback menu when no menu is assigned: anchors to front-page sections. */
function masjidtv_menu_fallback() {
	$base  = is_front_page() ? '' : home_url( '/' );
	$items = array(
		'#services' => 'خدماتنا',
		'#steps'    => 'خطوات التشغيل',
		'#pricing'  => 'الباقات',
		'#contact'  => 'تواصل معنا',
	);
	foreach ( $items as $hash => $label ) {
		printf( '<a href="%s">%s</a>', esc_url( $base . $hash ), esc_html( $label ) );
	}
}

/** Strip <ul>/<li> from wp_nav_menu so links sit directly in .nav. */
function masjidtv_nav_links( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		masjidtv_menu_fallback();
		return;
	}
	$menu = wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'echo'           => false,
			'items_wrap'     => '%3$s',
			'depth'          => 1,
		)
	);
	echo wp_kses_post( strip_tags( $menu, '<a>' ) );
}

/** Pill with green dot. */
function masjidtv_pill( $text, $extra_class = '' ) {
	printf( '<span class="pill %s"><i class="dot"></i>%s</span>', esc_attr( $extra_class ), esc_html( $text ) );
}

/** Yellow-dot bullet list from a textarea option. */
function masjidtv_bullets( $key ) {
	$lines = mtv_lines( $key );
	if ( ! $lines ) {
		return;
	}
	echo '<ul class="bullets">';
	foreach ( $lines as $line ) {
		echo '<li>' . esc_html( $line ) . '</li>';
	}
	echo '</ul>';
}

/**
 * The theme is Arabic-only: keep the page right-to-left even when the
 * WordPress admin language is not Arabic.
 */
function masjidtv_language_attributes( $output ) {
	if ( is_admin() || is_rtl() ) {
		return $output;
	}
	return 'lang="ar" dir="rtl"';
}
add_filter( 'language_attributes', 'masjidtv_language_attributes' );
