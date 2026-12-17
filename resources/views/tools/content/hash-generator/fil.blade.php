{{-- hash-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gumawa ng MD5, SHA-1, SHA-256 at SHA-512 hash</h2>
<p>Ang hash function ay nagko-convert ng anumang teksto sa isang fingerprint na may nakapirming haba. Palaging pareho ang hash ng parehong input, at kahit isang letra lang ang mabago, ibang-iba na ang magiging hash. Gamitin ang hash para ikumpara ang mga file at string, i-verify ang mga download, o gumawa ng cache key.</p>

<h2>Ano ang magagawa mo sa hash generator na ito?</h2>
<ul>
    <li>Makuha ang MD5, SHA-1, SHA-256, SHA-384 at SHA-512 ng iyong teksto nang sabay-sabay.</li>
    <li>I-hash ang anumang wika at emoji: ino-encode muna ang teksto bilang UTF-8, gaya ng karaniwang ginagawa ng mga programming language.</li>
    <li>Ipakita ang mga hash sa maliit o malaking titik na hexadecimal.</li>
</ul>

<h2>Paano gumawa ng hash</h2>
<ol>
    <li>I-paste ang iyong teksto sa Input pane, o i-click ang Open file.</li>
    <li>Kopyahin ang hash na kailangan mo mula sa Output pane.</li>
</ol>

<h2>Aling hash ang dapat kong gamitin?</h2>
<p>Gamitin ang SHA-256 o mas malakas para sa anumang may kinalaman sa seguridad. Hindi na ligtas para sa seguridad ang MD5 at SHA-1, ngunit maayos pa rin itong gamitin bilang mabilisang checksum. Para mag-imbak ng password, huwag gamitin nang mag-isa ang alinman sa mga hash na ito: gumamit ng mabagal na password hash gaya ng bcrypt o Argon2.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
