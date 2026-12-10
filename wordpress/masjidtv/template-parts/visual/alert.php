<?php
/**
 * Alert screen.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

$ticker = mtv_lines( 'ticker' );
?>
<div class="screen">
	<div class="screen-top"><span class="screen-date">تنبيه</span><span class="screen-clock" data-clock></span></div>
	<div class="alert-box">
		<strong><?php echo esc_html( mtv( 'alert_title' ) ); ?></strong>
		<span><?php echo esc_html( mtv( 'alert_text' ) ); ?></span>
	</div>
	<?php if ( $ticker ) : ?>
		<div class="screen-ticker"><i class="dot dot-yellow"></i><span><?php echo esc_html( $ticker[0] ); ?></span></div>
	<?php endif; ?>
</div>
