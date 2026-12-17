{{-- html-to-jsx page content (bg). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Превръщайте HTML в JSX за React</h2>
<p>Копирането на разметка от шаблон, дизайнерски инструмент или стара страница в React компонент означава да поправяте десетки атрибути ръчно. Поставете HTML тук и получете JSX, който можете да вмъкнете директно в компонент.</p>

<h2>Какво можете да правите с него?</h2>
<ul>
    <li>Преименувайте атрибути: <code>class</code> на <code>className</code>, <code>for</code> на <code>htmlFor</code>, <code>tabindex</code> на <code>tabIndex</code> и други.</li>
    <li>Превръщайте вградените стилове в обекти за style.</li>
    <li>Затваряйте самостоятелно празните тагове като <code>&lt;img /&gt;</code> и <code>&lt;input /&gt;</code>.</li>
    <li>Обвивайте няколко коренни елемента във фрагмент или в цял компонент.</li>
</ul>

<h2>Как се използва</h2>
<ol>
    <li>Поставете HTML в панела Input.</li>
    <li>Включете Wrap in component, ако искате готов компонент.</li>
    <li>Копирайте JSX в своя проект.</li>
</ol>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />
