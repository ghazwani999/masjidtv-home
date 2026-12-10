<?php
/**
 * Front page: the full MasjidTV landing page.
 * All text is editable in المظهر ← تخصيص ← إعدادات MasjidTV.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

get_header();

$visuals = array(
	1 => array( 'prayer', array( 'ticker' => false ) ),
	2 => array( 'alert', array() ),
	3 => array( 'ayah', array() ),
	4 => array( 'phone', array() ),
	5 => array( 'multi', array() ),
	6 => array( 'support', array() ),
);
?>
<main id="main">

<!-- HERO -->
<section class="hero tone-cream" id="top">
	<div class="wrap split">
		<div class="copy">
			<?php masjidtv_pill( mtv( 'hero_pill' ) ); ?>
			<h1 class="display">
				<span class="line"><?php echo esc_html( mtv( 'hero_title' ) ); ?></span>
				<?php if ( mtv( 'hero_highlight' ) ) : ?>
					<span class="highlight"><?php echo esc_html( mtv( 'hero_highlight' ) ); ?></span>
				<?php endif; ?>
			</h1>
			<p class="lead"><?php echo esc_html( mtv( 'hero_lead' ) ); ?></p>
			<div class="actions">
				<a href="#contact" class="btn btn-yellow"><?php echo esc_html( mtv( 'hero_btn1' ) ); ?></a>
				<a href="#services" class="btn btn-white"><?php echo esc_html( mtv( 'hero_btn2' ) ); ?></a>
			</div>
		</div>
		<div class="visual">
			<?php get_template_part( 'template-parts/visual/prayer', null, array( 'ticker' => true ) ); ?>
		</div>
	</div>
</section>

<!-- SERVICES GRID -->
<section class="tone-paper section" id="services">
	<div class="wrap">
		<header class="section-head">
			<h2 class="h2"><?php echo esc_html( mtv( 'services_title' ) ); ?></h2>
			<p class="sub"><?php echo esc_html( mtv( 'services_sub' ) ); ?></p>
		</header>
		<div class="grid-3">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
				<a class="card service" href="#s<?php echo (int) $i; ?>">
					<span class="num"><?php echo esc_html( mtv_ar_digits( $i ) ); ?></span>
					<h3><?php echo esc_html( mtv( "service_{$i}_title" ) ); ?></h3>
					<p><?php echo esc_html( mtv( "service_{$i}_short" ) ); ?></p>
				</a>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- SERVICE DETAILS -->
<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
<section class="<?php echo 1 === $i % 2 ? 'tone-cream' : 'tone-paper'; ?> section feature" id="s<?php echo (int) $i; ?>">
	<div class="wrap split">
		<div class="copy">
			<?php masjidtv_pill( 'الخدمة ' . mtv_ar_digits( $i ) . ' من ٦' ); ?>
			<h2 class="h2 big"><?php echo esc_html( mtv( "service_{$i}_title" ) ); ?></h2>
			<p class="lead"><?php echo esc_html( mtv( "service_{$i}_long" ) ); ?></p>
			<?php masjidtv_bullets( "service_{$i}_bullets" ); ?>
		</div>
		<div class="visual">
			<?php get_template_part( 'template-parts/visual/' . $visuals[ $i ][0], null, $visuals[ $i ][1] ); ?>
		</div>
	</div>
</section>
<?php endfor; ?>

<!-- STEPS -->
<section class="tone-cream section" id="steps">
	<div class="wrap">
		<header class="section-head">
			<h2 class="h2"><?php echo esc_html( mtv( 'steps_title' ) ); ?></h2>
			<p class="sub"><?php echo esc_html( mtv( 'steps_sub' ) ); ?></p>
		</header>
		<ol class="steps">
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<li>
					<span class="circle"><?php echo esc_html( mtv_ar_digits( $i ) ); ?></span>
					<h3><?php echo esc_html( mtv( "step_{$i}_title" ) ); ?></h3>
					<p><?php echo esc_html( mtv( "step_{$i}_text" ) ); ?></p>
				</li>
			<?php endfor; ?>
		</ol>
	</div>
</section>

<!-- PRICING -->
<section class="tone-paper section" id="pricing">
	<div class="wrap">
		<header class="section-head">
			<h2 class="h2"><?php echo esc_html( mtv( 'pricing_title' ) ); ?></h2>
		</header>
		<div class="grid-3 pricing">
			<?php
			for ( $i = 1; $i <= 3; $i++ ) :
				$badge    = mtv( "plan_{$i}_badge" );
				$featured = '' !== trim( (string) $badge );
				?>
				<article class="card plan<?php echo $featured ? ' plan-featured' : ''; ?>">
					<?php if ( $featured ) : ?>
						<span class="badge"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( mtv( "plan_{$i}_name" ) ); ?></h3>
					<p class="price">
						<?php echo esc_html( mtv( "plan_{$i}_price" ) ); ?>
						<?php if ( mtv( "plan_{$i}_period" ) ) : ?>
							<small><?php echo esc_html( mtv( "plan_{$i}_period" ) ); ?></small>
						<?php endif; ?>
					</p>
					<ul>
						<?php foreach ( mtv_lines( "plan_{$i}_features" ) as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a href="#contact" class="btn <?php echo $featured ? 'btn-yellow' : 'btn-white'; ?> btn-block"><?php echo esc_html( mtv( "plan_{$i}_button" ) ); ?></a>
				</article>
			<?php endfor; ?>
		</div>
		<?php if ( mtv( 'pricing_note' ) ) : ?>
			<p class="note"><?php echo esc_html( mtv( 'pricing_note' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>

<!-- CTA -->
<section class="tone-paper section" id="contact">
	<div class="wrap">
		<div class="card cta">
			<h2 class="h2 big"><?php echo esc_html( mtv( 'cta_title' ) ); ?></h2>
			<p class="lead"><?php echo esc_html( mtv( 'cta_lead' ) ); ?></p>
			<div class="actions">
				<a class="btn btn-yellow" href="<?php echo esc_url( mtv_whatsapp_url( true ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( mtv( 'hero_btn1' ) ); ?></a>
				<a class="btn btn-white" href="<?php echo esc_url( mtv_whatsapp_url() ); ?>" target="_blank" rel="noopener">واتساب <bdi dir="ltr"><?php echo esc_html( mtv( 'phone' ) ); ?></bdi></a>
			</div>
			<?php if ( trim( (string) mtv( 'contact_form' ) ) ) : ?>
				<div class="cta-form"><?php echo do_shortcode( mtv( 'contact_form' ) ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
// Optional: content of the page set as the static front page, shown below the landing sections.
if ( 'page' === get_option( 'show_on_front' ) ) :
	while ( have_posts() ) :
		the_post();
		if ( trim( get_the_content() ) ) :
			?>
			<section class="tone-paper section entry-section">
				<div class="wrap"><div class="entry-content"><?php the_content(); ?></div></div>
			</section>
			<?php
		endif;
	endwhile;
endif;
?>

</main>
<?php
get_footer();
