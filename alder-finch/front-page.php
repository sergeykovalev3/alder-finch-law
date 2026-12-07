<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$firm = af_firm( 'short' );
?>
<section class="hero hero--full" style="background-image:url('<?php echo af_img( 'hero-bg.jpg' ); ?>')">
	<div class="container">
		<span class="eyebrow"><?php echo esc_html( 'Welcome to ' . af_firm( 'name' ) ); ?></span>
		<h1>Iowa Estate Planning &amp; Probate Attorney You Can Trust</h1>
		<p class="lead">We provide experienced estate planning and probate services in Des Moines and throughout Iowa. Whether you need a will, a trust, a guardianship or help navigating probate, you get clear legal guidance shaped around your family&rsquo;s future.</p>
		<div class="btn-row">
			<a class="btn" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>">Schedule Your Free Consultation</a>
			<a class="btn btn--ghost" href="#services">Explore Our Legal Services</a>
		</div>
		<div class="hero-badges"><span>No-obligation consultation</span><span>Clear, upfront fixed fees</span><span>Virtual meetings available</span></div>
	</div>
</section>

<section class="section">
	<div class="container split">
		<div>
			<span class="eyebrow">Your family, protected</span>
			<h2>Your family deserves a plan, not a pile of paperwork.</h2>
			<p>Estate planning is not just about documents. It is about protecting the people you love and making sure your wishes are honored when it matters most. For Iowa families, the right legal plan means clarity, stability and lasting peace of mind.</p>
			<p><?php echo esc_html( af_firm( 'attorney' ) ); ?> works directly with every client to design practical plans that reflect real-life needs, not generic templates. Each plan is built around your goals and Iowa&rsquo;s legal requirements.</p>
			<ul class="checklist">
				<li>Straightforward advice without legal jargon</li>
				<li>A direct line to your attorney, not a call center</li>
				<li>Protections in place after just a few focused conversations</li>
			</ul>
		</div>
		<div class="photo photo--wide"><img src="<?php echo af_img( 'estate-family.jpg' ); ?>" alt="Attorney meeting with a family to review estate planning documents" width="1200" height="800"></div>
	</div>
</section>

<section class="section section--cream" id="services">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow">Practice areas</span>
			<h2>Our Legal Services for Iowa Families</h2>
			<p>Focused legal counsel for the moments that matter most, serving individuals and families across the state.</p>
		</div>
		<div class="grid grid--2">
			<article class="card">
				<div class="card__img"><img src="<?php echo af_img( 'estate-documents.jpg' ); ?>" alt="Last will and testament with a fountain pen" loading="lazy" width="1200" height="800"></div>
				<div class="card__body">
					<h3>Estate Planning &amp; Probate</h3>
					<p>From wills and trusts to probate administration and trust management, we help Iowa families protect their assets and provide clarity for the future. Every plan is designed around your goals, your family and Iowa law.</p>
					<a class="btn" href="<?php echo esc_url( af_page_url( 'estate-planning' ) ); ?>">Start Planning</a>
				</div>
			</article>
			<article class="card">
				<div class="card__img"><img src="<?php echo af_img( 'services-handshake.jpg' ); ?>" alt="Attorney and client shaking hands across a desk" loading="lazy" width="1200" height="800"></div>
				<div class="card__body">
					<h3>General Legal Services</h3>
					<p>Beyond estate planning, we assist with name changes, contracts, small business formation and select civil matters. Whatever the transition, you get practical guidance and straightforward solutions.</p>
					<a class="btn" href="<?php echo esc_url( af_page_url( 'other-legal-matters' ) ); ?>">Explore More</a>
				</div>
			</article>
		</div>
	</div>
</section>

<section class="section">
	<div class="container split split--rev">
		<div>
			<span class="eyebrow">About the attorney</span>
			<h2><?php echo esc_html( af_firm( 'attorney' ) ); ?></h2>
			<p><?php echo esc_html( af_firm( 'attorney' ) ); ?> founded <strong><?php echo esc_html( af_firm( 'name' ) ); ?></strong> to give Iowa families thoughtful, high-quality representation without the distance and formality of a large firm. Every client has direct access to their attorney, careful attention to detail and advice grounded in real-world practicality.</p>
			<p>With a focused practice in estate planning, probate, guardianships and select general legal matters, Marcus works closely with each client to understand their goals and build a strategy for their life, their family and Iowa law.</p>
			<p>Based in Des Moines and serving clients throughout Iowa, the firm is built on honest counsel, clear communication and long-term relationships.</p>
			<a class="btn btn--dark" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>">Meet With Marcus</a>
		</div>
		<div class="photo photo--portrait"><img src="<?php echo af_img( 'attorney.jpg' ); ?>" alt="Portrait of attorney <?php echo esc_attr( af_firm( 'attorney' ) ); ?>" loading="lazy" width="1000" height="1250"></div>
	</div>
</section>

<section class="section section--cream">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow">Client experiences</span>
			<h2>Trusted by Iowa Families</h2>
			<p>What clients say about working with <?php echo esc_html( $firm ); ?>.</p>
		</div>
		<div class="grid grid--3">
			<?php foreach ( af_reviews() as $r ) : ?>
				<figure class="review" style="margin:0">
					<div class="stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
					<blockquote><?php echo esc_html( $r[1] ); ?></blockquote>
					<footer><img class="avatar" src="<?php echo af_img( $r[3] ); ?>" alt="<?php echo esc_attr( $r[0] ); ?>" width="48" height="48" loading="lazy"><span><strong><?php echo esc_html( $r[0] ); ?></strong><small><?php echo esc_html( $r[2] ); ?></small></span></footer>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow">Our commitments</span>
			<h2>What Sets Us Apart</h2>
			<p>Here is what you can count on when you work with <?php echo esc_html( $firm ); ?>.</p>
		</div>
		<div class="grid grid--4">
			<div class="feature"><span class="feature__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg></span><h3>Your Interests Come First</h3><p>Every decision is driven by what is best for you and your family, not by billable hours.</p></div>
			<div class="feature"><span class="feature__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5z"/><path d="M14 3v5h5"/><path d="M9 14l2 2 4-4"/></svg></span><h3>No Surprises, Ever</h3><p>From fees to timelines, you have complete clarity at every stage of the process.</p></div>
			<div class="feature"><span class="feature__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><h3>Respectful of Your Time</h3><p>Prompt communication and steady progress so you can focus on your life.</p></div>
			<div class="feature"><span class="feature__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/><path d="M17.5 3.5l1 1 2-2"/></svg></span><h3>Tailored to You</h3><p>No two families are alike, so every plan is built around yours.</p></div>
		</div>
	</div>
</section>

<section class="section section--navy">
	<div class="container">
		<div class="section-head section-head--wide">
			<span class="eyebrow">How it works</span>
			<h2>A Simple, Straightforward Legal Process</h2>
			<p>Planning your estate or navigating probate does not have to feel overwhelming. We guide you through each step.</p>
		</div>
		<div class="grid grid--3 steps">
			<div class="step"><div class="step__num">01</div><h3>Schedule Your Free Consultation</h3><p>Share your goals, concerns and questions in a no-obligation conversation. We explain your options in plain terms.</p></div>
			<div class="step"><div class="step__num">02</div><h3>Create a Plan Tailored to You</h3><p>We design a personalized plan based on your needs, your family and Iowa law. No templates.</p></div>
			<div class="step"><div class="step__num">03</div><h3>Gain Clarity and Peace of Mind</h3><p>Once documents are finalized and protections are in place, you can move forward with confidence.</p></div>
		</div>
		<div class="btn-row" style="justify-content:center"><a class="btn" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>">Schedule Your Free Consultation</a></div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow">Common questions</span>
			<h2>Frequently Asked Questions</h2>
			<p>Answers to some of the questions we hear most from Iowa families.</p>
		</div>
		<?php get_template_part( 'template-parts/faq', null, array( 'items' => af_faqs_home() ) ); ?>
	</div>
</section>

<section class="section section--cream">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow">Contact us</span>
			<h2>Let&rsquo;s Talk About Your Needs</h2>
			<p>Whether it is estate planning, probate or a family matter, we are here to listen and help.</p>
		</div>
		<?php get_template_part( 'template-parts/contact-form' ); ?>
	</div>
</section>
<?php get_footer(); ?>
