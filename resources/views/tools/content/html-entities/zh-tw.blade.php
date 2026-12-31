{{-- html-entities page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在 HTML 中安全顯示程式碼與符號</h2>
<p>你可以用這個工具把程式碼範例放進部落格文章，或是清理充滿 <code>&amp;amp;</code>、<code>&amp;#39;</code> 這類代碼的文字。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

<h2>常見的 HTML 實體</h2>
<table>
    <thead>
        <tr><th>字元</th><th>實體</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>不換行空格</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>帶重音符號的字母需要編碼嗎？</h2>
<p>一般網頁不需要。只要檔案以 UTF-8 儲存，像 é 這樣的字母就能正確顯示。只有在舊系統或會弄壞這些字元的電子郵件中，才需要將它們編碼。</p>
