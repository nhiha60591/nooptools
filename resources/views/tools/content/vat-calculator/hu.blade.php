{{-- vat-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ÁFA hozzáadása vagy levonása</h2>
<p>Készíts számlát egy nettó árból, vagy számold ki, mennyi adó van egy blokkban. Ugyanezek a számítások működnek a GST-re és más, az ár százalékában megadott forgalmi adókra is.</p>

<h2>A képletek</h2>
<table>
    <thead>
        <tr><th>Ismert adat</th><th>Keresett adat</th><th>Képlet</th></tr>
    </thead>
    <tbody>
        <tr><td>ÁFA nélküli ár</td><td>ÁFÁ-val növelt ár</td><td>Nettó ár × (1 + kulcs ÷ 100)</td></tr>
        <tr><td>ÁFÁ-val növelt ár</td><td>ÁFA nélküli ár</td><td>Bruttó ár ÷ (1 + kulcs ÷ 100)</td></tr>
        <tr><td>ÁFÁ-val növelt ár</td><td>ÁFA</td><td>Bruttó ár − nettó ár</td></tr>
    </tbody>
</table>

<h2>A kerekítésről</h2>
<p>Az ÁFA összegét két tizedesjegyre kerekítjük. Sok tételes számlán, ha minden sort külön kerekítesz, az végösszeg egy-két forinttal (vagy más valuta esetén egy-két centtel) eltérhet attól, mintha csak a végén kerekítenél egyszer. Kövesd az országodban érvényes szabályt.</p>
