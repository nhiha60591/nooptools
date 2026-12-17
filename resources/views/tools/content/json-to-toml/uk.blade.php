{{-- json-to-toml page content (uk). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертуйте JSON у TOML</h2>
<p>Потрібен конфігураційний файл у форматі TOML, а дані у JSON? Вставте їх сюди. Вкладені об'єкти стануть таблицями TOML, а списки об'єктів — масивами таблиць.</p>

<h2>Що можна зробити?</h2>
<ul>
    <li>Перетворити вкладені об'єкти на <code>[tables]</code>.</li>
    <li>Перетворити списки об'єктів на <code>[[arrays of tables]]</code>.</li>
    <li>Пропустити значення null, які TOML не підтримує.</li>
    <li>Завантажити результат як файл <code>.toml</code>.</li>
</ul>

<h2>Як користуватися</h2>
<ol>
    <li>Вставте об'єкт JSON у панель вхідних даних.</li>
    <li>Перевірте результат у TOML.</li>
    <li>Скопіюйте його або завантажте.</li>
</ol>

<h2>Приклад</h2>
<x-tool-example :tool="$tool" />
