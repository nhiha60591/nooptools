{{-- json-to-toml page content (sr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертујте JSON у TOML</h2>
<p>Треба вам конфигурациони фајл у TOML формату, а податке имате у JSON-у? Налепите их овде. Угнежђени објекти постају TOML табеле, а листе објеката постају низови табела.</p>

<h2>Шта можете да урадите?</h2>
<ul>
    <li>Претворите угнежђене објекте у <code>[tables]</code>.</li>
    <li>Претворите листе објеката у <code>[[arrays of tables]]</code>.</li>
    <li>Preskočite null vrednosti, jer ih TOML ne podržava.</li>
    <li>Preuzmite rezultat као <code>.toml</code> фајл.</li>
</ul>

<h2>Како да користите алатку</h2>
<ol>
    <li>Налепите JSON објекат у поље Улаз.</li>
    <li>Проверите TOML излаз.</li>
    <li>Копирајте или преузмите га.</li>
</ol>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />
