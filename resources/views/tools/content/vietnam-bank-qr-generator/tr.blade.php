{{-- vietnam-bank-qr-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR kod ile banka havalesi yoluyla ödeme alın</h2>
<p>Vietnam'daki bankalar, havaleler için ulusal ödeme ağı NAPAS tarafından yönetilen ortak bir QR kod standardı kullanır. Ödemeyi yapan kişi kodunuzu bankacılık uygulamasında okutur, bankanızın, hesabınızın ve adınızın otomatik olarak doldurulduğunu görür ve havaleyi onaylar. Yazım hatası olmaz ve QR kod için herhangi bir ücret ödenmez.</p>
<p>Bu araç, banka havalesi QR kodlarını tarayıcınızda oluşturur. Hesap numaranız ve tutarlar hiçbir zaman sunucularımıza gönderilmez ve kodların süresi dolmaz.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li><strong>Banka</strong>nızı seçin ve <strong>Hesap numarası</strong>nızı girin.</li>
    <li><strong>Tür</strong>ü seçin: Tutarı ödeme yapan kişinin girmesi için <strong>Statik</strong>, tutarı koda eklemek için <strong>Dinamik</strong>.</li>
    <li>Dinamik kod için <strong>Tutar (VND)</strong> girin.</li>
    <li>İsterseniz sipariş veya fatura numarası gibi bir <strong>İşlem kimliği</strong> ve bir <strong>Havale açıklaması</strong> ekleyin.</li>
    <li><strong>Noktalar</strong> ve <strong>Köşeler</strong> stilini, <strong>Renk</strong>i ve görsel <strong>Biçim</strong>ini seçin.</li>
    <li><strong>İndir</strong>e tıklayın, ardından paylaşmadan önce bilgileri kontrol etmek için kodu kendi bankacılık uygulamanızla okutun.</li>
</ol>

<h2>Statik mi, dinamik mi?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>İçerik</td><td>Banka ve hesap numarası</td><td>Banka, hesap numarası ve tutar</td></tr>
        <tr><td>Tutar</td><td>Ödeme yapan kişi yazar</td><td>Ödeme yapan kişi için doldurulur</td></tr>
        <tr><td>En uygun kullanım</td><td>Dükkân kasasındaki bir tabela, bir tezgâh veya bir bahşiş kutusu</td><td>Faturalar, çevrimiçi siparişler, kira ve ortak giderler</td></tr>
        <tr><td>Tekrar kullanım</td><td>Bir kez yazdırın, her ödemede kullanın</td><td>Her tutar için yeni bir kod oluşturun</td></tr>
    </tbody>
</table>
<p>Her iki tür de işlem kimliği ve havale açıklaması içerebilir. İşlem kimliği açıklamanın başına eklenir; böylece banka hesap özetinizde görünür ve her ödemeyi siparişiyle eşleştirebilirsiniz.</p>

<h2>Banka havalesi QR kodunun içinde ne var?</h2>
<p>Kod, bankaların dünya genelinde kullandığı EMVCo biçiminde metin içerir. Alanlar şunlardır:</p>
<ul>
    <li>NAPAS şema kimliği ve bankanın 6 haneli banka kimlik numarası (BIN); örneğin Vietcombank için <code>970436</code>.</li>
    <li>Hesap numaranız ve bir hesaba havale için hizmet kodu.</li>
    <li>Para birimi (Vietnam dongu) ve ülke (Vietnam).</li>
    <li>Dinamik kod için tutar.</li>
    <li>Eklediyseniz, referans alanında işlem kimliği ve havale açıklaması.</li>
    <li>Bankacılık uygulamalarının kodun bozulup değiştirilmediğini anlayabilmesi için bir sağlama toplamı.</li>
</ul>

<h2>İpuçları</h2>
<ul>
    <li>Yeni bir kodu mutlaka önce kendi bankacılık uygulamanızla okutun ve gösterilen hesap adını kontrol edin.</li>
    <li>Kart numaranızı değil, bankacılık uygulamanızdaki hesap numarasını kullanın.</li>
    <li>Havale açıklamalarını kısa tutun ve aksan kullanmayın. Aksanlar otomatik olarak kaldırılır.</li>
    <li>Kasa için statik kod yazdırırken genişliğini en az 3 cm yapın, düz ve temiz tutun.</li>
</ul>
