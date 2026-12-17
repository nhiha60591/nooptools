{{-- binary-to-text page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>İkili ve ASCII kodlarını metne dönüştürün</h2>
<p>Bilgisayarlar metni sayılar olarak saklar. Bu araç bu sayıları yeniden okunabilir metne çevirir ya da metni bulmacalar, dersler ve hata ayıklama için ikili, onaltılık, sekizlik veya ondalık kodlara dönüştürür.</p>

<h2>Bu dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li><code>01001000 01101001</code> gibi ikili kodları metne çevirin.</li>
    <li><code>72 101 108 108 111</code> gibi ASCII kodlarını kelimelere dönüştürün.</li>
    <li>Metni ikili, onaltılık, sekizlik veya ondalık biçimde kodlayın.</li>
    <li>Baytları boşlukla, virgülle ya da hiç ayırıcı olmadan yapıştırın.</li>
    <li>Her dili ve emojiyi kullanın: baytlar UTF-8 olarak okunur.</li>
</ul>

<h2>İkiliden metne nasıl dönüştürülür</h2>
<ol>
    <li>Kodları Girdi bölmesine yapıştırın.</li>
    <li>Biçimi seçin: İkili, Onaltılık, Ondalık veya Sekizlik.</li>
    <li>Metni tekrar kodlara çevirmek için Değiştir'i kullanın.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
