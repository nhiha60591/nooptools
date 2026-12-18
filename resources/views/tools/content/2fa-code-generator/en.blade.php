{{-- 2fa-code-generator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Get a 2FA code from your secret key</h2>
<p>Two-factor authentication (2FA) asks for a 6-digit code that changes every 30 seconds. Authenticator apps make that code from a secret key, and so does this tool. Paste the key and the current code appears, with a countdown to the next one.</p>
<p>Everything runs in your browser. Your secret is never sent to our servers or saved.</p>

<h2>How to use it</h2>
<ol>
    <li>Copy the 2FA secret key from the site you are setting up, or from your backup.</li>
    <li>Paste it on the left. You can also paste an <code>otpauth://</code> link, or several keys, one per line.</li>
    <li>Copy the code before the countdown runs out. A new code appears automatically.</li>
    <li>Change <strong>Digits</strong>, <strong>Period (seconds)</strong> or <strong>Algorithm</strong> only if the site asks for non-standard settings.</li>
</ol>

<h2>What you can paste</h2>
<table>
    <thead>
        <tr><th>Input</th><th>Example</th></tr>
    </thead>
    <tbody>
        <tr><td>Secret key</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Secret key with spaces</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>otpauth:// link from a QR code</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Settings inside an <code>otpauth://</code> link, such as digits or period, take priority over the options.</p>

<h2>How 2FA codes work</h2>
<p>The codes follow the TOTP standard (RFC 6238), used by Google Authenticator, Microsoft Authenticator, Authy and most websites.</p>
<ol>
    <li>The secret key is decoded from Base32 into bytes that you and the website share.</li>
    <li>The current time is divided into 30-second steps, so everyone gets the same step number.</li>
    <li>An HMAC-SHA1 of the step number, keyed with the secret, is cut down to a 6-digit number.</li>
    <li>The website does the same calculation. If the numbers match, you are logged in.</li>
</ol>
<p>Because only the time and the secret are needed, codes work offline. Your device clock must be correct, though.</p>

<h2>Keep your secret safe</h2>
<ul>
    <li>A 2FA secret is as sensitive as a password. Anyone who has it can make your codes.</li>
    <li>Store backups in a password manager or an encrypted note, never in plain email or chat.</li>
    <li>Only paste secrets into tools that run in your browser, like this one.</li>
</ul>
