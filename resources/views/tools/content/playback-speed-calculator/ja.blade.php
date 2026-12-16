{{-- playback-speed-calculator page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>倍速再生での視聴時間を計算</h2>
<p>講座、講義、ポッドキャストは1.5倍や2倍で視聴されることがよくあります。実際にかかる時間と短縮できる時間を確認できます。</p>

<h2>できること</h2>
<ul>
    <li><code>1:23:45</code>、<code>45:10</code>、秒数、<code>1h 20m</code> の形式で入力できます。</li>
    <li>0.5倍から3倍まで速度を選べます。</li>
    <li>新しい再生時間と、短縮・延長される時間を表示します。</li>
    <li>複数の時間をまとめて計算できます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>時間を1行に1つずつ入力します。</li>
    <li>再生速度を選びます。</li>
    <li>新しい再生時間を確認します。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
