<?php
/** Args: title, text, button. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$title  = isset( $args['title'] ) ? $args['title'] : __( 'Ready to Protect What Matters Most?', 'alder-finch' );
$text   = isset( $args['text'] ) ? $args['text'] : __( 'Schedule a free consultation with our Des Moines office. We will review your situation, explain your options under Iowa law and outline a clear path forward.', 'alder-finch' );
$button = isset( $args['button'] ) ? $args['button'] : __( 'Book Your Free Consultation', 'alder-finch' );
?>
<section class="cta-band">
	<div class="container">
		<h2><?php echo esc_html( $title ); ?></h2>
		<p><?php echo esc_html( $text ); ?></p>
		<div class="btn-row" style="justify-content:center">
			<a class="btn" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>"><?php echo esc_html( $button ); ?></a>
			<a class="btn btn--ghost" href="tel:<?php echo esc_attr( af_firm( 'phone_href' ) ); ?>"><?php echo esc_html( af_firm( 'phone' ) ); ?></a>
		</div>
	</div>
</section>
