<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="hero hero--page hero--full" style="background-image:url('<?php echo af_img( 'hero-bg.jpg' ); ?>')">
	<div class="container">
		<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( af_reading_time() ); ?> min read</span>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?><p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		<div class="btn-row">
			<a class="btn" href="#article">Read the Article</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>">Schedule a Consultation</a>
		</div>
	</div>
</section>
<section class="section" id="article">
	<div class="container">
		<article <?php post_class( 'entry' ); ?>>
			<div class="photo photo--wide" style="margin-bottom:2rem"><?php echo af_post_image( get_the_ID(), 'large' ); ?></div>
			<?php the_content(); ?>
			<p class="disclaimer">This article is general information, not legal advice. Contact us about your specific situation.</p>
		</article>
	</div>
</section>
<?php endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
