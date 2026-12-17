{{-- jwt-decoder page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JWT-ni deşifrə edin</h2>
<p>JWT nöqtələrlə ayrılmış üç Base64URL hissəsindən ibarətdir: başlıq, iddiaları olan yük və imza. Tokeni yapışdırın, başlığını və yükünü formatlaşdırılmış JSON kimi oxuyun və onun nə vaxt bitdiyini yoxlayın.</p>

<h2>Bu JWT deşifrəedici ilə nə edə bilərsiniz?</h2>
<ul>
    <li>Başlığı (alqoritm və token növü) və yükü formatlaşdırılmış JSON kimi oxuyun.</li>
    <li>Yaradılma vaxtını, bundan əvvəl olmama vaxtını və bitmə vaxtını oxunaqlı tarixlər kimi görün, həmçinin müddətinin bitdiyi və ya hələ etibarlı olduğu statusunu aydın görün.</li>
    <li>Bütün <code>Authorization</code> başlığını yapışdırın: <code>Bearer</code> prefiksi sizin üçün avtomatik silinir.</li>
</ul>

<h2>JWT-ni necə deşifrə etmək olar</h2>
<ol>
    <li>Tokeni Giriş bölməsinə yapışdırın və ya Nümunə düyməsini basın.</li>
    <li>Çıxış bölməsində başlığı, yükü və vaxt iddialarını oxuyun.</li>
</ol>

<h2>Ümumi JWT iddiaları</h2>
<table>
    <thead><tr><th>İddia</th><th>Mənası</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subyekt: token kimə aiddir, adətən istifadəçi ID-si</td></tr>
        <tr><td><code>iss</code></td><td>Emitent: tokeni kim yaradıb</td></tr>
        <tr><td><code>aud</code></td><td>Auditoriya: token kimin üçün nəzərdə tutulub</td></tr>
        <tr><td><code>iat</code></td><td>Yaradılma vaxtı: token nə vaxt yaradılıb</td></tr>
        <tr><td><code>nbf</code></td><td>Bundan əvvəl deyil: token bu vaxtdan əvvəl etibarlı deyil</td></tr>
        <tr><td><code>exp</code></td><td>Bitmə vaxtı: token bu vaxtdan sonra etibarlı deyil</td></tr>
    </tbody>
</table>
