{{-- base64 page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 kodieren und dekodieren</h2>
<p>Base64 stellt beliebige Daten nur mit Buchstaben, Ziffern, <code>+</code> und <code>/</code> dar, sodass sie sicher per E-Mail, in JSON, URLs und HTTP-Headern übertragen werden können. Mit diesem Tool kodierst du Text in Base64 oder dekodierst einen Base64-String zurück in Text.</p>

<h2>Was kann dieses Tool?</h2>
<ul>
    <li>Text in Base64 kodieren und Base64 in Text dekodieren, mit voller UTF-8-Unterstützung für Akzente, Emojis und nicht-lateinische Schriften.</li>
    <li>Die URL-sichere Variante nutzen, die <code>-</code> und <code>_</code> statt <code>+</code> und <code>/</code> verwendet, für URLs und JWTs.</li>
    <li>Auf „Tauschen“ klicken, um das gerade Kodierte wieder zu dekodieren oder umgekehrt.</li>
</ul>

<h2>So kodierst oder dekodierst du Base64</h2>
<ol>
    <li>Füge deinen Text oder Base64-String in das Eingabefeld ein.</li>
    <li>Wähle „Kodieren“ oder „Dekodieren“ und aktiviere bei Bedarf „URL-sicher“.</li>
    <li>Kopiere das Ergebnis.</li>
</ol>

<h2>Base64 ist keine Verschlüsselung</h2>
<p>Jeder kann Base64 dekodieren, verwende es also nie, um Passwörter oder Geheimnisse zu verbergen. Außerdem werden Daten dadurch etwa ein Drittel größer: Aus je 3 Bytes werden 4 Zeichen.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
