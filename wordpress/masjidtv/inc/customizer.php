<?php
/**
 * Customizer: every text on the front page is editable from
 * المظهر ← تخصيص ← إعدادات MasjidTV.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

function masjidtv_customize_register( WP_Customize_Manager $wp_customize ) {

	$wp_customize->add_panel(
		'masjidtv',
		array(
			'title'    => 'إعدادات MasjidTV',
			'priority' => 20,
		)
	);

	// section id => [title, fields[key => [label, type]]].
	$sections = array(
		'mtv_contact' => array(
			'التواصل',
			array(
				'phone'        => array( 'رقم الهاتف (للعرض)', 'text' ),
				'whatsapp'     => array( 'رقم واتساب بالصيغة الدولية (أرقام فقط)', 'text' ),
				'whatsapp_msg' => array( 'رسالة واتساب الجاهزة', 'text' ),
				'email'        => array( 'البريد الإلكتروني', 'email' ),
				'city'         => array( 'المدينة', 'text' ),
				'domain'       => array( 'النطاق المعروض في التذييل', 'text' ),
				'contact_form' => array( 'رمز نموذج تواصل اختياري (مثل [contact-form-7 id="1"])', 'text' ),
			),
		),
		'mtv_hero' => array(
			'الواجهة الرئيسية',
			array(
				'hero_pill'      => array( 'الشارة', 'text' ),
				'hero_title'     => array( 'العنوان', 'text' ),
				'hero_highlight' => array( 'العبارة المميّزة (على الأصفر)', 'text' ),
				'hero_lead'      => array( 'الوصف', 'textarea' ),
				'hero_btn1'      => array( 'نص الزر الرئيسي', 'text' ),
				'hero_btn2'      => array( 'نص الزر الثانوي', 'text' ),
			),
		),
		'mtv_services' => array(
			'الخدمات',
			array(
				'services_title' => array( 'عنوان القسم', 'text' ),
				'services_sub'   => array( 'وصف القسم', 'textarea' ),
			),
		),
		'mtv_screen' => array(
			'الشاشة التجريبية والمواقيت',
			array(
				'ticker'      => array( 'إعلانات الشريط (سطر لكل إعلان)', 'textarea' ),
				'alert_title' => array( 'عنوان التنبيه', 'text' ),
				'alert_text'  => array( 'نص التنبيه', 'text' ),
				'ayah'        => array( 'آية اليوم', 'textarea' ),
				'ayah_ref'    => array( 'مرجع الآية', 'text' ),
			),
		),
		'mtv_steps' => array(
			'خطوات التشغيل',
			array(
				'steps_title' => array( 'عنوان القسم', 'text' ),
				'steps_sub'   => array( 'وصف القسم', 'text' ),
			),
		),
		'mtv_pricing' => array(
			'الباقات',
			array(
				'pricing_title' => array( 'عنوان القسم', 'text' ),
				'pricing_note'  => array( 'ملاحظة أسفل الباقات', 'text' ),
			),
		),
		'mtv_cta' => array(
			'دعوة التواصل',
			array(
				'cta_title' => array( 'العنوان', 'text' ),
				'cta_lead'  => array( 'الوصف', 'textarea' ),
			),
		),
	);

	// Repeated groups.
	for ( $i = 0; $i < 6; $i++ ) {
		$n = mtv_ar_digits( $i + 1 );
		$sections['mtv_screen'][1][ "prayer_{$i}_name" ]  = array( "الصلاة {$n}: الاسم", 'text' );
		$sections['mtv_screen'][1][ "prayer_{$i}_time" ]  = array( "الصلاة {$n}: وقت الأذان (24 ساعة، مثل 17:23)", 'text' );
		$sections['mtv_screen'][1][ "prayer_{$i}_iqama" ] = array( "الصلاة {$n}: دقائق الإقامة (فارغ = بلا إقامة)", 'number' );
	}
	for ( $i = 1; $i <= 6; $i++ ) {
		$n = mtv_ar_digits( $i );
		$sections['mtv_services'][1][ "service_{$i}_title" ]   = array( "الخدمة {$n}: العنوان", 'text' );
		$sections['mtv_services'][1][ "service_{$i}_short" ]   = array( "الخدمة {$n}: وصف البطاقة", 'textarea' );
		$sections['mtv_services'][1][ "service_{$i}_long" ]    = array( "الخدمة {$n}: الوصف التفصيلي", 'textarea' );
		$sections['mtv_services'][1][ "service_{$i}_bullets" ] = array( "الخدمة {$n}: البنود (سطر لكل بند)", 'textarea' );
	}
	for ( $i = 1; $i <= 3; $i++ ) {
		$n = mtv_ar_digits( $i );
		$sections['mtv_steps'][1][ "step_{$i}_title" ] = array( "الخطوة {$n}: العنوان", 'text' );
		$sections['mtv_steps'][1][ "step_{$i}_text" ]  = array( "الخطوة {$n}: الوصف", 'textarea' );

		$sections['mtv_pricing'][1][ "plan_{$i}_name" ]     = array( "الباقة {$n}: الاسم", 'text' );
		$sections['mtv_pricing'][1][ "plan_{$i}_price" ]    = array( "الباقة {$n}: السعر", 'text' );
		$sections['mtv_pricing'][1][ "plan_{$i}_period" ]   = array( "الباقة {$n}: المدة (مثل / سنويًا)", 'text' );
		$sections['mtv_pricing'][1][ "plan_{$i}_features" ] = array( "الباقة {$n}: المزايا (سطر لكل ميزة)", 'textarea' );
		$sections['mtv_pricing'][1][ "plan_{$i}_button" ]   = array( "الباقة {$n}: نص الزر", 'text' );
		$sections['mtv_pricing'][1][ "plan_{$i}_badge" ]    = array( "الباقة {$n}: شارة التمييز (فارغ = عادية)", 'text' );
	}

	$defaults = masjidtv_defaults();
	$priority = 10;

	foreach ( $sections as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => $section[0],
				'panel'    => 'masjidtv',
				'priority' => $priority++,
			)
		);

		foreach ( $section[1] as $key => $field ) {
			list( $label, $type ) = $field;

			switch ( $type ) {
				case 'textarea':
					$sanitize = 'sanitize_textarea_field';
					break;
				case 'email':
					$sanitize = 'sanitize_email';
					break;
				case 'number':
					$sanitize = 'masjidtv_sanitize_optional_int';
					break;
				default:
					$sanitize = 'sanitize_text_field';
			}

			$wp_customize->add_setting(
				'mtv_' . $key,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => $sanitize,
				)
			);
			$wp_customize->add_control(
				'mtv_' . $key,
				array(
					'label'   => $label,
					'section' => $section_id,
					'type'    => $type,
				)
			);
		}
	}
}
add_action( 'customize_register', 'masjidtv_customize_register' );

function masjidtv_sanitize_optional_int( $value ) {
	$value = trim( (string) $value );
	return '' === $value ? '' : (string) absint( $value );
}
