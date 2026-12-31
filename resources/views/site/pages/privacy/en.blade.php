{{-- privacy page content (en). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>This policy explains what information {{ config('app.name') }} (“we”, “us”) collects when you use {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (the “site”), why we collect it and the choices you have.</p>

<h2>The short version</h2>
<ul>
    <li>The tools run in your browser. <strong>What you type, paste or open in a tool is processed on your device and is never sent to our servers.</strong></li>
    <li>With your consent where the law requires it, we use Google Analytics to count visits and see which tools are used, and Microsoft Advertising to measure our own ads.</li>
    <li>Some pages recommend products through affiliate links. We may earn a commission if you buy.</li>
    <li>If you create an account, we store the details needed to run it.</li>
    <li>We do not sell your personal information.</li>
</ul>

<h2>Data you enter into tools</h2>
<p>Text, files, images and settings you enter into a tool are handled by code running in your browser. They are not uploaded, stored or logged by us. Some tools keep your recent input or preferences in your browser's local storage so they are still there when you come back; you can clear this at any time in your browser settings.</p>

<h2>Information collected automatically</h2>
<h3>Server logs</h3>
<p>Like most websites, our hosting infrastructure records basic request information such as your IP address, browser type, the page requested and the time of the request. We use it to keep the site secure and working, and we keep it only as long as needed for those purposes.</p>

<h3>Analytics</h3>
<p>We use Google Analytics, loaded through Google Tag Manager, to understand how the site is used: for example, which pages are visited, roughly where visitors come from and what kind of device they use. This helps us decide which tools to improve. Google Analytics does not receive the content you enter into tools.</p>
<p>Visitors in the European Economic Area, the United Kingdom and Switzerland are not tracked with analytics cookies unless they accept them in our cookie banner. Everyone can accept or decline analytics cookies in the banner, and change their choice later with the “Cookie settings” link in the footer. When analytics cookies are declined, Google may still receive basic, cookieless signals that do not identify you. Learn more in <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">how Google uses information from sites that use its services</a>.</p>

<h3>Measuring our ads</h3>
<p>We advertise this site with Microsoft Advertising (Bing). Its Universal Event Tracking tag tells us whether people who click our ads go on to use the site or follow a link to a product we recommend. Microsoft receives the address of the page you visit, technical details such as your IP address and browser type, the ID of the ad you clicked and, when you click a course button, that you clicked it. It does not receive the content you enter into tools.</p>
<p>If your browser is set to a European time zone, or sends a Global Privacy Control signal, advertising cookies are off unless you accept them in our cookie banner. Elsewhere they are on unless you decline. Anyone can change their choice with the “Cookie settings” link in the footer. When advertising cookies are off, Microsoft still receives basic signals without setting advertising cookies. Learn more in the <a href="https://www.microsoft.com/privacy/privacystatement" rel="noopener" target="_blank">Microsoft Privacy Statement</a>.</p>

<h3>Affiliate links</h3>
<p>Some pages link to products sold by others, such as the Pianoforall piano course. These links go through ClickBank, which sets a cookie on its own site when you follow one, so that we are credited if you buy. If you came from one of our ads, the link also passes on the campaign, ad group and keyword, and the ID of your ad click. We can see that a sale happened and which ad it came from, but we do not receive your payment details. ClickBank and the seller handle your information under their own privacy policies; see <a href="https://support.clickbank.com/en/articles/10535346-clickbank-privacy-policy" rel="noopener" target="_blank">ClickBank’s privacy policy</a>.</p>

<h2>Cookies and local storage</h2>
<table>
    <thead>
        <tr><th>Name</th><th>Purpose</th><th>Type</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Remembers the language you chose</td><td>Necessary</td></tr>
        <tr><td>Session and <code>XSRF-TOKEN</code></td><td>Keep you signed in and protect forms against forgery</td><td>Necessary</td></tr>
        <tr><td>Appearance, consent choice and tool settings (local storage)</td><td>Remember dark mode, your cookie choice and tool preferences</td><td>Necessary</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: distinguish visitors and sessions</td><td>Analytics, only with consent where required</td></tr>
        <tr><td><code>_uetsid</code>, <code>_uetvid</code>, <code>_uetmsclkid</code> and Microsoft’s own cookies, such as <code>MUID</code></td><td>Microsoft Advertising: link visits and clicks on this site to our ads</td><td>Advertising, only with consent where required</td></tr>
    </tbody>
</table>

<h2>Accounts</h2>
<p>You can use every tool without an account. If you register, we store your name, email address, a securely hashed password and, if you turn them on, two-factor authentication and passkey details. We use this information only to provide your account, keep it secure and send messages about it, such as email verification and password resets. You can delete your account at any time from your account settings, which removes this information.</p>

<h2>Legal bases</h2>
<p>Where the GDPR or similar laws apply, we rely on your consent for analytics and advertising cookies, on performing our agreement with you for accounts, and on our legitimate interest in keeping the site secure and working for server logs and necessary cookies.</p>

<h2>Sharing</h2>
<p>We share information only with service providers that help us run the site, such as our hosting provider, our email delivery provider, Google for analytics and Microsoft for measuring our ads, and only as needed for them to provide their services. We may also disclose information if the law requires it. We do not sell or rent personal information. Some US state laws use the word “sharing” for sending information to an advertising company as described above; to opt out, choose “Decline” under “Cookie settings” in the footer. Some of these providers may process data outside your country, under safeguards required by applicable law.</p>

<h2>Retention</h2>
<p>Account information is kept until you delete your account. Server logs are kept for a limited period for security and troubleshooting. Analytics data is kept according to the retention period set in Google Analytics. Microsoft keeps advertising data as described in its privacy statement.</p>

<h2>Your rights</h2>
<p>Depending on where you live, you may have the right to access, correct, delete or export your personal information, to object to or restrict how we use it, and to withdraw consent at any time. You can also complain to your local data protection authority. To make a request, email us at <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Children</h2>
<p>The site is not directed at children under 13, or under 16 where local law sets a higher age, and we do not knowingly collect their personal information. Accounts are not intended for them.</p>

<h2>Changes to this policy</h2>
<p>We may update this policy as the site changes. We will change the “Last updated” date at the top, and for significant changes we will make reasonable efforts to let you know.</p>

<h2>Contact</h2>
<p>Questions about this policy? Email <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. If a translation of this policy differs from the English version, the English version prevails.</p>
