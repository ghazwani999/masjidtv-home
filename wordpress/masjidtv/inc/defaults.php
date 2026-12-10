<?php
/**
 * Default content for every Customizer field (taken from the services deck).
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

function masjidtv_defaults() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}

	$d = array(
		// Contact.
		'phone'          => '+966 54 045 0400',
		'whatsapp'       => '966540450400',
		'whatsapp_msg'   => 'السلام عليكم، أرغب في عرض سعر لشاشة MasjidTV',
		'email'          => 'rawayie1448@gmail.com',
		'city'           => 'الدمام',
		'domain'         => 'masjidtv.net',
		'contact_form'   => '',

		// Hero.
		'hero_pill'      => 'حلول الشاشات الذكية للمساجد',
		'hero_title'     => 'شاشة مسجدك',
		'hero_highlight' => 'أوضح وأسهل',
		'hero_lead'      => 'منصة متكاملة تعرض مواقيت الصلاة والإقامة والإعلانات والأذكار على شاشة واحدة، وتُدار بالكامل من هاتفك.',
		'hero_btn1'      => 'اطلب عرض سعر',
		'hero_btn2'      => 'تعرّف على الخدمات',

		// Services header.
		'services_title' => 'خدماتنا',
		'services_sub'   => 'منظومة متكاملة تغطي احتياجات شاشة المسجد، من التشغيل إلى الدعم الفني.',

		// Steps header.
		'steps_title'    => 'ثلاث خطوات للتشغيل',
		'steps_sub'      => 'من أول تواصل حتى تشغيل الشاشة في مسجدك.',

		// Pricing header.
		'pricing_title'  => 'باقات تناسب كل مسجد',
		'pricing_note'   => 'الاشتراك سنوي، ويُخصَّص لدعم تطوير التطبيق واستضافته.',

		// CTA.
		'cta_title'      => 'لنطوّر شاشة مسجدك معًا',
		'cta_lead'       => 'تواصل معنا اليوم، ونرد عليك خلال يوم عمل واحد بعرض يناسب احتياجات مسجدك.',

		// Demo screen.
		'ticker'         => "درس في التفسير بعد صلاة العشاء\nحلقة تحفيظ القرآن للأطفال بعد العصر\nنرجو إغلاق الهواتف أثناء الصلاة",
		'ayah'           => 'إِنَّ ٱلصَّلَوٰةَ كَانَتۡ عَلَى ٱلۡمُؤۡمِنِينَ كِتَٰبٗا مَّوۡقُوتٗا',
		'ayah_ref'       => 'سورة النساء ١٠٣',
		'alert_title'    => 'صلاة الجنازة',
		'alert_text'     => 'بعد صلاة العصر مباشرة',
	);

	// Prayer schedule: name, adhan (24h), iqama minutes (empty = none).
	$prayers = array(
		array( 'الفجر', '05:12', '25' ),
		array( 'الشروق', '06:33', '' ),
		array( 'الظهر', '11:58', '20' ),
		array( 'العصر', '15:01', '20' ),
		array( 'المغرب', '17:23', '10' ),
		array( 'العشاء', '18:53', '20' ),
	);
	foreach ( $prayers as $i => $p ) {
		$d[ "prayer_{$i}_name" ]  = $p[0];
		$d[ "prayer_{$i}_time" ]  = $p[1];
		$d[ "prayer_{$i}_iqama" ] = $p[2];
	}

	// Six services.
	$services = array(
		array( 'مواقيت الصلاة والإقامة', 'مواقيت دقيقة مع عدّ تنازلي واضح للإقامة.', 'مواقيت دقيقة وفق موقع المسجد وطريقة الحساب المعتمدة، مع عدّ تنازلي للإقامة يُرى بوضوح من أرجاء المسجد.', "حساب المواقيت حسب موقع المسجد\nعدّ تنازلي واضح للإقامة" ),
		array( 'الإعلانات والتنبيهات', 'نشر الدروس والمناسبات في وقتها المحدد.', 'انشر مواعيد الدروس وصلاة الجنائز وحملات التبرع في شريط متحرك أو صفحة كاملة، لتظهر في وقتها وتختفي تلقائيًا.', "عرض بشريط سفلي أو صفحة كاملة\nجدولة الظهور والإخفاء" ),
		array( 'الأذكار والآيات', 'أذكار ما بعد الصلاة وآية اليوم بخط مقروء.', 'تُعرض أذكار ما بعد الصلاة تلقائيًا، وتتخلل الأوقاتَ آيةٌ أو حديثٌ مختار بخط واضح يُقرأ من آخر المسجد.', "أذكار تلقائية بعد كل صلاة\nآية أو حديث اليوم" ),
		array( 'الإدارة من الهاتف', 'تحديث المحتوى فورًا ومن أي مكان.', 'عدّل موعد الإقامة أو أضف إعلانًا جديدًا من أي مكان، ليصل التحديث إلى الشاشة خلال لحظات.', "تعديل الإقامة والإعلانات\nتحديث فوري للشاشة" ),
		array( 'تعدد الشاشات', 'محتوى مستقل لكل مصلى من حساب واحد.', 'خصّص محتوى مستقلًا لمصلى الرجال ومصلى النساء والمدخل، وأدِر جميع الشاشات من حساب واحد.', "محتوى مستقل لكل شاشة\nإدارة موحّدة من حساب واحد" ),
		array( 'الاستضافة والدعم الفني', 'استضافة مستقرة وتطوير مستمر للتطبيق.', 'نتولى استضافة النظام وتطويره باستمرار، ويُخصَّص اشتراكك السنوي لدعم هذا التطوير، مع دعم فني يرافقك بعد التشغيل.', "استضافة مستقرة للنظام\nتحديثات وتطوير مستمر للتطبيق" ),
	);
	foreach ( $services as $i => $s ) {
		$n = $i + 1;
		$d[ "service_{$n}_title" ]   = $s[0];
		$d[ "service_{$n}_short" ]   = $s[1];
		$d[ "service_{$n}_long" ]    = $s[2];
		$d[ "service_{$n}_bullets" ] = $s[3];
	}

	// Three steps.
	$steps = array(
		array( 'تواصل معنا', 'أخبرنا بموقع المسجد وعدد الشاشات، واختر الباقة المناسبة.' ),
		array( 'التفعيل والضبط', 'نفعّل اشتراكك السنوي ونضبط المواقيت والإقامة بالتنسيق معك.' ),
		array( 'الإدارة والتحديث', 'تستلم حساب لوحة التحكم، وتحدّث المحتوى في أي وقت.' ),
	);
	foreach ( $steps as $i => $s ) {
		$n = $i + 1;
		$d[ "step_{$n}_title" ] = $s[0];
		$d[ "step_{$n}_text" ]  = $s[1];
	}

	// Three plans.
	$plans = array(
		array( 'الأساسية', '50 ريالًا', '/ سنويًا', "شاشة واحدة\nمواقيت الصلاة والإقامة\nالأذكار والآيات\nالإدارة من الهاتف", 'اشترك الآن', '' ),
		array( 'المتكاملة', '100 ريال', '/ سنويًا', "شاشتان\nجميع مزايا الباقة الأساسية\nالإعلانات والتنبيهات\nمحتوى مستقل لكل شاشة", 'اشترك الآن', 'الأكثر طلبًا' ),
		array( 'الجوامع الكبيرة', 'عرض مخصص', '', "عدد غير محدود من الشاشات\nمحتوى مستقل لكل مصلى\nصيانة دورية في الموقع\nمدير حساب مخصص", 'اطلب عرضًا', '' ),
	);
	foreach ( $plans as $i => $p ) {
		$n = $i + 1;
		$d[ "plan_{$n}_name" ]     = $p[0];
		$d[ "plan_{$n}_price" ]    = $p[1];
		$d[ "plan_{$n}_period" ]   = $p[2];
		$d[ "plan_{$n}_features" ] = $p[3];
		$d[ "plan_{$n}_button" ]   = $p[4];
		$d[ "plan_{$n}_badge" ]    = $p[5];
	}

	return $d;
}

/**
 * Read a theme option, falling back to the deck default.
 */
