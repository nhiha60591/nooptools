{{-- json-multiline-string page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Introdu text pe mai multe rânduri în JSON</h2>
<p>Șabloanele, interogările SQL, corpurile de e-mail și prompturile trebuie adesea puse în interiorul unei valori JSON. JSON nu permite lupte de rând în șiruri, deci acestea trebuie scăpate. Lipește textul și obții un șir JSON valid.</p>

<h2>Ce poți face cu el?</h2>
<ul>
    <li>Scapă întreruperile de rând, tabulatorii, ghilimelele și caracterele backslash.</li>
    <li>Alege dacă rezultatul să fie încadrat între ghilimele.</li>
    <li>Decodifică un șir JSON înapoi în text lizibil.</li>
    <li>Păstrează orice limbă și emoji-uri așa cum sunt.</li>
</ul>

<h2>Cum se folosește</h2>
<ol>
    <li>Lipește textul în panoul Intrare.</li>
    <li>Alege Codifică sau Decodifică.</li>
    <li>Copiază rezultatul în JSON-ul tău.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
