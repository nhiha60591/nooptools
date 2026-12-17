{{-- url-encoder page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URLs kodieren und dekodieren</h2>
<p>URLs dürfen nur bestimmte Zeichen enthalten. Leerzeichen, Akzente und Symbole wie <code>&amp;</code> oder <code>=</code> müssen per Prozentkodierung umgewandelt werden, zum Beispiel wird ein Leerzeichen zu <code>%20</code>. Mit diesem Tool kodierst du Werte für Query-Strings oder dekodierst eine kodierte URL, um sie lesen zu können.</p>

<h2>Was kannst du mit diesem Tool machen?</h2>
<ul>
    <li>Einen einzelnen Wert (URL-Komponente) oder eine vollständige URL kodieren.</li>
    <li>Prozentkodierten Text dekodieren, einschließlich <code>+</code>, das in Formulardaten für Leerzeichen steht.</li>
    <li>Eine Liste kodieren oder dekodieren: Jede Zeile wird einzeln verarbeitet.</li>
    <li>Mit „Tauschen“ machst du den letzten Schritt rückgängig.</li>
</ul>

<h2>So kodierst oder dekodierst du eine URL</h2>
<ol>
    <li>Füge deinen Text oder deine URL in das Eingabefeld ein.</li>
    <li>Wähle „Kodieren“ oder „Dekodieren“ sowie „URL-Komponente“ oder „Vollständige URL“.</li>
    <li>Kopiere das Ergebnis.</li>
</ol>

<h2>URL-Komponente oder vollständige URL?</h2>
<p>Wähle <strong>URL-Komponente</strong> für einen Wert, den du in eine URL einfügst, etwa einen Suchbegriff: Dabei wird jedes Sonderzeichen kodiert, auch <code>/</code>, <code>?</code> und <code>&amp;</code>. Wähle <strong>Vollständige URL</strong> für eine ganze Adresse: Dabei bleiben die Zeichen erhalten, die einer URL ihre Struktur geben, sodass der Link weiterhin funktioniert.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
