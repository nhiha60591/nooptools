{{-- case-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在不同命名格式之間轉換文字</h2>
<p>幾秒鐘就能重新命名變數、欄位和鍵值。每行貼上一個名稱，即可全部轉換為 camelCase、snake_case、kebab-case 或其他格式。即使是 <code>getUserByID</code> 或 <code>HTTP response</code> 這類混合輸入，轉換器也能正確切分單字。</p>

<h2>這個大小寫轉換器能做什麼？</h2>
<ul>
    <li>轉換為 camelCase、PascalCase、snake_case、kebab-case、CONSTANT_CASE、Title Case、Sentence case、小寫或大寫。</li>
    <li>一次轉換整份清單：每一行會分別轉換。</li>
    <li>支援任何語言，包括帶有重音符號的字母。</li>
</ul>

<h2>如何轉換大小寫</h2>
<ol>
    <li>將文字貼到「輸入」區，每行一個名稱。</li>
    <li>選擇要使用的格式。</li>
    <li>複製結果。</li>
</ol>

<h2>命名格式一覽</h2>
<table>
    <thead><tr><th>格式</th><th>範例</th><th>常見於</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript 與 Java 變數</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>類別與元件名稱</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python、Ruby 與資料庫欄位</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>網址、CSS 類別與檔案名稱</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>常數與環境變數</td></tr>
    </tbody>
</table>

<h2>範例</h2>
<x-tool-example :tool="$tool" />
