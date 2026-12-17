{{-- json-to-jsonl page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON ile JSON Lines arasında dönüştürme</h2>
<p>BigQuery ve Elasticsearch'ten OpenAI ince ayarına kadar birçok araç, her satırda bir JSON kaydı bekliyor. Bir JSON dizisini JSONL'ye çevirin ya da JSONL'yi tekrar okunabilir bir diziye dönüştürün.</p>

<h2>Bu araçla neler yapabilirsiniz?</h2>
<ul>
    <li>Bir JSON dizisini, her satırda bir sıkıştırılmış nesne olacak şekilde JSONL'ye dönüştürün.</li>
    <li>JSONL'yi tekrar düzgün biçimlendirilmiş bir JSON dizisine çevirin.</li>
    <li>JSONL dosyasında geçersiz JSON içeren tam satırı bulun.</li>
    <li>Sonucu <code>.jsonl</code> ya da <code>.json</code> olarak indirin.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>Giriş bölmesine bir JSON dizisi ya da JSONL yapıştırın.</li>
    <li>Dönüştürme yönünü seçin ya da Değiştir düğmesine basın.</li>
    <li>Sonucu kopyalayın veya indirin.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
