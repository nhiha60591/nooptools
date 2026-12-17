{{-- json-formatter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON'u biçimlendirin, doğrulayın ve küçültün</h2>
<p>Bir API yanıtından, bir günlük satırından ya da bir yapılandırma dosyasından JSON yapıştırın; okunması kolay, girintili hâliyle geri alın. Biçimlendirici ayrıca JSON'un geçerli olup olmadığını denetler ve sorunun nerede olduğunu gösterir.</p>

<h2>Bu JSON biçimlendiricisiyle neler yapabilirsiniz?</h2>
<ul>
    <li>JSON'u 2 boşluk, 4 boşluk ya da sekmeyle girintileyerek biçimlendirin.</li>
    <li>İstek ve depolama alanından tasarruf etmek için JSON'u tek satıra küçültün.</li>
    <li>Nesne anahtarlarını alfabetik olarak sıralayın; bu, iki belgeyi karşılaştırmayı kolaylaştırır.</li>
    <li>Sözdizimi hatalarını hızla bulun: hata mesajı sorunun satırını ve sütununu verir.</li>
    <li>Bilgisayarınızdaki bir <code>.json</code> dosyasını açın ve sonucu indirin.</li>
</ul>

<h2>JSON nasıl biçimlendirilir</h2>
<ol>
    <li>JSON'unuzu Girdi bölmesine yapıştırın ya da Dosya aç'a tıklayın.</li>
    <li>Biçimlendir ya da Küçült seçeneğini ve istediğiniz girinti boyutunu seçin.</li>
    <li>Anahtarların alfabetik sırada olmasını istiyorsanız Anahtarları sırala seçeneğini açın.</li>
    <li>Sonucu kopyalayın ya da bir <code>.json</code> dosyası olarak indirin.</li>
</ol>

<h2>Sık görülen JSON hataları</h2>
<table>
    <thead><tr><th>Hata</th><th>Çözüm</th></tr></thead>
    <tbody>
        <tr><td>Sondaki virgül: <code>[1, 2,]</code></td><td>Son öğeden sonraki virgülü kaldırın.</td></tr>
        <tr><td>Tek tırnak: <code>{'a': 1}</code></td><td>Anahtarlar ve metinler için çift tırnak kullanın.</td></tr>
        <tr><td>Tırnaksız anahtarlar: <code>{a: 1}</code></td><td>Her anahtarı çift tırnak içine alın.</td></tr>
        <tr><td>Yorumlar: <code>// not</code></td><td>Bunları kaldırın. JSON yorumlara izin vermez.</td></tr>
    </tbody>
</table>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
