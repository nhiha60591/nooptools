{{-- roman-numeral-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>羅馬數字轉換</h2>
<p>讀懂建築物上的年份或電影片尾的製作年份，或是設計一個紀念重要日期的刺青。這個轉換器可以雙向轉換，也能處理完整的日期。</p>

<h2>它能做什麼？</h2>
<ul>
    <li>將 1 到 3999 的數字轉換為羅馬數字。</li>
    <li>將羅馬數字轉換回數字，並拒絕 IIII 這類不合規則的寫法。</li>
    <li>逐段轉換日期：<code>07.04.1776</code> 會變成 <code>VII.IV.MDCCLXXVI</code>。</li>
    <li>一次轉換多行內容。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>在每一行輸入數字、羅馬數字或日期。</li>
    <li>在旁邊閱讀轉換結果。</li>
    <li>複製結果。如果要做刺青，請再次確認你想要的日期順序。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
