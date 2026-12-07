<?php
/** Args: items (array of [question, answer]). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$items = isset( $args['items'] ) ? $args['items'] : array();
static $af_faq_n = 0;
?>
<div class="faq">
	<?php foreach ( $items as $i => $qa ) : $af_faq_n++; $open = ( 0 === $i ); ?>
		<div class="faq__item<?php echo $open ? ' is-open' : ''; ?>">
			<h3 class="faq__h">
				<button type="button" class="faq__q" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="faq-a-<?php echo (int) $af_faq_n; ?>" id="faq-q-<?php echo (int) $af_faq_n; ?>"><?php echo esc_html( $qa[0] ); ?></button>
			</h3>
			<div class="faq__panel" id="faq-a-<?php echo (int) $af_faq_n; ?>" role="region" aria-labelledby="faq-q-<?php echo (int) $af_faq_n; ?>">
				<div class="faq__a"><?php echo esc_html( $qa[1] ); ?></div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
