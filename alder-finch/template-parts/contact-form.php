<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
?>
<div class="contact-grid" id="contact">
	<div>
		<?php if ( 'sent' === $status ) : ?>
			<div class="thanks" role="status" aria-live="polite">
				<span class="thanks__icon" aria-hidden="true"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
				<h3><?php esc_html_e( 'Thank you! We have received your request.', 'alder-finch' ); ?></h3>
				<p><?php esc_html_e( 'Our team will review your message and contact you within one business day. If your matter is urgent, please call us.', 'alder-finch' ); ?></p>
				<div class="btn-row" style="justify-content:center">
					<a class="btn btn--dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'alder-finch' ); ?></a>
					<a class="btn" href="tel:<?php echo esc_attr( af_firm( 'phone_href' ) ); ?>"><?php echo esc_html( af_firm( 'phone' ) ); ?></a>
				</div>
			</div>
		<?php endif; ?>
		<?php if ( 'sent' !== $status ) : ?>
		<?php if ( 'invalid' === $status ) : ?>
			<div class="alert alert--err" role="alert"><?php esc_html_e( 'Please fill in your name, a valid email and a short message.', 'alder-finch' ); ?></div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="alert alert--err" role="alert"><?php esc_html_e( 'Something went wrong. Please try again or call us.', 'alder-finch' ); ?></div>
		<?php endif; ?>
		<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="af_contact">
			<?php wp_nonce_field( 'af_contact', 'af_nonce' ); ?>
			<div class="hp" aria-hidden="true"><label>Website <input type="text" name="af_website" tabindex="-1" autocomplete="off"></label></div>
			<div class="field"><label for="af_name"><?php esc_html_e( 'Your name', 'alder-finch' ); ?></label><input type="text" id="af_name" name="af_name" required autocomplete="name"></div>
			<div class="field"><label for="af_email"><?php esc_html_e( 'Email address', 'alder-finch' ); ?></label><input type="email" id="af_email" name="af_email" required autocomplete="email"></div>
			<div class="field"><label for="af_phone"><?php esc_html_e( 'Phone number', 'alder-finch' ); ?></label><input type="tel" id="af_phone" name="af_phone" autocomplete="tel"></div>
			<div class="field"><label for="af_message"><?php esc_html_e( 'How can we help?', 'alder-finch' ); ?></label><textarea id="af_message" name="af_message" required></textarea></div>
			<button class="btn" type="submit"><?php esc_html_e( 'Schedule Free Consultation', 'alder-finch' ); ?></button>
			<p class="disclaimer"><?php
				/* translators: %s: firm name */
				printf( esc_html__( 'Contacting %s through this website does not create an attorney-client relationship. Please do not send confidential information until representation is confirmed.', 'alder-finch' ), esc_html( af_firm( 'name' ) ) );
				echo ' <a href="' . esc_url( af_page_url( 'privacy-policy' ) ) . '">' . esc_html__( 'Privacy Policy', 'alder-finch' ) . '</a>.';
			?></p>
		</form>
		<?php endif; ?>
	</div>
	<aside class="office">
		<h3><?php esc_html_e( 'Office details', 'alder-finch' ); ?></h3>
		<dl>
			<dt><?php echo esc_html( af_firm( 'name' ) ); ?></dt>
			<dd><?php echo esc_html( af_firm( 'street' ) ); ?><br><?php echo esc_html( af_firm( 'city' ) ); ?></dd>
			<dt><?php esc_html_e( 'Phone', 'alder-finch' ); ?></dt>
			<dd><a href="tel:<?php echo esc_attr( af_firm( 'phone_href' ) ); ?>"><?php echo esc_html( af_firm( 'phone' ) ); ?></a></dd>
			<dt><?php esc_html_e( 'Email', 'alder-finch' ); ?></dt>
			<dd><a href="mailto:<?php echo esc_attr( af_firm( 'email' ) ); ?>"><?php echo esc_html( af_firm( 'email' ) ); ?></a></dd>
			<dt><?php esc_html_e( 'Office hours', 'alder-finch' ); ?></dt>
			<dd><?php echo esc_html( af_firm( 'hours' ) ); ?></dd>
		</dl>
	</aside>
</div>