function mtv( $key ) {
	$d = masjidtv_defaults();
	return get_theme_mod( 'mtv_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/** Split a textarea option into non-empty lines. */
function mtv_lines( $key ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) mtv( $key ) ) ) ) );
}

/** Western digits to Arabic-Indic. */
function mtv_ar_digits( $s ) {
	return strtr( (string) $s, array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' ) );
}

/** "17:23" to "5:23". */
function mtv_12h( $hm ) {
	if ( ! preg_match( '/^(\d{1,2}):(\d{2})$/', trim( $hm ), $m ) ) {
		return $hm;
	}
	$h = ( (int) $m[1] + 11 ) % 12 + 1;
	return $h . ':' . $m[2];
}

/** Prayer schedule as an array for PHP and JS. */
function mtv_schedule() {
	$out = array();
	for ( $i = 0; $i < 6; $i++ ) {
		$iq    = trim( (string) mtv( "prayer_{$i}_iqama" ) );
		$out[] = array(
			'name'  => mtv( "prayer_{$i}_name" ),
			'time'  => mtv( "prayer_{$i}_time" ),
			'iqama' => '' === $iq ? null : (int) $iq,
		);
	}
	return $out;
}

/** WhatsApp link, optionally with the prefilled message. */
function mtv_whatsapp_url( $with_message = false ) {
	$num = preg_replace( '/\D+/', '', (string) mtv( 'whatsapp' ) );
	$url = 'https://wa.me/' . $num;
	if ( $with_message && mtv( 'whatsapp_msg' ) ) {
		$url .= '?text=' . rawurlencode( mtv( 'whatsapp_msg' ) );
	}
	return $url;
}
