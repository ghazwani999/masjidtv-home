<?php
/**
 * 404 page.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="tone-cream section page-main">
	<div class="wrap narrow">
		<div class="card entry error-404">
			<span class="num">٤٠٤</span>
			<h1 class="h2 big">الصفحة غير موجودة</h1>
			<p class="lead">ربما نُقلت الصفحة أو تغيّر رابطها.</p>
			<div class="actions"><a class="btn btn-yellow" href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة للرئيسية</a></div>
		</div>
	</div>
</main>
<?php
get_footer();
