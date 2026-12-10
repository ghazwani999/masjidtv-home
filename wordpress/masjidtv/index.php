<?php
/**
 * Fallback template: blog index, archives, single posts and pages.
 *
 * @package MasjidTV
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="tone-paper section page-main">
	<div class="wrap narrow">
		<?php if ( is_home() || is_archive() || is_search() ) : ?>
			<header class="section-head">
				<h1 class="h2">
					<?php
					if ( is_search() ) {
						/* translators: %s: search query. */
						printf( 'نتائج البحث عن: %s', esc_html( get_search_query() ) );
					} elseif ( is_archive() ) {
						echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
					} else {
						echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ?: 'المدونة' );
					}
					?>
				</h1>
			</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php if ( is_singular() ) : ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'card entry' ); ?>>
						<h1 class="h2 big"><?php the_title(); ?></h1>
						<?php if ( is_single() ) : ?>
							<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
						<?php endif; ?>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
						<?php endif; ?>
						<div class="entry-content"><?php the_content(); ?></div>
						<?php wp_link_pages(); ?>
					</article>
					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				<?php else : ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'card entry entry-summary' ); ?>>
						<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
						<div class="entry-content"><?php the_excerpt(); ?></div>
						<a class="btn btn-white btn-sm" href="<?php the_permalink(); ?>">اقرأ المزيد</a>
					</article>
				<?php endif; ?>
			<?php endwhile; ?>

			<div class="pagination"><?php the_posts_pagination( array( 'prev_text' => 'السابق', 'next_text' => 'التالي' ) ); ?></div>
		<?php else : ?>
			<div class="card entry">
				<h1 class="h2">لا يوجد محتوى</h1>
				<p class="lead">لم نجد ما تبحث عنه.</p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
