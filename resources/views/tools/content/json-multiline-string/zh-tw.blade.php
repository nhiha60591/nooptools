{{-- json-multiline-string page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將多行文字放入 JSON</h2>
<p>範本、SQL 查詢、電子郵件內文和提示詞（prompt）常常需要放進 JSON 的值裡。JSON 不允許字串中含有換行，因此必須進行跳脫。貼上文字，即可取得有效的 JSON 字串。</p>

<h2>可以做什麼？</h2>
<ul>
    <li>跳脫換行、定位字元（tab）、引號和反斜線。</li>
    <li>選擇是否將結果以引號包起來。</li>
    <li>將 JSON 字串解碼還原為可讀的文字。</li>
    <li>任何語言和表情符號都會保持原樣。</li>
</ul>

<h2>使用方式</h2>
<ol>
    <li>將文字貼到「輸入」區。</li>
    <li>選擇「編碼」或「解碼」。</li>
    <li>將結果複製到你的 JSON 中。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
