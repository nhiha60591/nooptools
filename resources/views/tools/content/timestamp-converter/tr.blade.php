{{-- timestamp-converter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix zaman damgalarını ve tarihleri dönüştürün</h2>
<p>Unix zaman damgası, 1 Ocak 1970 00:00 UTC'den itibaren geçen saniyeleri sayar. Günlükler, veritabanları ve API'ler bunu kullanır; çünkü kısadır ve bir saat dilimi bilgisi içermez. Bu araç bir zaman damgasını okunabilir bir tarihe, bir tarihi de tekrar zaman damgasına çevirir.</p>

<h2>Bu dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>Unix saniyesi, Unix milisaniye veya <code>2026-01-31T09:00:00Z</code> gibi bir tarih yapıştırın.</li>
    <li>Zamanı saniye, milisaniye, ISO 8601, UTC ve kendi saat diliminizde aynı anda görün.</li>
    <li>Bu anın ne kadar önce ya da ne kadar sonra olduğunu görün.</li>
</ul>

<h2>Zaman damgası nasıl dönüştürülür</h2>
<ol>
    <li>Girdi bölmesine bir zaman damgası veya tarih yapıştırın. Denemek için Örnek'e tıklayın.</li>
    <li>Çıktı bölmesindeki her biçimi okuyun ve ihtiyacınız olanı kopyalayın.</li>
</ol>

<h2>Zaman damgası biçimleri</h2>
<table>
    <thead><tr><th>Biçim</th><th>Örnek</th><th>Kullanan</th></tr></thead>
    <tbody>
        <tr><td>Unix saniyesi (10 basamak)</td><td><code>1767225600</code></td><td>Çoğu veritabanı, PHP, Python, JWT</td></tr>
        <tr><td>Unix milisaniye (13 basamak)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API'leri</td></tr>
    </tbody>
</table>
