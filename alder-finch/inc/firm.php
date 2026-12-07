<?php
/**
 * Firm details in one place. Edit here to rebrand the whole site.
 * NOTE: everything below is fictional. 555-01xx numbers and .example domains are reserved for fiction.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function af_firm( $key = null ) {
	$firm = apply_filters( 'af_firm', array(
		'name'       => 'Alder & Finch Law, PLLC',
		'short'      => 'Alder & Finch Law',
		'attorney'   => 'Marcus J. Alder',
		'phone'      => '(515) 555-0142',
		'phone_href' => '+15155550142',
		'email'      => 'hello@alderfinchlaw.example',
		'street'     => '400 Meridian Street, Suite 210',
		'city'       => 'Des Moines, IA 50309',
		'hours'      => 'Monday – Friday, 8:00 AM – 6:00 PM',
	) );
	return null === $key ? $firm : ( isset( $firm[ $key ] ) ? $firm[ $key ] : '' );
}

function af_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

function af_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : home_url( '/' . $slug . '/' );
}

/** Seed content shared by templates. */
function af_faqs_home() {
	return array(
		array( 'What areas of law does ' . af_firm( 'short' ) . ' practice?', 'We focus on estate planning, probate administration, guardianships and conservatorships, and select general legal services such as name changes, contracts and small business formation for individuals and families throughout Iowa.' ),
		array( 'Do I really need an estate plan?', 'Yes. Without one, Iowa law decides how your assets are divided and who makes decisions on your behalf. A clear plan keeps those choices in your hands and spares your family time, cost and uncertainty.' ),
		array( 'How long does probate take in Iowa?', 'Most Iowa probate cases take six months to a year, depending on the size and complexity of the estate. We keep the process moving and keep you informed at every stage.' ),
		array( 'What should I bring to my first consultation?', 'Bring any existing wills, trusts or deeds, a list of your assets and debts, and your questions. We will walk through everything together and outline your options.' ),
		array( 'Do you offer virtual consultations?', 'Yes. Our office is in Des Moines, but we regularly meet by phone or video with clients across Iowa who cannot visit in person.' ),
	);
}

function af_faqs_estate() {
	return array(
		array( 'What is the difference between a will and a trust in Iowa?', 'A will takes effect after you pass away and generally goes through probate. A trust can take effect right away and often lets assets pass to beneficiaries without probate, saving time and court costs. Many families benefit from having both.' ),
		array( 'How much does estate planning cost?', 'It depends on the complexity of your situation. A basic will package costs far less than a comprehensive trust-based plan. We provide a clear, fixed-fee quote after your initial consultation so there are no surprises.' ),
		array( 'How long does Iowa probate typically take?', 'Most cases take between six months and one year. Simple estates without disputes can finish sooner, while contested or complex estates take longer.' ),
		array( 'Should I update my plan after major life events?', 'Yes. Marriage, divorce, a new child, a significant change in assets or a move are all good reasons to review your plan. We recommend a review every three to five years.' ),
		array( 'Can I avoid probate in Iowa?', 'In many cases, yes. Revocable living trusts, beneficiary designations, joint ownership and transfer-on-death deeds can all move assets outside probate. We will recommend the right approach for your situation.' ),
	);
}

function af_faqs_general() {
	return array(
		array( 'How do I legally change my name in Iowa?', 'You file a petition in Iowa district court, complete a background check, publish notice in a local newspaper and attend a short hearing. The process typically takes four to six weeks, and we handle the paperwork and court appearances.' ),
		array( 'How much does it cost to form an LLC in Iowa?', 'The state filing fee is paid to the Secretary of State; our fee for the operating agreement and formation work varies with complexity. We quote a fixed fee before any work begins.' ),
		array( 'Do I really need an attorney to review a contract?', 'It is not required, but it is strongly recommended. Ambiguous wording, missing clauses or one-sided terms can lead to expensive disputes; a review is a small investment against that risk.' ),
		array( 'What types of civil matters do you handle?', 'Property disputes, demand letters, landlord-tenant issues and small claims guidance. For matters outside our scope, such as personal injury or criminal defense, we will refer you to a trusted Iowa attorney.' ),
		array( 'Can you help with business matters outside Des Moines?', 'Yes. We serve clients throughout Iowa and handle most formation and contract matters remotely.' ),
	);
}

function af_reviews() {
	return array(
		array( 'Jordan P.', 'Clear, responsive and patient. Marcus explained every option in plain language and had our documents ready ahead of schedule.', 'Estate planning', 'avatar-1.jpg' ),
		array( 'Elena R.', 'We came in during a hard time and left with a plan and a lot less stress. Every question was answered the same day.', 'Probate', 'avatar-2.jpg' ),
		array( 'Thomas K.', 'Fixed fee, no surprises, and a genuinely helpful process from the first call to the final signature.', 'Business formation', 'avatar-3.jpg' ),
	);
}
