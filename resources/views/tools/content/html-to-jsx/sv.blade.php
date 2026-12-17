{{-- html-to-jsx page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gör om HTML till JSX för React</h2>
<p>När du kopierar markup från en mall, ett designverktyg eller en äldre sida till en React-komponent måste du annars rätta till dussintals attribut för hand. Klistra in HTML:en här så får du JSX som du kan lägga direkt i en komponent.</p>

<h2>Vad kan du göra?</h2>
<ul>
    <li>Byt namn på attribut: <code>class</code> till <code>className</code>, <code>for</code> till <code>htmlFor</code>, <code>tabindex</code> till <code>tabIndex</code> med mera.</li>
    <li>Gör om inline-stilar till style-objekt.</li>
    <li>Stäng void-taggar själv, som <code>&lt;img /&gt;</code> och <code>&lt;input /&gt;</code>.</li>
    <li>Linda flera rotelement i ett fragment, eller i en hel komponent.</li>
</ul>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Klistra in HTML i indatarutan.</li>
    <li>Aktivera Linda in i komponent om du vill ha en färdig komponent.</li>
    <li>Kopiera JSX:en till ditt projekt.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
