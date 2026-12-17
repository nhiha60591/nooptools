{{-- sql-formatter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL sorgularını biçimlendirin</h2>
<p>Kodunuzdan, bir ORM günlüğünden ya da yavaş sorgu raporundan uzun, tek satırlık bir sorguyu yapıştırın; her yan cümleyi ayrı bir satırda gösteren temiz bir SQL elde edin. Okunabilir SQL'i incelemek, hata ayıklamak ve bir çekme isteğine (pull request) eklemek çok daha kolaydır.</p>

<h2>Bu SQL biçimlendiriciyle neler yapabilirsiniz?</h2>
<ul>
    <li>Standart SQL, MySQL, PostgreSQL, SQLite, SQL Server veya Oracle PL/SQL için biçimlendirin.</li>
    <li>Anahtar sözcükleri BÜYÜK veya küçük harflerle yazın ya da yazıldığı gibi bırakın.</li>
    <li>2 boşluk, 4 boşluk veya sekmeyle girintileyin.</li>
    <li>Noktalı virgülle ayrılmış birden fazla deyimi aynı anda biçimlendirin.</li>
</ul>

<h2>SQL nasıl biçimlendirilir</h2>
<ol>
    <li>SQL'inizi Girdi bölmesine yapıştırın ya da bir <code>.sql</code> dosyası yüklemek için Dosya aç'a tıklayın.</li>
    <li>Veritabanınızın kullandığı lehçeyi, anahtar sözcük harf durumunu ve girintiyi seçin.</li>
    <li>Sonucu kopyalayın ya da bir <code>.sql</code> dosyası olarak indirin.</li>
</ol>

<h2>Bilmeniz iyi olacak noktalar</h2>
<p>Biçimlendirici yalnızca boşlukları ve anahtar sözcüklerin harf durumunu değiştirir. Sorgunuzu çalıştırmaz ve hiçbir veritabanına bağlanmaz; bu nedenle tabloların ya da sütunların var olup olmadığını bilemez.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
