<?php
/**
 * Phone control-panel demo.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="phone">
	<h4>لوحة التحكم</h4>
	<div class="field">إقامة صلاة العشاء</div>
	<div class="field field-yellow">بعد <span id="iqamaMin">١٥</span> دقيقة</div>
	<div class="stepper">
		<button type="button" data-step="-1" aria-label="إنقاص دقيقة">−</button>
		<button type="button" data-step="1" aria-label="زيادة دقيقة">+</button>
	</div>
	<div class="field">إضافة إعلان +</div>
	<button type="button" class="btn btn-yellow btn-block" id="pushBtn">تحديث الشاشة</button>
	<p class="toast" id="toast" role="status" aria-live="polite">✓ تم التحديث بنجاح</p>
</div>
