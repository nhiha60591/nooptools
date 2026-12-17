{{-- rem-to-px page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Átváltás rem-ből px-be és px-ből rem-be</h2>
<p>A terveket gyakran pixelben adják meg, a CSS-t viszont rem egységben írják. Váltson át egyedi értékeket, listát vagy teljes CSS-blokkokat az oldala alap betűméretét használva.</p>

<h2>Mire használható ez az átváltó?</h2>
<ul>
    <li>Egyetlen kapcsolóval váltson rem-ből px-be vagy px-ből rem-be.</li>
    <li>Állítson be tetszőleges alap betűméretet; a böngésző alapértelmezése 16px.</li>
    <li>Illesszen be CSS-t: a szövegben minden értéket átvált, a többi részt pedig megtartja.</li>
    <li>Egyszerre sok értéket váltson át, soronként egyet.</li>
</ul>

<h2>Hogyan váltson rem-ből px-be</h2>
<ol>
    <li>Ha az oldala nem 16px-et használ, állítsa be az alap betűméretet.</li>
    <li>Illessze be az értékeket vagy a CSS-t a Bemenet panelbe.</li>
    <li>A Csere gombbal váltson az ellenkező irányba.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
