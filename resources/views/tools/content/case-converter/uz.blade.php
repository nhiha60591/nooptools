{{-- case-converter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Matnni naming case'lariga aylantirish</h2>
<p>O'zgaruvchilar, ustunlar va kalitlarni soniyalar ichida qayta nomlang. Har bir nomni alohida qatorga joylashtiring va hammasini camelCase, snake_case, kebab-case yoki boshqa case'ga aylantiring. Konvertor <code>getUserByID</code> yoki <code>HTTP response</code> kabi aralash kiritmalarda ham so'zlarni to'g'ri ajratadi.</p>

<h2>Bu case konvertori bilan nima qilish mumkin?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase yoki UPPERCASE'ga aylantirish.</li>
    <li>Butun ro'yxatni bir vaqtda aylantirish: har bir qator alohida aylantiriladi.</li>
    <li>Urg'uli harflar bilan birga istalgan tildan foydalanish.</li>
</ul>

<h2>Case'ni qanday aylantirish</h2>
<ol>
    <li>Matningizni Kiritish oynasiga joylashtiring, har bir nomni alohida qatorga yozing.</li>
    <li>Case'ni tanlang.</li>
    <li>Natijani nusxalang.</li>
</ol>

<h2>Naming case'lari qisqacha</h2>
<table>
    <thead><tr><th>Case</th><th>Misol</th><th>Qayerda ishlatiladi</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript va Java o'zgaruvchilari</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Klass va komponent nomlari</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby va ma'lumotlar bazasi ustunlari</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL'lar, CSS klasslari va fayl nomlari</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Konstantalar va muhit o'zgaruvchilari</td></tr>
    </tbody>
</table>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
