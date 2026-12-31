{{-- remove-duplicate-lines page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tisztítsa meg bármelyik listát másodpercek alatt</h2>
<p>Illessze be az e-mail-címeket, kulcsszavakat, neveket vagy naplósorokat, és mindegyik csak egyszer marad meg. A sorrend nem változik.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />

<h2>Melyik beállítást érdemes használni?</h2>
<ul>
    <li><strong>Kis- és nagybetűk figyelmen kívül hagyása</strong>: az Anna és az ANNA ugyanannak a sornak számít.</li>
    <li><strong>Sorok szóközeinek levágása</strong>: eltávolítja a sor elején és végén lévő szóközöket, amelyek a másolt listákban gyakran elrejtik az ismétlődéseket.</li>
    <li><strong>Üres sorok eltávolítása</strong>: az üres sorokat is törli. Egyébként megmaradnak.</li>
</ul>
