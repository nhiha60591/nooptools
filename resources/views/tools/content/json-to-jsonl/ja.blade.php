{{-- json-to-jsonl page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSONとJSON Linesを相互変換</h2>
<p>BigQuery、Elasticsearch、OpenAIのファインチューニングなど、多くのツールは1行に1レコードのJSONを求めます。JSON配列をJSONLに、またはJSONLを読みやすい配列に変換します。</p>

<h2>できること</h2>
<ul>
    <li>JSON配列を1行1オブジェクトのJSONLに変換します。</li>
    <li>JSONLを整形済みのJSON配列に戻します。</li>
    <li>JSONLファイル内の無効なJSONの行を特定します。</li>
    <li>結果を <code>.jsonl</code> または <code>.json</code> としてダウンロードできます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にJSON配列またはJSONLを貼り付けます。</li>
    <li>変換の向きを選ぶか、「入れ替え」を押します。</li>
    <li>結果をコピーまたはダウンロードします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
