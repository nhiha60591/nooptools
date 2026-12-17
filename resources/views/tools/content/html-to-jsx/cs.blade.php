{{-- html-to-jsx page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převeďte HTML na JSX pro React</h2>
<p>Když kopírujete značky ze šablony, z návrhového nástroje nebo starší stránky do komponenty Reactu, znamená to ruční opravu desítek atributů. Vložte HTML sem a získáte JSX, které můžete rovnou vložit do komponenty.</p>

<h2>Co s ním můžete dělat?</h2>
<ul>
    <li>Přejmenovat atributy: <code>class</code> na <code>className</code>, <code>for</code> na <code>htmlFor</code>, <code>tabindex</code> na <code>tabIndex</code> a další.</li>
    <li>Převést inline styly na objekty stylů.</li>
    <li>Samozavírat prázdné značky, například <code>&lt;img /&gt;</code> a <code>&lt;input /&gt;</code>.</li>
    <li>Obalit více kořenových elementů do fragmentu, nebo celé do komponenty.</li>
</ul>

<h2>Jak na to</h2>
<ol>
    <li>Vložte HTML do panelu Vstup.</li>
    <li>Zapněte možnost Obalit do komponenty, pokud chcete hotovou komponentu.</li>
    <li>Zkopírujte JSX do svého projektu.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
