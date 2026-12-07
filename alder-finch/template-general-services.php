<?php
/**
 * Template Name: General Legal Services
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$services = array(
	array( 'Name Changes', 'Iowa requires a court petition, a background check and newspaper publication. We manage the whole process: drafting the petition, coordinating publication and representing you at the hearing.', array( 'Adult name change petitions', 'Minor name change filings', 'Court hearing representation', 'Newspaper publication coordination', 'Updated legal document guidance' ) ),
	array( 'Contract Review & Drafting', 'A poorly written contract can cost far more than an attorney&rsquo;s fee. We draft, review and negotiate agreements for individuals and small businesses so you understand every clause.', array( 'Service and vendor agreements', 'Independent contractor contracts', 'Lease and rental agreements', 'Non-disclosure and non-compete review', 'Contract dispute guidance' ) ),
	array( 'Small Business Formation', 'Starting a business means choosing the right structure, filing with the Iowa Secretary of State, drafting an operating agreement and obtaining an EIN. We guide you through each step.', array( 'LLC formation and operating agreements', 'Corporation setup and bylaws', 'Partnership agreements', 'EIN registration assistance', 'Registered agent services' ) ),
	array( 'General Civil Matters', 'Not every issue fits one category. We handle select civil matters and, when something falls outside our scope, refer you to a trusted colleague.', array( 'Demand letters and dispute resolution', 'Property and boundary disputes', 'Landlord-tenant issues', 'Small claims guidance', 'Legal consultations and second opinions' ) ),
);
$process = array(
	array( 'Free Consultation', 'A phone, video or in-person meeting to understand your situation and answer your questions.' ),
	array( 'Strategy & Quote', 'A clear strategy and a transparent fixed-fee quote, with no hidden charges or hourly surprises.' ),
	array( 'We Handle the Details', 'Drafting, filing, negotiating and representing you at hearings, so you can focus on what matters.' ),
	array( 'Resolution & Follow-Up', 'You receive all final documents and next steps, and we remain available if you need us again.' ),
);
?>
<section class="hero hero--page hero--full" style="background-image:url('<?php echo af_img( 'contract-desk.jpg' ); ?>')">
	<div class="container">
		<span class="eyebrow">General Legal Services</span>
		<h1>Practical Legal Solutions for Iowa Residents &amp; Businesses</h1>
		<p class="lead">Beyond estate planning, we provide straightforward guidance on name changes, contracts, small business formation and select civil matters across Iowa.</p>
		<div class="btn-row"><a class="btn" href="<?php echo esc_url( af_page_url( 'contact' ) ); ?>">Schedule a Consultation</a><a class="btn btn--ghost" href="#services">Explore Our Services</a></div>
	</div>
</section>

<section class="section">
	<div class="container split">
		<div>
			<h2>Legal Help That Fits Your Life</h2>
			<p>Not every legal need involves estate planning. Iowans regularly need an attorney to change a name after a life event, review a contract before signing, start a business or resolve a dispute with a neighbor.</p>
			<p>We explain your rights under Iowa law, handle the paperwork and court filings and keep you informed at every step. We also offer virtual consultations for clients who cannot visit in person.</p>
			<p>If your situation falls outside our practice areas, we will connect you with a trusted attorney in the Iowa legal community.</p>
		</div>
		<div class="photo photo--wide"><img src="<?php echo af_img( 'services-handshake.jpg' ); ?>" alt="Attorney shaking hands with a client" loading="lazy" width="1200" height="800"></div>
	</div>
</section>

<section class="section section--cream" id="services">
	<div class="container">
		<div class="section-head"><span class="eyebrow">Our services</span><h2>How We Can Help</h2><p>Experienced Iowa counsel for name changes, contracts, business formation and select civil matters.</p></div>
		<div class="grid grid--2">
			<?php foreach ( $services as $s ) : ?>
				<article class="service">
					<h3><?php echo esc_html( $s[0] ); ?></h3>
					<p><?php echo wp_kses_post( $s[1] ); ?></p>
					<ul><?php foreach ( $s[2] as $li ) { echo '<li>' . esc_html( $li ) . '</li>'; } ?></ul>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--navy">
	<div class="container">
		<div class="section-head"><span class="eyebrow">Our process</span><h2>How We Work With You</h2></div>
		<div class="grid grid--4 steps">
			<?php foreach ( $process as $i => $p ) : ?>
				<div class="step"><div class="step__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div><h3><?php echo esc_html( $p[0] ); ?></h3><p><?php echo esc_html( $p[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head"><span class="eyebrow">F.A.Q.</span><h2>Common Questions</h2><p>Answers to questions Iowa residents frequently ask about our general legal services.</p></div>
		<?php get_template_part( 'template-parts/faq', null, array( 'items' => af_faqs_general() ) ); ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta', null, array(
	'title' => 'Have a Legal Question? Let\'s Talk.',
	'text'  => 'Reach out to our Des Moines office for a free initial consultation. We will listen, explain your options under Iowa law and tell you how we can help.',
) );
get_footer();
