{{-- vietqr-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR kodla banka havalesi ile ödeme alın</h2>
<p>VietQR, Vietnam'daki banka havaleleri için NAPAS tarafından yönetilen ulusal QR standardıdır. Ödemeyi yapan kişi kodunuzu bankacılık uygulamasında okutur, bankanızın, hesabınızın ve adınızın otomatik doldurulduğunu görür ve havaleyi onaylar. Yazım hatası olmaz ve QR kodu için herhangi bir ücret alınmaz.</p>
<p>Bu araç, VietQR kodlarını tarayıcınızda oluşturur. Hesap numaranız ve tutarlar hiçbir zaman sunucularımıza gönderilmez; kodların süresi de dolmaz.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li><strong>Banka</strong> alanından bankanızı seçin ve <strong>Hesap numarası</strong> alanına hesap numaranızı girin.</li>
    <li><strong>Tür</strong> alanından seçim yapın: tutarı ödeyen kişinin girmesi için <strong>Statik</strong>, tutarı koda eklemek için <strong>Dinamik</strong>.</li>
    <li>Dinamik kod için <strong>Tutar (VND)</strong> alanına tutarı girin.</li>
    <li>İsterseniz sipariş veya fatura numarası gibi bir <strong>İşlem kimliği</strong> ve bir <strong>Havale açıklaması</strong> ekleyin.</li>
    <li><strong>Noktalar</strong> ve <strong>Köşeler</strong> stilini, <strong>Rengi</strong> ve görsel <strong>Biçimini</strong> seçin.</li>
    <li><strong>İndir</strong>'e tıklayın, ardından kodu paylaşmadan önce kendi bankacılık uygulamanızla okutarak bilgileri kontrol edin.</li>
</ol>

<h2>Statik mi, dinamik mi?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>İçerik</td><td>Banka ve hesap numarası</td><td>Banka, hesap numarası ve tutar</td></tr>
        <tr><td>Tutar</td><td>Ödeyen kişi yazar</td><td>Ödeyen kişi için otomatik doldurulur</td></tr>
        <tr><td>En uygun kullanım</td><td>Dükkân tezgâhındaki bir tabela, bir stant veya bir bahşiş kutusu</td><td>Faturalar, online siparişler, kira ve ortak giderler</td></tr>
        <tr><td>Tekrar kullanım</td><td>Bir kez yazdırın, her ödemede kullanın</td><td>Her tutar için yeni bir kod oluşturun</td></tr>
    </tbody>
</table>
<p>Her iki türde de işlem kimliği ve havale açıklaması eklenebilir. İşlem kimliği açıklamanın başına eklenir; böylece banka hesap özetinizde görünür ve her ödemeyi siparişiyle eşleştirebilirsiniz.</p>

<h2>VietQR kodunun içinde ne var?</h2>
<p>Kod, dünya genelinde bankaların kullandığı EMVCo biçiminde metin içerir ve şu alanlardan oluşur:</p>
<ul>
    <li>VietQR şema kimliği ve bankanın 6 haneli banka kimlik numarası (BIN); örneğin Vietcombank için <code>970436</code>.</li>
    <li>Hesap numaranız ve bir hesaba havale için hizmet kodu.</li>
    <li>Para birimi (Vietnam dongu) ve ülke (Vietnam).</li>
    <li>Dinamik kod için tutar.</li>
    <li>Eklerseniz, referans alanında işlem kimliği ve havale açıklaması.</li>
    <li>Bankacılık uygulamalarının kodun hasar görüp görmediğini veya değiştirilip değiştirilmediğini anlayabilmesi için bir sağlama toplamı.</li>
</ul>

<h2>İpuçları</h2>
<ul>
    <li>Yeni bir kodu önce kendi bankacılık uygulamanızla okutun ve gösterilen hesap adını kontrol edin.</li>
    <li>Kart numaranızı değil, bankacılık uygulamanızdaki hesap numarasını kullanın.</li>
    <li>Havale açıklamalarını kısa tutun ve aksan işaretleri kullanmayın. Aksanlı harfler otomatik olarak kaldırılır.</li>
    <li>Tezgâh için statik kod yazdırırken genişliğini en az 3 cm yapın; kod düz ve temiz kalsın.</li>
</ul>
