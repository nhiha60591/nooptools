{{-- text-diff page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>İki metin arasında nelerin değiştiğini bulun</h2>
<p>Bir sözleşmenin, makalenin, listenin veya kod parçasının iki sürümünü karşılaştırın. Eklenen ve silinen satırlar renklendirilir, değişen kelimeler ise öne çıkarılır.</p>

<h2>İki metin nasıl karşılaştırılır</h2>
<ol>
    <li>İlk sürümü <strong>Orijinal metin</strong> alanına yapıştırın.</li>
    <li>İkinci sürümü <strong>Değiştirilmiş metin</strong> alanına yapıştırın.</li>
    <li>Küçük farkları gizlemek için <strong>Büyük/küçük harfi yoksay</strong> veya <strong>Boşlukları yoksay</strong> seçeneğini açın.</li>
    <li>Sonucu okuyun veya .diff dosyası olarak indirin.</li>
</ol>

<h2>Sonuç nasıl okunur</h2>
<table>
    <thead>
        <tr><th>İşaret</th><th>Anlamı</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>Satır yalnızca orijinal metinde var</td></tr>
        <tr><td><code>+</code></td><td>Satır yalnızca değiştirilmiş metinde var</td></tr>
        <tr><td>İşaret yok</td><td>Satır her iki metinde de var</td></tr>
    </tbody>
</table>
<p>Düzenlenen bir satır iki kez görünür: bir kez silinmiş, bir kez de eklenmiş olarak. Soldaki numaralar, satırın her bir metindeki satır numarasıdır.</p>
