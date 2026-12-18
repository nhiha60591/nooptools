{{-- profit-margin-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup at presyo sa iisang lugar</h2>
<p>Ilagay kung magkano ang puhunan mo sa isang item at kung magkano mo ito ibinebenta para makita ang iyong tubo, margin at markup. O magsimula sa target na margin o markup para mahanap ang tamang presyo.</p>

<h2>Paano ito gamitin</h2>
<ol>
    <li>Sa ilalim ng <strong>Settings</strong>, pumili ng <strong>Mode</strong>.</li>
    <li>Ilagay ang <strong>Puhunan</strong> sa item.</li>
    <li>Ilagay ang <strong>Presyo ng pagbebenta</strong>, ang <strong>Target na margin</strong> o ang <strong>Target na markup</strong>, depende sa mode.</li>
    <li>Basahin ang resulta. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Ang mga pormula</h2>
<table>
    <thead>
        <tr><th>Resulta</th><th>Pormula</th></tr>
    </thead>
    <tbody>
        <tr><td>Tubo</td><td>presyo − puhunan</td></tr>
        <tr><td>Margin</td><td>(presyo − puhunan) ÷ presyo</td></tr>
        <tr><td>Markup</td><td>(presyo − puhunan) ÷ puhunan</td></tr>
        <tr><td>Presyo mula sa margin</td><td>puhunan ÷ (1 − margin)</td></tr>
        <tr><td>Presyo mula sa markup</td><td>puhunan × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Halimbawa ng pagkalkula</h2>
<p>Ang isang item ay may puhunang 40.00 at ibinebenta sa 100.00. Ang tubo ay 60.00, na may 60% na margin at 150% na markup.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin o markup?</h2>
<p>Mas mababa palagi ang margin kaysa sa markup para sa parehong presyo. Ang 50% na markup ay 33.33% lang na margin, kaya siguraduhing alam mo kung alin sa dalawa ang tinutukoy ng target na presyo.</p>
