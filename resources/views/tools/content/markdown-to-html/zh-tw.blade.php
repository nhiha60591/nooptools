{{-- markdown-to-html page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將 Markdown 轉換為 HTML</h2>
<p>用 Markdown 撰寫內容，即可取得乾淨的 HTML，貼到 CMS、電子郵件範本或網頁中。輸入時，即時預覽會顯示結果的呈現樣式。</p>

<h2>這個轉換器能做什麼？</h2>
<ul>
    <li>轉換 GitHub 風格 Markdown：標題、清單、連結、圖片、表格、待辦清單和程式碼區塊。</li>
    <li>在編輯器下方即時預覽轉換後的 HTML。</li>
    <li>開啟 <code>.md</code> 檔案，並將結果下載為 <code>.html</code> 檔案。</li>
</ul>

<h2>如何將 Markdown 轉換為 HTML</h2>
<ol>
    <li>在「輸入」窗格中輸入或貼上 Markdown，或點選「開啟檔案」。</li>
    <li>在「預覽」中檢查結果。</li>
    <li>複製 HTML 或下載。</li>
</ol>

<h2>Markdown 速查表</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>需要反向轉換嗎？請使用 <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML 轉 Markdown 轉換器</a>。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
