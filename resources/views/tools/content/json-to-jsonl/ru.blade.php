{{-- json-to-jsonl page content (ru). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Преобразование между JSON и JSON Lines</h2>
<p>Многие инструменты — от BigQuery и Elasticsearch до дообучения моделей OpenAI — ожидают по одной JSON-записи на строку. Превратите массив JSON в JSONL или верните JSONL в удобочитаемый массив.</p>

<h2>Что можно сделать?</h2>
<ul>
    <li>Преобразовать массив JSON в JSONL — по одному компактному объекту на строку.</li>
    <li>Преобразовать JSONL обратно в отформатированный массив JSON.</li>
    <li>Найти точную строку с некорректным JSON в файле JSONL.</li>
    <li>Скачать результат в формате <code>.jsonl</code> или <code>.json</code>.</li>
</ul>

<h2>Как пользоваться</h2>
<ol>
    <li>Вставьте массив JSON или JSONL в поле ввода.</li>
    <li>Выберите направление преобразования или нажмите «Поменять местами».</li>
    <li>Скопируйте или скачайте результат.</li>
</ol>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />
