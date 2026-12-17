{{-- hash-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>MD5, SHA-1, SHA-256 ve SHA-512 hash'lerini üretin</h2>
<p>Hash fonksiyonu, herhangi bir metni sabit uzunluklu bir parmak izine dönüştürür. Aynı girdi her zaman aynı hash'i verir; tek bir harfin değişmesi bile tamamen farklı bir hash üretir. Hash'leri dosya ve metinleri karşılaştırmak, indirmeleri doğrulamak veya önbellek anahtarları oluşturmak için kullanın.</p>

<h2>Bu hash üreticiyle neler yapabilirsiniz?</h2>
<ul>
    <li>Metninizin MD5, SHA-1, SHA-256, SHA-384 ve SHA-512 değerlerini tek seferde alın.</li>
    <li>Her dildeki metni ve emojileri hash'leyin: çoğu programlama dilinde olduğu gibi metin önce UTF-8 olarak kodlanır.</li>
    <li>Hash'leri küçük harfli veya büyük harfli onaltılık (hexadecimal) biçimde gösterin.</li>
</ul>

<h2>Hash nasıl üretilir?</h2>
<ol>
    <li>Metninizi Girdi bölmesine yapıştırın veya Dosya aç düğmesine tıklayın.</li>
    <li>İhtiyacınız olan hash'i Çıktı bölmesinden kopyalayın.</li>
</ol>

<h2>Hangi hash'i kullanmalıyım?</h2>
<p>Güvenlikle ilgili her iş için SHA-256 veya daha güçlü bir hash kullanın. MD5 ve SHA-1 güvenlik amaçlı olarak kırılmıştır, ancak hızlı sağlama değerleri (checksum) olarak hâlâ kullanılabilirler. Parolaları saklamak için bu hash'lerin hiçbirini tek başına kullanmayın: bcrypt veya Argon2 gibi yavaş çalışan bir parola hash algoritması kullanın.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
