{{-- uuid-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUID ve ULID üretme</h2>
<p>Veritabanı satırları, API kaynakları, dosyalar ve test verileri için benzersiz kimlikler oluşturun. Tek seferde en fazla 500 tane üretin ve her satırda bir tane olacak şekilde liste halinde kopyalayın.</p>

<h2>Bu üreteçle neler yapabilirsiniz?</h2>
<ul>
    <li>Rastgele UUID v4, zaman sıralı UUID v7 veya ULID değerleri üretin.</li>
    <li>Tek seferde 1 ile 500 arasında kimlik oluşturun; küçük harf veya büyük harf olarak seçin.</li>
    <li>Kimlikleri tarayıcınızın güvenli rastgele sayı üretecinden alın.</li>
</ul>

<h2>UUID nasıl üretilir</h2>
<ol>
    <li>Türü ve ihtiyacınız olan adedi seçin.</li>
    <li>Yeni bir grup için Üret düğmesine tıklayın.</li>
    <li>Listeyi kopyalayın veya metin dosyası olarak indirin.</li>
</ol>

<h2>UUID v4, UUID v7 mi yoksa ULID mi?</h2>
<table>
    <thead><tr><th>Tür</th><th>Örnek</th><th>En uygun kullanım</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Sıranın önemli olmadığı genel kullanım</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Veritabanı birincil anahtarları: yeni kimlikler eskilerin arkasına sıralanır, bu da indekslerin hızlı kalmasını sağlar</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Okunması kolay, sıralanabilir ve URL'lerde kullanımı pratik kısa kimlikler</td></tr>
    </tbody>
</table>
