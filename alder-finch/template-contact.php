<?php
/**
 * Template Name: Contact
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="hero hero--page hero--full" style="background-image:url('<?php echo af_img( 'hero-bg.jpg' ); ?>')">
	<div class="container">
		<span class="eyebrow">Contact us</span>
		<h1>Let&rsquo;s Talk About Your Needs</h1>
		<p class="lead">Whether it is estate planning, probate or a family matter, we are here to listen and help.</p>
		<div class="btn-row">
			<a class="btn" href="#contact">Send a Message</a>
			<a class="btn btn--ghost" href="tel:<?php echo esc_attr( af_firm( 'phone_href' ) ); ?>">Call <?php echo esc_html( af_firm( 'phone' ) ); ?></a>
		</div>
	</div>
</section>
<section class="section section--cream">
	<div class="container">
		<div class="section-head"><h2>Request Your Free Consultation</h2></div>
		<?php get_template_part( 'template-parts/contact-form' ); ?>
	</div>
</section>
<?php get_footer(); ?>
