{{-- json-to-jsonl page content (uk). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертація між JSON і JSON Lines</h2>
<p>Багато інструментів, від BigQuery та Elasticsearch до донавчання OpenAI, вимагають один запис JSON на рядок. Перетворіть масив JSON на JSONL або перетворіть JSONL назад на зручний для читання масив.</p>

<h2>Що можна зробити?</h2>
<ul>
    <li>Перетворити масив JSON на JSONL, по одному компактному об'єкту на рядок.</li>
    <li>Перетворити JSONL назад на масив JSON з форматуванням.</li>
    <li>Знайти точний рядок з недійсним JSON у файлі JSONL.</li>
    <li>Завантажити результат як <code>.jsonl</code> або <code>.json</code>.</li>
</ul>

<h2>Як користуватися</h2>
<ol>
    <li>Вставте масив JSON або JSONL у панель «Вхідні дані».</li>
    <li>Виберіть напрямок перетворення або натисніть «Поміняти місцями».</li>
    <li>Скопіюйте або завантажте результат.</li>
</ol>

<h2>Приклад</h2>
<x-tool-example :tool="$tool" />
