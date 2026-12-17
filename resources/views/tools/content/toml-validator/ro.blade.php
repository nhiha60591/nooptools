{{-- toml-validator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Validează fișierele de configurare TOML</h2>
<p>TOML este formatul de configurare din spatele Cargo, pyproject.toml, Hugo și al multor alte instrumente. O ghilimea lipsă sau o cheie duplicată poate opri un build. Lipește fișierul aici ca să găsești rapid problema.</p>

<h2>Ce poți face cu el?</h2>
<ul>
    <li>Verifică sintaxa față de TOML 1.0.</li>
    <li>Vezi linia și coloana exactă a primei erori.</li>
    <li>Găsește chei duplicate, date greșite și șiruri sau tablouri neînchise.</li>
    <li>Obține numărul de tabele și de chei când fișierul este valid.</li>
</ul>

<h2>Cum se folosește</h2>
<ol>
    <li>Lipește TOML în panoul Input sau deschide un fișier <code>.toml</code>.</li>
    <li>Citește rezultatul: valid sau eroarea, cu linia și coloana ei.</li>
    <li>Corectează linia și verifică din nou.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
