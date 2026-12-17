{{-- case-converter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Adların hal formalarını çevirin</h2>
<p>Dəyişənləri, sütunları və açarları bir neçə saniyədə yenidən adlandırın. Hər sətirə bir ad yazın və hamısını camelCase, snake_case, kebab-case və ya başqa hala çevirin. Çevirici <code>getUserByID</code> və ya <code>HTTP response</code> kimi qarışıq girişlərdə də sözləri düzgün ayırır.</p>

<h2>Bu hal çeviricisi ilə nə edə bilərsiniz?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, kiçik hərflər və ya BÖYÜK HƏRFLƏR formatına çevirin.</li>
    <li>Bütün siyahını bir dəfəyə çevirin: hər sətir ayrıca çevrilir.</li>
    <li>Vergüllü hərflər daxil olmaqla istənilən dildən istifadə edin.</li>
</ul>

<h2>Halı necə çevirmək olar</h2>
<ol>
    <li>Mətni Giriş bölməsinə yapışdırın, hər sətirdə bir ad olsun.</li>
    <li>Halı seçin.</li>
    <li>Nəticəni kopyalayın.</li>
</ol>

<h2>Adlandırma hallarına ümumi baxış</h2>
<table>
    <thead><tr><th>Hal</th><th>Nümunə</th><th>Tez-tez işlənir</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript və Java dəyişənləri</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Sinif və komponent adları</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby və verilənlər bazası sütunları</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL-lər, CSS sinifləri və fayl adları</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Sabitlər və mühit dəyişənləri</td></tr>
    </tbody>
</table>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />
