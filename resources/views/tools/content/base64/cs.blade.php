{{-- base64 page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kódování a dekódování Base64</h2>
<p>Base64 zapisuje libovolná data pouze pomocí písmen, číslic, <code>+</code> a <code>/</code>, takže je lze bezpečně přenášet e-mailem, v JSON, v URL adresách i v HTTP hlavičkách. Tento nástroj slouží ke kódování textu do Base64 nebo k dekódování řetězce Base64 zpět na text.</p>

<h2>Co s tímto nástrojem můžete dělat?</h2>
<ul>
    <li>Kódovat text do Base64 a dekódovat Base64 na text, s plnou podporou UTF-8 pro diakritiku, emoji a písma jiná než latinka.</li>
    <li>Použít variantu bezpečnou pro URL, která místo <code>+</code> a <code>/</code> zapisuje <code>-</code> a <code>_</code>, což se hodí pro URL adresy a JWT.</li>
    <li>Kliknutím na Prohodit dekódovat právě zakódovaný výsledek, nebo naopak.</li>
</ul>

<h2>Jak zakódovat nebo dekódovat Base64</h2>
<ol>
    <li>Vložte text nebo řetězec Base64 do panelu Vstup.</li>
    <li>Zvolte Kódovat nebo Dekódovat a v případě potřeby zapněte URL bezpečné.</li>
    <li>Zkopírujte výsledek.</li>
</ol>

<h2>Base64 není šifrování</h2>
<p>Base64 může dekódovat kdokoli, proto jej nikdy nepoužívejte ke skrytí hesel nebo tajných údajů. Data také zvětší zhruba o třetinu: každé 3 bajty se změní na 4 znaky.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
