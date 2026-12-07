<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="section" style="text-align:center">
	<div class="container">
		<span class="eyebrow">Error 404</span>
		<h1>Page not found</h1>
		<p>The page you are looking for does not exist or has moved.</p>
		<div class="btn-row" style="justify-content:center"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to home</a></div>
	</div>
</section>
<?php get_footer(); ?>
