{{-- roman-numeral-converter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ローマ数字を変換</h2>
<p>建物や映画のクレジットに書かれた年を読んだり、大切な日付をタトゥーにデザインしたりするときに。双方向に変換でき、日付全体も扱えます。</p>

<h2>できること</h2>
<ul>
    <li>1〜3999の数字をローマ数字に変換します。</li>
    <li>ローマ数字を数字に戻し、IIIIのような不正な形を検出します。</li>
    <li>日付を部分ごとに変換します：<code>1776.07.04</code> は <code>MDCCLXXVI.VII.IV</code> になります。</li>
    <li>複数行をまとめて変換できます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>各行に数字、ローマ数字、または日付を入力します。</li>
    <li>結果を確認します。</li>
    <li>結果をコピーします。タトゥーの場合は日付の順序をよく確認してください。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
