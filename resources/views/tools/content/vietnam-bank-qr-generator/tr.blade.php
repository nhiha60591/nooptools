{{-- vietnam-bank-qr-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR kodla banka havalesi yoluyla ödeme alın</h2>
<p>VietQR, Vietnam'da banka havaleleri için NAPAS tarafından yönetilen ulusal QR standardıdır. Ödemeyi yapan kişi kodunuzu bankacılık uygulamasında tarar, bankanızın, hesabınızın ve adınızın otomatik doldurulduğunu görür ve havaleyi onaylar. Yazım hatası olmaz ve QR kod için ücret alınmaz.</p>
<p>Bu araç VietQR kodlarını tarayıcınızda oluşturur. Hesap numaranız ve tutarlar sunucularımıza asla gönderilmez, kodların da süresi dolmaz.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li><strong>Banka</strong>nızı seçin ve <strong>Hesap numarası</strong>nı girin.</li>
    <li><strong>Tür</strong>ü seçin: Tutarı ödeme yapan kişinin girmesi için <strong>Statik</strong>, tutarı koda eklemek için <strong>Dinamik</strong>.</li>
    <li>Dinamik kod için <strong>Tutar (VND)</strong> alanını doldurun.</li>
    <li>İsterseniz sipariş veya fatura numarası gibi bir <strong>İşlem kimliği</strong> ve bir <strong>Havale açıklaması</strong> ekleyin.</li>
    <li><strong>Noktalar</strong> ve <strong>Köşeler</strong> stilini, <strong>Renk</strong>i ve görsel <strong>Biçim</strong>ini seçin.</li>
    <li><strong>İndir</strong>'e tıklayın, ardından paylaşmadan önce ayrıntıları kontrol etmek için kodu kendi bankacılık uygulamanızla tarayın.</li>
</ol>

<h2>Statik mi, dinamik mi?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>İçeriği</td><td>Banka ve hesap numarası</td><td>Banka, hesap numarası ve tutar</td></tr>
        <tr><td>Tutar</td><td>Ödeme yapan kişi yazar</td><td>Ödeme yapan kişi için hazır gelir</td></tr>
        <tr><td>En uygun kullanım</td><td>Mağaza kasasındaki bir tabela, tezgâh veya bahşiş kutusu</td><td>Faturalar, online siparişler, kira ve ortak giderler</td></tr>
        <tr><td>Tekrar kullanım</td><td>Bir kez yazdırın, her ödemede kullanın</td><td>Her tutar için yeni bir kod oluşturun</td></tr>
    </tbody>
</table>
<p>Her iki türde de işlem kimliği ve havale açıklaması eklenebilir. İşlem kimliği açıklamanın başına eklenir; böylece banka ekstrenizde görünür ve her ödemeyi siparişiyle eşleştirebilirsiniz.</p>

<h2>VietQR kodunun içinde ne var?</h2>
<p>Kod, bankaların dünya genelinde kullandığı EMVCo biçiminde metin içerir ve şu alanlardan oluşur:</p>
<ul>
    <li>VietQR şema kimliği ve bankanın 6 haneli banka kimlik numarası (BIN); örneğin Vietcombank için <code>970436</code>.</li>
    <li>Hesap numaranız ve bir hesaba havale için hizmet kodu.</li>
    <li>Para birimi (Vietnam dongu) ve ülke (Vietnam).</li>
    <li>Dinamik kodlarda tutar.</li>
    <li>Eklediyseniz, referans alanında işlem kimliği ve havale açıklaması.</li>
    <li>Bankacılık uygulamalarının kodun bozulup değiştirilmediğini anlayabilmesi için bir sağlama toplamı.</li>
</ul>

<h2>İpuçları</h2>
<ul>
    <li>Yeni bir kodu mutlaka önce kendi bankacılık uygulamanızla tarayın ve gösterdiği hesap adını kontrol edin.</li>
    <li>Kart numaranızı değil, bankacılık uygulamanızdaki hesap numarasını kullanın.</li>
    <li>Havale açıklamalarını kısa tutun ve aksan kullanmayın. Aksanlar otomatik olarak kaldırılır.</li>
    <li>Kasa için statik kod yazdırırken genişliğini en az 3 cm yapın; düz ve temiz tutun.</li>
</ul>
