{{-- code-minifier page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kisebb fájlok, gyorsabb oldalak</h2>
<p>A megjegyzések és a behúzások segítik az emberi olvasást, a böngészőnek azonban nincs rájuk szüksége. Ha eltávolítja őket, a fájlok kisebbek lesznek, így kevesebbet kell letölteni.</p>

<h2>Hogyan lehet kódot minifikálni?</h2>
<ol>
    <li>Válassza ki a HTML, CSS vagy JavaScript lehetőséget.</li>
    <li>Illessze be a kódot, vagy nyisson meg egy fájlt.</li>
    <li>Másolja ki vagy töltse le az eredményt. A méretek az egyes panelek alatt láthatók.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />

<h2>Mi marad meg?</h2>
<ul>
    <li>A <code>&lt;pre&gt;</code> és a <code>&lt;textarea&gt;</code> elemeken belüli szöveg, ahol a szóközök láthatók</li>
    <li>A <code>/*!</code> jellel kezdődő licencmegjegyzések</li>
    <li>A HTML-oldalon belüli stílusok és szkriptek, amelyeket szintén minifikál a program</li>
</ul>
