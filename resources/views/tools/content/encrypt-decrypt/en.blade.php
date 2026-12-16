{{-- encrypt-decrypt page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encrypt and decrypt text with a password</h2>
<p>Need to send a note, a key or a private message over an untrusted channel? Encrypt it here with a password, send the result, and share the password another way. The other person decrypts it on this page.</p>

<h2>How does it work?</h2>
<ul>
    <li>Text is encrypted with AES-256-GCM, a modern standard that also detects tampering.</li>
    <li>The key is made from your password with PBKDF2-SHA-256 and 250,000 rounds.</li>
    <li>A random salt and IV are added every time, so the same text gives a different result.</li>
    <li>Everything runs in your browser: neither the text nor the password is sent anywhere.</li>
</ul>

<h2>How to encrypt text</h2>
<ol>
    <li>Choose Encrypt and type a strong password.</li>
    <li>Paste your text into the Input pane.</li>
    <li>Copy the encrypted text. To read it, choose Decrypt, enter the same password and paste it in.</li>
</ol>
