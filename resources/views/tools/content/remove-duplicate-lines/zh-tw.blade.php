{{-- remove-duplicate-lines page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>幾秒鐘就能清理任何清單</h2>
<p>貼上電子郵件、關鍵字、姓名或記錄檔的行，每一行只會保留一次，順序也不會改變。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

<h2>該使用哪些選項？</h2>
<ul>
    <li><strong>忽略大小寫</strong>會將 Anna 和 ANNA 視為相同的行。</li>
    <li><strong>修剪行</strong>會移除行首和行尾的空格，這些空格常常讓複製來的清單中的重複項目不易被發現。</li>
    <li><strong>移除空白行</strong>也會刪除空白行，否則空白行會保留。</li>
</ul>
