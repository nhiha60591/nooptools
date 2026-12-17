{{-- number-base-converter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Onaltılık, ondalık, ikilik ve sekizlik arasında dönüştürün</h2>
<p>Herhangi bir tabanda bir sayı yazın ve dördünü birden görün. Renk kodları, bit bayrakları, bellek adresleri ve dosya izinleri için kullanışlıdır.</p>

<h2>Bu dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>Onaltılıktan ondalığa, ondalıktan onaltılığa, ikilikten ondalığa ve daha fazlasını tek adımda dönüştürün.</li>
    <li><code>0x</code>, <code>0b</code> ve <code>0o</code> gibi önekleri kullanın ya da giriş tabanını kendiniz seçin.</li>
    <li>Her satıra bir tane olmak üzere birçok sayıyı aynı anda dönüştürün.</li>
    <li>Çok büyük ve negatif sayılarla, basamak kaybetmeden çalışın.</li>
    <li>İkilik sayıları kolayca okuyun: dörder bitlik bloklar halinde gruplanır.</li>
</ul>

<h2>Bir sayı nasıl dönüştürülür</h2>
<ol>
    <li>Sayıları Giriş bölmesine her satırda bir tane olacak şekilde yazın veya yapıştırın.</li>
    <li>Kaynak tabanı Otomatik algılama olarak bırakın ya da yazdığınız tabanı seçin.</li>
    <li>İhtiyacınız olan taban için sonucu kopyalayın.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
