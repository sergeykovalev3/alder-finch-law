<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<footer class="site-footer">
	<div class="container footer-grid">
		<div>
			<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo af_img( 'logo-light.svg' ); ?>" alt="<?php echo esc_attr( af_firm( 'name' ) ); ?>" width="220" height="44"></a>
			<p><?php esc_html_e( 'Trusted estate planning and probate legal services for individuals and families throughout Iowa.', 'alder-finch' ); ?></p>
		</div>
		<div>
			<h4><?php esc_html_e( 'Quick links', 'alder-finch' ); ?></h4>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'af_fallback_menu',
			) );
			?>
		</div>
		<div>
			<h4><?php esc_html_e( 'Office', 'alder-finch' ); ?></h4>
			<ul>
				<li><?php echo esc_html( af_firm( 'street' ) ); ?><br><?php echo esc_html( af_firm( 'city' ) ); ?></li>
				<li><a href="tel:<?php echo esc_attr( af_firm( 'phone_href' ) ); ?>"><?php echo esc_html( af_firm( 'phone' ) ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( af_firm( 'email' ) ); ?>"><?php echo esc_html( af_firm( 'email' ) ); ?></a></li>
			</ul>
		</div>
	</div>
	<div class="container footer-bottom">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( af_firm( 'name' ) ); ?> <?php esc_html_e( 'All rights reserved.', 'alder-finch' ); ?></span>
		<span><a href="<?php echo esc_url( af_page_url( 'privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'alder-finch' ); ?></a> &nbsp;&middot;&nbsp; <?php esc_html_e( 'Fictional law firm, not legal advice.', 'alder-finch' ); ?></span>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
