{{-- html-to-jsx page content (uk). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Перетворіть HTML на JSX для React</h2>
<p>Копіювання розмітки з шаблону, дизайн-інструменту чи старої сторінки в React-компонент означає ручне виправлення десятків атрибутів. Вставте HTML сюди й отримайте JSX, який можна одразу використати в компоненті.</p>

<h2>Що можна зробити?</h2>
<ul>
    <li>Перейменувати атрибути: <code>class</code> на <code>className</code>, <code>for</code> на <code>htmlFor</code>, <code>tabindex</code> на <code>tabIndex</code> та інші.</li>
    <li>Перетворити вбудовані стилі на об'єкти style.</li>
    <li>Закрити самозакривні теги, як-от <code>&lt;img /&gt;</code> і <code>&lt;input /&gt;</code>.</li>
    <li>Обгорнути кілька кореневих елементів у фрагмент або в цілий компонент.</li>
</ul>

<h2>Як користуватися</h2>
<ol>
    <li>Вставте HTML у панель введення.</li>
    <li>Увімкніть «Обгорнути в компонент», якщо потрібен готовий компонент.</li>
    <li>Скопіюйте JSX у свій проєкт.</li>
</ol>

<h2>Приклад</h2>
<x-tool-example :tool="$tool" />
