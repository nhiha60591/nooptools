{{-- toml-validator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>驗證 TOML 設定檔</h2>
<p>TOML 是 Cargo、pyproject.toml、Hugo 等許多工具使用的設定格式。少了一個引號或出現重複的鍵，就可能讓建置失敗。把檔案貼到這裡，就能快速找出問題。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>依據 TOML 1.0 檢查語法。</li>
    <li>標示第一個錯誤的確切行與欄。</li>
    <li>找出重複的鍵、錯誤的日期，以及未關閉的字串或陣列。</li>
    <li>檔案有效時，顯示表格與鍵的數量。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>將 TOML 貼到輸入區，或開啟 <code>.toml</code> 檔案。</li>
    <li>查看結果：有效，或顯示錯誤及其行與欄。</li>
    <li>修正該行，然後重新檢查。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
