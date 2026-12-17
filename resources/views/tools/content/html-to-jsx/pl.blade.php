{{-- html-to-jsx page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zamień HTML w JSX dla React</h2>
<p>Kopiowanie znaczników z szablonu, narzędzia do projektowania czy starej strony do komponentu React oznacza ręczne poprawianie dziesiątek atrybutów. Wklej tutaj HTML, a otrzymasz JSX, który możesz od razu wstawić do komponentu.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Zmienić nazwy atrybutów: <code>class</code> na <code>className</code>, <code>for</code> na <code>htmlFor</code>, <code>tabindex</code> na <code>tabIndex</code> i inne.</li>
    <li>Zamienić style inline na obiekty stylów.</li>
    <li>Zamknąć samozamykające się znaczniki, takie jak <code>&lt;img /&gt;</code> i <code>&lt;input /&gt;</code>.</li>
    <li>Owinąć kilka elementów głównych we fragment albo w cały komponent.</li>
</ul>

<h2>Jak korzystać?</h2>
<ol>
    <li>Wklej HTML do panelu Wejście.</li>
    <li>Włącz opcję Owiń w komponent, jeśli chcesz gotowy komponent.</li>
    <li>Skopiuj JSX do swojego projektu.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
