{{-- number-base-converter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește între hexazecimal, zecimal, binar și octal</h2>
<p>Introduci un număr în orice bază și îl vezi imediat în toate cele patru. Este util pentru coduri de culoare, indicatori pe biți, adrese de memorie și permisiuni de fișiere.</p>

<h2>Ce poți face cu acest convertor?</h2>
<ul>
    <li>Convertește hexazecimal în zecimal, zecimal în hexazecimal, binar în zecimal și altele dintr-un singur pas.</li>
    <li>Folosește prefixe precum <code>0x</code>, <code>0b</code> și <code>0o</code> sau alege singur baza de intrare.</li>
    <li>Convertește mai multe numere deodată, câte unul pe linie.</li>
    <li>Lucrează cu numere foarte mari și negative fără să pierzi cifre.</li>
    <li>Citește ușor binarul: este grupat în blocuri de patru biți.</li>
</ul>

<h2>Cum convertești un număr</h2>
<ol>
    <li>Scrie sau lipește numerele în panoul Intrare, câte unul pe linie.</li>
    <li>Lasă câmpul De la pe Detectare automată sau alege baza în care ai scris numărul.</li>
    <li>Copiază rezultatul pentru baza de care ai nevoie.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
