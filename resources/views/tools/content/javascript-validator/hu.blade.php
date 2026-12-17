{{-- javascript-validator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JavaScript szintaxis ellenőrzése</h2>
<p>Egyetlen hiányzó zárójel vagy vessző is elronthat egy egész oldalt. Illessz be egy szkriptet, egy hibajegyből kimásolt részletet vagy JavaScriptben írt konfigurációs fájlt, és nézd meg, pontosan hol csúszik el a szintaxis.</p>

<h2>Mire használhatod?</h2>
<ul>
    <li>Modern JavaScript ellenőrzése, beleértve az osztályokat, az async/await szintaxist, az optional chaininget és a modulokat.</li>
    <li>Modulok (import/export) automatikus felismerése, vagy a Modul és a Szkript közötti választás kézzel.</li>
    <li>A sor, az oszlop és a hiba helyét jelölő mutató megjelenítése.</li>
    <li>Biztonságos működés: a kódot csak feldolgozzuk, soha nem futtatjuk le.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Illessz be JavaScript kódot a Bemenet panelbe, vagy nyiss meg egy <code>.js</code> fájlt.</li>
    <li>Hagyd a Forrástípus beállítást Automatikus értéken, vagy válaszd a Modul vagy a Szkript lehetőséget.</li>
    <li>Javítsd a jelzett sort, majd ellenőrizd újra.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
