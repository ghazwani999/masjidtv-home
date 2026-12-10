<?php
/**
 * Dark prayer-times screen. $args['ticker'] (bool) shows the announcement line.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

$show_ticker = ! empty( $args['ticker'] );
$schedule    = mtv_schedule();
$ticker      = mtv_lines( 'ticker' );
?>
<div class="screen" aria-label="معاينة حية لشاشة المسجد">
	<div class="screen-top">
		<span class="screen-date" data-date></span>
		<span class="screen-clock" data-clock></span>
	</div>
	<p class="screen-label" data-label>&nbsp;</p>
	<div class="screen-count" data-count>00:00</div>
	<ol class="prayers" data-prayers>
		<?php foreach ( $schedule as $p ) : ?>
			<li><b><?php echo esc_html( $p['name'] ); ?></b><span><?php echo esc_html( mtv_12h( $p['time'] ) ); ?></span></li>
		<?php endforeach; ?>
	</ol>
	<?php if ( $show_ticker && $ticker ) : ?>
		<div class="screen-ticker"><i class="dot dot-yellow"></i><span data-ticker><?php echo esc_html( $ticker[0] ); ?></span></div>
	<?php endif; ?>
</div>
