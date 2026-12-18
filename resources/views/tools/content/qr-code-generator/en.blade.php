{{-- qr-code-generator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Make a QR code from any text</h2>
<p>A QR code is a square barcode that phone cameras can read. Scanning it opens a website, joins a Wi-Fi network, saves a contact or shows a message. Type or paste your content and the QR code appears right away, ready to download.</p>
<p>The codes are static: your content is stored in the pattern itself. They never expire, have no scan limits and do not send people through a tracking link. Everything is made in your browser, so nothing you type is sent to our servers.</p>

<h2>How to use it</h2>
<ol>
    <li>Paste a link or type your text on the left. For Wi-Fi, contacts and more, use one of the formats below.</li>
    <li>Choose <strong>SVG</strong> for print and design tools, or <strong>PNG</strong> for documents, chats and websites.</li>
    <li>Set the <strong>Size (px)</strong> and the <strong>Margin</strong> around the code.</li>
    <li>Style it: choose the <strong>Dots</strong>, <strong>Corners</strong> and <strong>Corner dots</strong> shapes, pick the <strong>Color</strong> and <strong>Background</strong>, and add your <strong>Logo</strong> if you like.</li>
    <li>Click <strong>Download</strong> to save the image, or <strong>Copy</strong> to copy the SVG markup or PNG data URL.</li>
    <li>Scan the code with your phone before you print or share it.</li>
</ol>

<h2>What you can put in a QR code</h2>
<p>Phones recognize these formats and offer the matching action, such as joining the network or calling the number.</p>
<table>
    <thead>
        <tr><th>Type</th><th>Text to enter</th></tr>
    </thead>
    <tbody>
        <tr><td>Website</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi network</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Email</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Phone call</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Text message</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Location</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Contact card</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Plain text</td><td>Any text, in any language</td></tr>
    </tbody>
</table>
<p>For Wi-Fi, use <code>T:WPA</code> for WPA and WPA2 networks, <code>T:WEP</code> for older ones, or <code>T:nopass</code> for an open network. Put a backslash before any <code>;</code>, <code>,</code>, <code>:</code> or <code>\</code> in the network name or password.</p>

<h2>Style your QR code</h2>
<table>
    <thead>
        <tr><th>Option</th><th>Choices</th></tr>
    </thead>
    <tbody>
        <tr><td>Dots</td><td>Square, Rounded (neighboring dots join into smooth shapes) or Dots (round dots)</td></tr>
        <tr><td>Corners</td><td>Square, Rounded or Circle for the three large squares in the corners</td></tr>
        <tr><td>Corner dots</td><td>Square, Rounded or Circle for the dot inside each corner square</td></tr>
        <tr><td>Transparent background</td><td>Leaves the background empty, so you can place the code on your own design</td></tr>
        <tr><td>Logo</td><td>An image from your device, placed in the middle on a small pad; <strong>Logo size (%)</strong> sets how wide it is</td></tr>
    </tbody>
</table>
<p>When you add a logo, the code always uses High error correction, so it can still be read even though the logo covers part of it. Your logo is read in your browser and is never uploaded.</p>

<h2>Error correction levels</h2>
<p>QR codes store extra recovery data, so they can still be read when part of the code is damaged or covered. A higher level is more robust but makes the code denser.</p>
<table>
    <thead>
        <tr><th>Level</th><th>Can recover</th><th>Best for</th></tr>
    </thead>
    <tbody>
        <tr><td>Low</td><td>About 7%</td><td>Long text shown on screens</td></tr>
        <tr><td>Medium</td><td>About 15%</td><td>Most uses</td></tr>
        <tr><td>Quartile</td><td>About 25%</td><td>Printed codes that may get worn</td></tr>
        <tr><td>High</td><td>About 30%</td><td>Small prints, rough surfaces, or a logo on top</td></tr>
    </tbody>
</table>

<h2>Tips for codes that scan every time</h2>
<ul>
    <li>Keep strong contrast: a dark code on a light background. Inverted or pale codes fail on many phones.</li>
    <li>With a transparent background, place the code on a light, plain area, not on a photo or a dark color.</li>
    <li>Leave a margin of at least 4 modules around the code. Scanners need this quiet zone to find it.</li>
    <li>Print it at least 2 cm (0.8 in) wide, and larger if people will scan it from a distance.</li>
    <li>Shorter content makes a simpler code. Use a short link instead of a long URL with tracking parameters.</li>
    <li>Use SVG when you print large, so the edges stay sharp.</li>
</ul>
