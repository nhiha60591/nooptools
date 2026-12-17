{{-- xml-viewer page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>以樹狀結構瀏覽 XML</h2>
<p>像是 Feed、SOAP 回應和設定檔等大型 XML 檔案，直接以文字閱讀很吃力。將內容貼到這裡，即可以樹狀結構瀏覽元素、搜尋任何標籤、屬性或值，並複製節點的路徑。</p>

<h2>這個 XML 檢視器能做什麼？</h2>
<ul>
    <li>展開或收合元素，也能一次展開或收合全部。</li>
    <li>以 <code>@name</code> 鍵顯示屬性，並與子元素並列。</li>
    <li>搜尋標籤、屬性和文字。符合的結果會被醒目標示並展開顯示。</li>
    <li>點選節點即可複製其路徑，例如 <code>$.catalog.book[0].title</code>。</li>
    <li>複製或下載排版整齊的 XML。錯誤會顯示行號和欄號。</li>
</ul>

<h2>如何檢視 XML</h2>
<ol>
    <li>將 XML 貼到輸入區，或點選開啟檔案。</li>
    <li>瀏覽右側的樹狀結構，展開需要的節點。</li>
    <li>搜尋標籤或值，或點選某一列以查看其路徑。</li>
    <li>複製或下載格式化後的 XML。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
