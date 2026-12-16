{{-- case-converter page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>命名規則（ケース）の変換</h2>
<p>変数名、列名、キー名を数秒で書き換えられます。1行に1つずつ名前を貼り付けると、すべてをcamelCase、snake_case、kebab-caseなどに変換します。<code>getUserByID</code>や<code>HTTP response</code>のような混在した入力でも、単語を正しく区切ります。</p>

<h2>このケース変換ツールでできること</h2>
<ul>
    <li>camelCase、PascalCase、snake_case、kebab-case、CONSTANT_CASE、Title Case、文頭のみ大文字、小文字、大文字に変換できます。</li>
    <li>リストをまとめて変換できます。各行は個別に変換されます。</li>
    <li>アクセント付きの文字を含め、どの言語にも使えます。</li>
</ul>

<h2>ケースを変換する方法</h2>
<ol>
    <li>入力欄にテキストを1行に1つずつ貼り付けます。</li>
    <li>ケースを選びます。</li>
    <li>結果をコピーします。</li>
</ol>

<h2>命名規則の一覧</h2>
<table>
    <thead><tr><th>ケース</th><th>例</th><th>よく使われる場所</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScriptやJavaの変数</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>クラス名やコンポーネント名</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python、Ruby、データベースの列</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL、CSSクラス、ファイル名</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>定数や環境変数</td></tr>
    </tbody>
</table>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
