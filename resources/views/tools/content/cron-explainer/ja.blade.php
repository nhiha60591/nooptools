{{-- cron-explainer page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>cron のスケジュールをひと目で読み解く</h2>
<p>crontab の行を、コマンド付きでもなしでも貼り付けてください。各フィールドの意味と、次回の5回分の実行時刻を確認できます。複数の行を追加すれば、いくつかのスケジュールをまとめてチェックできます。</p>

<h2>よく使われるスケジュール</h2>
<table>
    <thead>
        <tr><th>スケジュール</th><th>実行タイミング</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>5分ごと</td></tr>
        <tr><td><code>0 * * * *</code></td><td>毎時0分ちょうど</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>月曜から金曜の8:30</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>毎月1日の0時</td></tr>
        <tr><td><code>@weekly</code></td><td>毎週日曜日の0時</td></tr>
    </tbody>
</table>

<h2>サーバーのタイムゾーンを確認する</h2>
<p>ここに表示される実行時刻は、お使いのタイムゾーンに基づいています。cron はサーバーのタイムゾーン(多くは UTC)で動作するため、ジョブが実行される時刻はお使いの環境とは異なる場合があります。</p>
