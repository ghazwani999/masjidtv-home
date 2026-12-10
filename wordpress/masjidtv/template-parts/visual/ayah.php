<?php
/**
 * Verse-of-the-day screen.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="screen screen-ayah">
	<span class="ayah-label">آية اليوم</span>
	<p class="ayah"><?php echo esc_html( mtv( 'ayah' ) ); ?></p>
	<span class="ayah-ref"><?php echo esc_html( mtv( 'ayah_ref' ) ); ?></span>
</div>
