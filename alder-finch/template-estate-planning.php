<?php
/**
 * Template Name: Estate Planning
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$services = array(
	array( 'Wills & Trusts', 'A will is the foundation of any plan, but it is not always enough on its own. We draft wills, revocable living trusts and irrevocable trusts sized to the complexity of your estate, helping many Iowa families avoid probate and pass assets on smoothly.', array( 'Last will & testament drafting', 'Revocable living trusts', 'Irrevocable trusts for asset protection', 'Pour-over wills', 'Trust amendments and restatements' ) ),
	array( 'Powers of Attorney', 'An unexpected illness or injury can leave finances and medical care in limbo. Iowa requires specific formalities for a valid power of attorney; we prepare financial and healthcare documents so someone you trust can act for you.', array( 'Durable financial power of attorney', 'Healthcare power of attorney', 'HIPAA authorization forms', 'Living wills and advance directives', 'Springing powers of attorney' ) ),
	array( 'Probate Administration', 'Losing a loved one is hard enough without navigating probate alone. We represent executors, administrators and beneficiaries from opening the estate to the final distribution.', array( 'Filing petitions and court appearances', 'Creditor notification and claims', 'Estate inventory and asset valuation', 'Final accounting and distribution', 'Small estate affidavits when applicable' ) ),
	array( 'Guardianships & Conservatorships', 'When a minor or an incapacitated adult needs someone to make decisions for them, Iowa courts can appoint a guardian or conservator. We help families petition the court and meet ongoing reporting duties.', array( 'Guardianship petitions for minors', 'Adult guardianship and conservatorship', 'Annual reporting and compliance', 'Modifications and terminations', 'Emergency temporary guardianships' ) ),
);
?>
<section class="hero hero--page hero--full" style="background-image:url('<?php echo af_img( 'estate-documents.jpg' ); ?>')">
	<div class="container">
		<span class="eyebrow">Estate Planning &amp; Probate</span>
		<h1>Secure Your Family&rsquo;s Future</h1>
		<p class="lead">Every Iowa family deserves a thoughtful estate plan. We help you protect your assets, provide for loved ones and navigate probate with confidence, all from our Des Moines office.</p>
		<div class="btn-row"><a class="btn" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>">Schedule a Consultation</a><a class="btn btn--ghost" href="#services">Explore Our Services</a></div>
	</div>
</section>

<section class="section">
	<div class="container split">
		<div>
			<h2>Why Estate Planning Matters for Iowa Families</h2>
			<p>Without a plan, Iowa&rsquo;s intestacy laws decide who inherits your property, who raises your children and who manages your finances if you are incapacitated. A judge, not you, makes those decisions.</p>
			<p>A well-crafted plan puts you in control. It sends assets where you intend, limits cost and delay for your family and leaves clear instructions for healthcare decisions.</p>
			<p>We take the time to understand your family, your goals and Iowa&rsquo;s requirements, then build a plan that works, not a generic template from the internet.</p>
		</div>
		<div class="photo photo--wide"><img src="<?php echo af_img( 'estate-family.jpg' ); ?>" alt="Family reviewing estate planning documents with an attorney" loading="lazy" width="1200" height="675"></div>
	</div>
</section>

<section class="section section--cream" id="services">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow">Our services</span>
			<h2>Comprehensive Estate Planning &amp; Probate Services</h2>
			<p>From your first will to guiding your family through probate, we handle every aspect of estate law for Iowa residents.</p>
		</div>
		<div class="grid grid--2">
			<?php foreach ( $services as $s ) : ?>
				<article class="service">
					<h3><?php echo esc_html( $s[0] ); ?></h3>
					<p><?php echo esc_html( $s[1] ); ?></p>
					<ul><?php foreach ( $s[2] as $li ) { echo '<li>' . esc_html( $li ) . '</li>'; } ?></ul>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container split split--rev">
		<div>
			<h2>Why Iowa Families Choose <?php echo esc_html( af_firm( 'short' ) ); ?></h2>
			<ul class="checklist">
				<li>Personalized plans, not cookie-cutter templates</li>
				<li>Clear, fixed-fee pricing so you know the cost before we begin</li>
				<li>Regular plan reviews as your life, family or finances change</li>
				<li>Step-by-step guidance through Iowa&rsquo;s probate process</li>
				<li>Experienced counsel for simple wills and complex trusts alike</li>
				<li>Virtual consultations for clients across Iowa</li>
			</ul>
		</div>
		<div class="photo photo--wide"><img src="<?php echo af_img( 'probate-signing.jpg' ); ?>" alt="Clients signing documents in an attorney&rsquo;s office" loading="lazy" width="1200" height="675"></div>
	</div>
</section>

<section class="section section--cream">
	<div class="container">
		<div class="section-head"><span class="eyebrow">F.A.Q.</span><h2>Estate Planning Questions</h2><p>Answers to what people ask us most about wills, trusts and probate.</p></div>
		<?php get_template_part( 'template-parts/faq', null, array( 'items' => af_faqs_estate() ) ); ?>
	</div>
</section>
<?php get_template_part( 'template-parts/cta' ); ?>
<?php get_footer(); ?>
