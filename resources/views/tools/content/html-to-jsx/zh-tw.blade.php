{{-- html-to-jsx page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將 HTML 轉換為 React 用的 JSX</h2>
<p>從範本、設計工具或舊頁面複製標記到 React 元件時，往往得手動修正數十個屬性。把 HTML 貼到這裡，就能取得可直接放進元件的 JSX。</p>

<h2>可以做什麼？</h2>
<ul>
    <li>重新命名屬性：<code>class</code> 改為 <code>className</code>、<code>for</code> 改為 <code>htmlFor</code>、<code>tabindex</code> 改為 <code>tabIndex</code> 等。</li>
    <li>將行內樣式轉換為 style 物件。</li>
    <li>為 <code>&lt;img /&gt;</code>、<code>&lt;input /&gt;</code> 等空元素加上自閉合標籤。</li>
    <li>將多個根元素包進 fragment，或包進完整的元件。</li>
</ul>

<h2>使用方式</h2>
<ol>
    <li>將 HTML 貼到「輸入」面板。</li>
    <li>若想直接取得完整元件，請開啟「包進元件」。</li>
    <li>將 JSX 複製到你的專案中。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
