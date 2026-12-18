{{-- vietnam-bank-qr-generator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Get paid by bank transfer with a QR code</h2>
<p>Banks in Vietnam share one QR code standard for transfers, run by NAPAS, the national payment network. The payer scans your code in their banking app, sees your bank, account and name filled in, and confirms the transfer. There are no typing mistakes and no fees for the QR code.</p>
<p>This tool makes these bank transfer QR codes in your browser. Your account number and amounts are never sent to our servers, and the codes do not expire.</p>

<h2>How to use it</h2>
<ol>
    <li>Choose your <strong>Bank</strong> and enter your <strong>Account number</strong>.</li>
    <li>Choose the <strong>Type</strong>: <strong>Static</strong> to let the payer enter the amount, or <strong>Dynamic</strong> to include the amount.</li>
    <li>For a dynamic code, enter the <strong>Amount (VND)</strong>.</li>
    <li>Optionally, add a <strong>Transaction ID</strong>, such as an order or invoice number, and a <strong>Transfer note</strong>.</li>
    <li>Pick the <strong>Dots</strong> and <strong>Corners</strong> style, the <strong>Color</strong>, and the image <strong>Format</strong>.</li>
    <li>Click <strong>Download</strong>, then scan the code with your own banking app to check the details before you share it.</li>
</ol>

<h2>Static or dynamic?</h2>
<table>
    <thead>
        <tr><th></th><th>Static</th><th>Dynamic</th></tr>
    </thead>
    <tbody>
        <tr><td>Contains</td><td>Bank and account number</td><td>Bank, account number and amount</td></tr>
        <tr><td>Amount</td><td>The payer types it</td><td>Filled in for the payer</td></tr>
        <tr><td>Best for</td><td>A sign at a shop counter, a stall or a tip jar</td><td>Invoices, online orders, rent and shared bills</td></tr>
        <tr><td>Reuse</td><td>Print once, use for every payment</td><td>Make a new code for each amount</td></tr>
    </tbody>
</table>
<p>Both types can include a transaction ID and a transfer note. The transaction ID is added to the start of the note, so it shows in your bank statement and you can match each payment to its order.</p>

<h2>What is inside a bank transfer QR code</h2>
<p>The code holds text in the EMVCo format that banks use worldwide, with these fields:</p>
<ul>
    <li>The NAPAS scheme ID and the bank's 6-digit bank identification number (BIN), such as <code>970436</code> for Vietcombank.</li>
    <li>Your account number and the service code for a transfer to an account.</li>
    <li>The currency (Vietnamese dong) and the country (Vietnam).</li>
    <li>For a dynamic code, the amount.</li>
    <li>The transaction ID in the reference field, and the transfer note, if you add them.</li>
    <li>A checksum, so banking apps can tell if the code was damaged or changed.</li>
</ul>

<h2>Tips</h2>
<ul>
    <li>Always scan a new code with your own banking app first and check the account name it shows.</li>
    <li>Use the account number from your banking app, not your card number.</li>
    <li>Keep transfer notes short and without accents. Accents are removed automatically.</li>
    <li>When you print a static code for a counter, make it at least 3 cm wide and keep it flat and clean.</li>
</ul>
