<?php
/**
 * Demo blog posts (fictional firm). Dates are relative to the install date so the blog always looks recent.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function af_seed_post_data() {
	$will_vs_trust = <<<'HTML'
<p>Ask ten people whether they need a will or a trust and you will probably get ten different answers. Both documents let you decide who receives your property, who looks after your children and who steps in when you cannot act for yourself, but they work in very different ways. Understanding those differences is the first step toward a plan that actually fits your family.</p>

<h2>What a will does</h2>
<p>A last will and testament is a written set of instructions that takes effect only after you pass away. In it you name an executor (the person who carries out your wishes), decide who inherits your assets and, if you have minor children, nominate a guardian to raise them.</p>
<p>A will is simple, inexpensive and familiar. Its main limitation is that it generally has to go through probate, the court-supervised process of proving the will, paying debts and distributing what is left. In Iowa that process commonly takes six months to a year, and the filings become part of the public record.</p>
<ul>
<li><strong>Best for:</strong> younger families, modest estates, and anyone who mainly needs to name a guardian and an executor.</li>
<li><strong>Keep in mind:</strong> assets that pass by beneficiary designation (retirement accounts, life insurance) or joint ownership are not controlled by your will.</li>
</ul>

<h2>What a revocable living trust does</h2>
<p>A revocable living trust is created while you are alive. You transfer ownership of selected assets into the trust, usually serve as your own trustee and keep full control. You can change or cancel the trust at any time. When you pass away, a successor trustee you chose distributes the assets according to your instructions, typically without court involvement.</p>
<p>Because the trust owns the assets, they do not need to go through probate. A trust also works while you are alive: if you become incapacitated, your successor trustee can manage the trust property without anyone needing to petition a court for a conservatorship.</p>
<ul>
<li><strong>Best for:</strong> owners of real estate in more than one state, blended families, anyone who values privacy, and families who want a smooth plan for incapacity.</li>
<li><strong>Keep in mind:</strong> a trust only controls what is placed in it. An unfunded trust is one of the most common and costly estate planning mistakes.</li>
</ul>

<h2>Side by side</h2>
<h3>Probate</h3>
<p>A will goes through probate; assets held in a properly funded trust generally do not.</p>
<h3>Privacy</h3>
<p>A will becomes a public court record. A trust stays private.</p>
<h3>Incapacity</h3>
<p>A will does nothing while you are alive. A trust can name someone to manage your assets if you are unable to.</p>
<h3>Cost and effort</h3>
<p>A will costs less to prepare. A trust costs more up front and requires retitling assets, but can save time and expense for your family later.</p>

<blockquote>For many families the answer is not &ldquo;will or trust&rdquo; but &ldquo;will and trust.&rdquo; A pour-over will acts as a safety net, catching anything you forgot to place in the trust and directing it there.</blockquote>

<h2>Documents that belong in almost every plan</h2>
<p>Whichever route you choose, two documents matter just as much as the will or trust itself:</p>
<ul>
<li><strong>A durable financial power of attorney</strong>, so someone you trust can pay bills and manage accounts if you cannot.</li>
<li><strong>A healthcare power of attorney and living will</strong>, so your medical wishes are known and a trusted person can speak for you.</li>
</ul>

<h2>Questions to ask yourself</h2>
<ul>
<li>Do I own real estate, a business or farmland that would be difficult to manage during probate?</li>
<li>Would I like my affairs to stay private?</li>
<li>Do I have children from more than one relationship, or a family member who needs long-term financial oversight?</li>
<li>Have my life, family or finances changed since I last reviewed my documents?</li>
</ul>

<h2>The bottom line</h2>
<p>There is no single right answer. The best plan is the one that fits your family, your assets and your comfort level, and one that is reviewed every few years. A short consultation is usually enough to identify what you need and give you a clear, fixed-fee quote before any work begins.</p>
HTML;

	$probate = <<<'HTML'
<p>When someone you love passes away, probate can feel like one more heavy task on top of grief. The good news is that the process follows a predictable path. Knowing what to expect makes it far less intimidating, whether you have been named executor or you are a beneficiary waiting for answers.</p>

<h2>What is probate?</h2>
<p>Probate is the court-supervised process of proving a will is valid, identifying and valuing the deceased person&rsquo;s assets, paying debts and taxes, and distributing what remains to the people entitled to it. If there is no will, Iowa&rsquo;s intestacy rules decide who inherits.</p>
<p>Not every asset goes through probate. Property held in a trust, accounts with a named beneficiary and assets owned jointly with a right of survivorship usually pass outside the court process.</p>

<h2>Step 1: Locate the will and choose who will serve</h2>
<p>The first task is finding the original will. The person named as executor then asks the court to appoint them. If there is no will, a family member can ask to be appointed as administrator. The court issues documents, often called letters, that give the representative legal authority to act for the estate.</p>

<h2>Step 2: File the petition and open the estate</h2>
<p>The representative files the will and a petition with the district court in the county where the person lived. The court sets any required hearing, appoints the representative and the estate is officially opened. This is also the point where the estate gets its own tax identification number and a bank account, so estate money is never mixed with personal funds.</p>

<h2>Step 3: Notify beneficiaries and creditors</h2>
<p>Beneficiaries and heirs receive written notice that the estate has been opened. Creditors are notified too, through direct notice where known and a published notice in a local newspaper. In Iowa, creditors generally have a limited window after that publication to file a claim; claims filed late may be barred. This deadline is one reason estates cannot be closed immediately.</p>

<h2>Step 4: Take inventory and value the assets</h2>
<p>The representative gathers a complete list of what the person owned: real estate, bank and investment accounts, vehicles, personal property and business interests. Some assets, such as a home or farmland, may need a professional appraisal. Accurate valuation matters for taxes, for fair distribution and for protecting the representative from later disputes.</p>

<h2>Step 5: Pay debts, expenses and taxes</h2>
<p>Valid debts, funeral costs, court fees and any taxes are paid from the estate before beneficiaries receive anything. The representative keeps careful records of every payment. If the estate does not have enough to cover all claims, state law sets the order in which they are paid.</p>

<h2>Step 6: Final accounting and distribution</h2>
<p>When claims are resolved and taxes are filed, the representative prepares a final report that shows everything received, everything paid and what remains. Once beneficiaries approve it, or the court does, the remaining assets are distributed and the estate is closed.</p>

<h2>How long does it take?</h2>
<p>Most Iowa estates close within six to twelve months. Simple estates with no disputes and a cooperative family can finish sooner. Complex assets, out-of-state property, unpaid taxes or a contested will can add months or even years.</p>

<h2>Common mistakes to avoid</h2>
<ul>
<li><strong>Paying beneficiaries too early.</strong> If a creditor claim or tax bill appears later, the representative can be personally responsible.</li>
<li><strong>Mixing funds.</strong> Estate money should always stay in the estate account.</li>
<li><strong>Ignoring deadlines.</strong> Notice, claim and filing deadlines are strict.</li>
<li><strong>Skipping record keeping.</strong> Receipts and statements protect the executor if questions arise.</li>
</ul>

<h2>Do you need an attorney?</h2>
<p>Small, uncontested estates can sometimes be handled with minimal help, and Iowa offers simplified procedures for qualifying small estates. For anything involving real estate, a business, several heirs or possible disagreements, experienced guidance usually saves time, cost and stress. If you have recently lost a loved one and are not sure where to begin, a free consultation can help you understand the next steps.</p>
HTML;

	$contract = <<<'HTML'
<p>Most business disputes do not start with bad faith. They start with a handshake deal, a template downloaded years ago or a contract nobody read closely because everyone was in a hurry. A few clear clauses can prevent the vast majority of expensive disagreements. Here are five every small business owner should look for before signing.</p>

<h2>1. Scope of work and deliverables</h2>
<p>A contract should describe exactly what is being provided: what work will be done, to what standard, by when and what counts as complete. Vague phrases like &ldquo;website redesign&rdquo; or &ldquo;ongoing support&rdquo; are invitations to disagreement.</p>
<ul>
<li>List deliverables and milestones with dates.</li>
<li>Describe what is <em>not</em> included.</li>
<li>Explain how changes to the scope are requested, priced and approved.</li>
</ul>

<h2>2. Payment terms</h2>
<p>Money is the most common source of conflict, so be specific. State the total price or rate, when invoices are issued, how long the other side has to pay and what happens when they are late.</p>
<ul>
<li>Deposits and milestone payments, if any.</li>
<li>Late fees or interest, within what Iowa law allows.</li>
<li>Who pays expenses, taxes and third-party costs.</li>
<li>Whether you may pause work when invoices are overdue.</li>
</ul>

<h2>3. Term and termination</h2>
<p>Every agreement should say how long it lasts and how either side can end it. Without a clear exit, you may be stuck in a deal that no longer works, or surprised when the other party walks away.</p>
<ul>
<li>Is the contract for a fixed period, or does it renew automatically?</li>
<li>How much written notice is needed to cancel?</li>
<li>What happens to unpaid invoices and unfinished work if the contract ends early?</li>
</ul>

<h2>4. Ownership and confidentiality</h2>
<p>Who owns the work product? Without a clear answer, a designer, developer or consultant may keep rights you assumed were yours. Likewise, if you share customer lists, pricing or trade secrets, a confidentiality clause protects them.</p>
<p>Also read any non-compete or non-solicitation language carefully. Overly broad restrictions can limit your future business more than you expect, and courts will not always enforce them as written.</p>

<h2>5. Liability and dispute resolution</h2>
<p>Hope for the best and plan for the rest. A liability clause sets limits on what each side can be held responsible for. A dispute resolution clause decides, in advance, how disagreements are handled: direct negotiation first, then mediation, then court or arbitration, and in which county or state.</p>
<ul>
<li>Cap liability at a reasonable amount, often the fees paid under the contract.</li>
<li>Choose Iowa law and an Iowa venue when you can.</li>
<li>Decide whether the losing side pays attorney fees.</li>
</ul>

<h2>Red flags worth a second look</h2>
<ul>
<li>Automatic renewal with a short, hard-to-find cancellation window.</li>
<li>Unlimited personal guarantees.</li>
<li>One-sided termination rights.</li>
<li>Blank spaces or &ldquo;to be agreed later&rdquo; terms.</li>
<li>A contract that conflicts with what was promised verbally.</li>
</ul>

<h2>Put it in writing and keep it current</h2>
<p>If it matters, it belongs in the contract. Verbal promises are hard to prove, and informal emails can leave gaps. Review important agreements at least once a year, and update them when your business changes.</p>

<h2>When to ask for help</h2>
<p>A short attorney review before you sign is far cheaper than a dispute afterward. We routinely review, draft and negotiate service agreements, contractor contracts, leases and operating agreements for Iowa small businesses, and we quote a fixed fee before we begin.</p>
HTML;

	return array(
		array(
			'title'   => 'Will vs. Trust in Iowa: Which One Does Your Family Need?',
			'excerpt' => 'A plain-English comparison of wills and revocable living trusts, what each one does, and when it makes sense to use both.',
			'content' => $will_vs_trust,
			'image'   => 'blog-will-vs-trust.jpg',
			'days'    => 19,
		),
		array(
			'title'   => 'What to Expect When You Open an Estate in Iowa',
			'excerpt' => 'A step-by-step overview of the Iowa probate process, from the first filing to the final accounting, plus the mistakes executors make most often.',
			'content' => $probate,
			'image'   => 'blog-probate-steps.jpg',
			'days'    => 58,
		),
		array(
			'title'   => 'Five Contract Clauses Small Business Owners Should Never Skip',
			'excerpt' => 'Scope, payment, termination, ownership and liability: the clauses that prevent most expensive disagreements, and the red flags to watch for.',
			'content' => $contract,
			'image'   => 'blog-contract-clauses.jpg',
			'days'    => 104,
		),
	);
}
