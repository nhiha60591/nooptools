{{-- javascript-validator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>檢查 JavaScript 語法</h2>
<p>一個遺漏的括號或逗號，就可能讓整個頁面壞掉。貼上腳本、工單中的程式片段，或以 JavaScript 撰寫的設定檔，即可看到語法出錯的確切位置。</p>

<h2>您可以用它做什麼？</h2>
<ul>
    <li>檢查現代 JavaScript，包括類別、async/await、可選鏈結（optional chaining）和模組。</li>
    <li>自動偵測模組（import/export），或自行選擇「模組」或「腳本」。</li>
    <li>查看行、欄，以及指向錯誤位置的標示。</li>
    <li>安全無虞：程式碼只會被解析，絕不會執行。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>將 JavaScript 貼入「輸入」窗格，或開啟 <code>.js</code> 檔案。</li>
    <li>將來源類型保持在「自動」，或選擇「模組」或「腳本」。</li>
    <li>修正回報的行，然後重新檢查。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
