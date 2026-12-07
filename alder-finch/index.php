<?php
/** Generic fallback (pages, archives, search). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="hero hero--page" style="background-image:url('<?php echo af_img( 'hero-bg.jpg' ); ?>')">
	<div class="container"><h1><?php echo is_singular() ? esc_html( get_the_title() ) : esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	</div>
</section>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'entry' ); ?>>
				<?php if ( ! is_singular() ) : ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php endif; ?>
				<?php is_singular() ? the_content() : the_excerpt(); ?>
			</article>
		<?php endwhile; the_posts_pagination(); else : ?>
			<p class="entry">Nothing found.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
