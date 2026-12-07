<?php
/** Blog index (posts page). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="hero hero--page hero--full" style="background-image:url('<?php echo af_img( 'hero-bg.jpg' ); ?>')">
	<div class="container">
		<span class="eyebrow">Blog &amp; Resources</span>
		<h1>Legal Insights for Iowa Families</h1>
		<p class="lead">Practical articles and guides on estate planning, probate and general legal topics, written for the people of Iowa.</p>
		<div class="btn-row">
			<a class="btn" href="#articles">Read the Articles</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>">Schedule a Consultation</a>
		</div>
	</div>
</section>
<section class="section" id="articles">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'card post-card' ); ?>>
						<a class="card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php echo af_post_image(); ?></a>
						<div class="card__body">
							<div class="post-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( af_reading_time() ); ?> min read</div>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="btn btn--dark" href="<?php the_permalink(); ?>">Read article</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<nav class="pagination"><?php echo wp_kses_post( paginate_links( array( 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ) ); ?></nav>
		<?php else : ?>
			<p style="text-align:center">No articles yet. Please check back soon.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_template_part( 'template-parts/cta' ); ?>
<?php get_footer(); ?>
