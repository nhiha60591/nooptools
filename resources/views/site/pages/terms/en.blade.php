{{-- terms page content (en). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>These terms apply to your use of {{ config('app.name') }} (the “site”) and its tools. By using the site you agree to them. If you do not agree, please do not use the site.</p>

<h2>Using the tools</h2>
<p>The tools are free to use for personal and commercial purposes. You keep all rights to the content you enter into a tool and to the results it produces. Because the tools run in your browser, you are responsible for the data you choose to process with them.</p>

<h2>Acceptable use</h2>
<p>Please do not:</p>
<ul>
    <li>use the site to break the law or to infringe the rights of others;</li>
    <li>attempt to disrupt, overload or gain unauthorized access to the site or its infrastructure;</li>
    <li>scrape or copy the site at a scale that affects its availability, or present the site's pages as your own.</li>
</ul>

<h2>Accounts</h2>
<p>If you create an account, keep your sign-in details secure and let us know if you suspect someone else has used it. You are responsible for activity on your account. We may suspend or close accounts that break these terms. You can delete your account at any time from your account settings.</p>

<h2>Results are provided as is</h2>
<p>We work hard to make the tools accurate, but conversions, calculations, generated values and other results can contain errors. Check important results before you rely on them, especially for financial, legal, medical, safety or security decisions. Values from generators such as passwords and identifiers are produced by your browser; judge for yourself whether they meet your security requirements.</p>
<p>The site and its tools are provided “as is” and “as available”, without warranties of any kind, whether express or implied, including warranties of accuracy, fitness for a particular purpose and non-infringement.</p>

<h2>Limitation of liability</h2>
<p>To the fullest extent permitted by law, {{ config('app.name') }} will not be liable for any indirect, incidental, special, consequential or punitive damages, or for any loss of data, profits or revenue, arising from your use of, or inability to use, the site or its tools. Nothing in these terms limits liability that cannot be limited under applicable law.</p>

<h2>Our content</h2>
<p>The site's design, text, code and branding belong to {{ config('app.name') }} and its licensors. You may link to any page of the site.</p>

<h2>Third-party links and services</h2>
<p>The site may link to other websites and uses third-party services described in our <a href="{{ route('site.privacy') }}">Privacy Policy</a>. We are not responsible for the content or practices of other websites.</p>

<h2>Changes</h2>
<p>We may change the site, add or remove tools and update these terms. When we update the terms we will change the “Last updated” date at the top. Continuing to use the site after a change means you accept the updated terms.</p>

<h2>Contact</h2>
<p>Questions about these terms? Email <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. If a translation of these terms differs from the English version, the English version prevails.</p>
