{{-- uuid-generator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUID və ULID generasiyası</h2>
<p>Verilənlər bazası sətirləri, API resursları, fayllar və test məlumatları üçün unikal ID-lər yaradın. Bir dəfəyə 500-ə qədər ID yaradın və hər sətirdə bir ID olmaqla siyahı şəklində kopyalayın.</p>

<h2>Bu generatorla nə edə bilərsiniz?</h2>
<ul>
    <li>Təsadüfi UUID v4, vaxta görə sıralanan UUID v7 və ya ULID dəyərləri yaradın.</li>
    <li>Bir dəfəyə 1-dən 500-ə qədər ID yaradın, kiçik və ya böyük hərflərlə.</li>
    <li>ID-ləri brauzerinizin təhlükəsiz təsadüfi ədəd generatorundan alın.</li>
</ul>

<h2>UUID necə yaradılır</h2>
<ol>
    <li>Növü və lazım olan ID sayını seçin.</li>
    <li>Yeni dəst üçün Generate düyməsini klikləyin.</li>
    <li>Siyahını kopyalayın və ya mətn faylı kimi yükləyin.</li>
</ol>

<h2>UUID v4, UUID v7 yoxsa ULID?</h2>
<table>
    <thead><tr><th>Növ</th><th>Nümunə</th><th>Ən uyğun istifadə</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Sıranın vacib olmadığı ümumi istifadə</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Verilənlər bazasının əsas açarları: yeni ID-lər köhnələrdən sonra sıralanır, bu da indeksləri sürətli saxlayır</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Qısa, sıralana bilən, oxunaqlı və URL-lərdə istifadəsi asan ID-lər</td></tr>
    </tbody>
</table>
