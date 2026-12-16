{{-- jwt-decoder page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Tokenのデコード</h2>
<p>JWTは、ドットで区切られた3つのBase64URL部分（ヘッダー、クレームを含むペイロード、署名）でできています。トークンを貼り付けると、ヘッダーとペイロードを整形されたJSONで表示し、有効期限も確認できます。</p>

<h2>このJWTデコーダーでできること</h2>
<ul>
    <li>ヘッダー（アルゴリズムとトークンの種類）とペイロードを、整形されたJSONで読めます。</li>
    <li>発行日時、有効開始日時、有効期限を読みやすい日付で表示し、期限切れか有効かをはっきり示します。</li>
    <li><code>Authorization</code>ヘッダーをそのまま貼り付けても、<code>Bearer</code>の部分は自動で取り除かれます。</li>
</ul>

<h2>JWTをデコードする方法</h2>
<ol>
    <li>入力欄にトークンを貼り付けるか、「サンプル」をクリックします。</li>
    <li>出力欄で、ヘッダー、ペイロード、日時のクレームを確認します。</li>
</ol>

<h2>よく使われるJWTのクレーム</h2>
<table>
    <thead><tr><th>クレーム</th><th>意味</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>サブジェクト：トークンの対象。通常はユーザーID</td></tr>
        <tr><td><code>iss</code></td><td>発行者：トークンを作成した主体</td></tr>
        <tr><td><code>aud</code></td><td>オーディエンス：トークンの受け手</td></tr>
        <tr><td><code>iat</code></td><td>発行日時：トークンが作成された時刻</td></tr>
        <tr><td><code>nbf</code></td><td>有効開始日時：この時刻より前は無効</td></tr>
        <tr><td><code>exp</code></td><td>有効期限：この時刻より後は無効</td></tr>
    </tbody>
</table>
