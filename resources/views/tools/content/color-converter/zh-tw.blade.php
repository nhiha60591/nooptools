{{-- color-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在 HEX、RGB、HSL 和 OKLCH 之間轉換顏色</h2>
<p>貼上任何常見 CSS 格式的顏色，即可取得其他所有格式，並可透過色票確認結果。當設計檔、品牌指南和你的 CSS 使用不同格式時特別實用。</p>

<h2>這個顏色轉換器能做什麼？</h2>
<ul>
    <li>輸入 HEX（<code>#3b82f6</code>、<code>#38f</code>）、RGB、HSL 或 OKLCH。</li>
    <li>保留透明度：含 alpha 的顏色，例如 <code>#3b82f680</code>，在每種格式中都會保留透明度。</li>
    <li>將結果複製為現代 CSS 顏色語法。</li>
</ul>

<h2>如何轉換顏色</h2>
<ol>
    <li>將顏色貼到「輸入」面板。</li>
    <li>確認色票，然後從「輸出」面板複製你需要的格式。</li>
</ol>

<h2>我該使用哪種顏色格式？</h2>
<table>
    <thead><tr><th>格式</th><th>適用情境</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>最簡短的格式，所有環境都支援</td></tr>
        <tr><td>RGB</td><td>直接處理紅、綠、藍色版通道</td></tr>
        <tr><td>HSL</td><td>手動調整顏色的亮度、暗度或飽和度</td></tr>
        <tr><td>OKLCH</td><td>製作調色盤，讓等距的亮度階梯在視覺上也相等</td></tr>
    </tbody>
</table>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
