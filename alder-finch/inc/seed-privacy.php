<?php
/** Privacy policy text for the demo (fictional firm). Edit af_firm() in inc/firm.php to change the details. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function af_privacy_policy_html() {
	$name  = esc_html( af_firm( 'name' ) );
	$email = esc_html( af_firm( 'email' ) );
	$phone = esc_html( af_firm( 'phone' ) );
	$addr  = esc_html( af_firm( 'street' ) . ', ' . af_firm( 'city' ) );
	$date  = esc_html( wp_date( 'F j, Y' ) );

	return <<<HTML
<p><em>Last updated: {$date}</em></p>

<p>This Privacy Policy explains what information {$name} (&ldquo;we&rdquo;, &ldquo;us&rdquo;) collects through this website, how we use it and the choices you have. We keep it deliberately short because we collect very little.</p>

<h2>Information we collect</h2>
<h3>Information you send us</h3>
<p>When you use the contact form we receive the details you type in: your name, email address, phone number (optional) and the message you write. We use this information only to respond to your request.</p>
<h3>Information collected automatically</h3>
<p>Like most websites, our server may log technical data such as your IP address, browser type and the pages requested. This is used for security and troubleshooting. We do not use advertising or analytics trackers on this site.</p>

<h2>How we use your information</h2>
<ul>
<li>To reply to your consultation request and follow up with you.</li>
<li>To keep a record of enquiries so that nothing is lost.</li>
<li>To protect the website from spam and abuse.</li>
</ul>
<p>We do not sell your information and we do not use it for marketing unless you ask us to.</p>

<h2>Cookies and third-party services</h2>
<p>This website does not use advertising or tracking cookies. WordPress may set a technical cookie when an administrator signs in; visitors do not receive such cookies. Fonts are hosted on this website, so your browser does not contact third-party font providers. We do not embed social media widgets.</p>

<h2>How long we keep information</h2>
<p>Enquiries are kept only as long as needed to respond and for a reasonable period afterwards. You can ask us to delete your enquiry at any time.</p>

<h2>Who can see your information</h2>
<p>Enquiries are stored in the website administration area and sent to our office by email. They are accessible only to authorized members of our team and to the hosting and email providers that run these systems on our behalf.</p>

<h2>Important: no attorney-client relationship</h2>
<p>Sending a message through this website does not create an attorney-client relationship. Please do not send confidential or time-sensitive information until we have confirmed that we represent you. Nothing on this website is legal advice.</p>

<h2>Your choices</h2>
<p>You may ask us to access, correct or delete the personal information we hold about you. Send your request to <a href="mailto:{$email}">{$email}</a> and we will respond within a reasonable time.</p>

<h2>Security</h2>
<p>We use reasonable technical and organizational measures to protect information, including secure forms with spam protection and restricted access to enquiries. No method of transmission over the internet is completely secure, so we cannot guarantee absolute security.</p>

<h2>Changes to this policy</h2>
<p>We may update this policy from time to time. The date at the top shows when it was last revised.</p>

<h2>Contact us</h2>
<p>{$name}<br>{$addr}<br>Phone: {$phone}<br>Email: <a href="mailto:{$email}">{$email}</a></p>

<p class="disclaimer">This website represents a fictional law firm. The policy above is a sample and is not a substitute for advice from a qualified attorney.</p>
HTML;
}
