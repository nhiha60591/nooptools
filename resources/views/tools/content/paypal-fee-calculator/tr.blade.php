{{-- paypal-fee-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal komisyonlarını iki yönde hesaplayın</h2>
<p>PayPal'ın bir ödemeden ne kadar kestiğini veya komisyonlar düşüldükten sonra tam tutarı almak için ne kadar talep etmeniz gerektiğini görün.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li><strong>Ayarlar</strong> bölümünden bir <strong>Mod</strong> seçin: "Tutar üzerinden komisyon" veya "İstenecek tutar".</li>
    <li><strong>Ödeme tutarını</strong> ya da <strong>Almak istediğiniz tutarı</strong> girin.</li>
    <li><strong>Ödeme türünü</strong> seçin ve başka bir ülkeden gelen ödemeler için <strong>Uluslararası</strong> seçeneğini açın.</li>
    <li>Komisyonu ve eline geçen ya da istemeniz gereken tutarı görün.</li>
</ol>

<h2>PayPal komisyonlarına kısa bakış (ABD)</h2>
<table>
    <thead>
        <tr><th>Ödeme türü</th><th>Komisyon</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal ile Ödeme</td><td>%3,49 + 0,49</td></tr>
        <tr><td>Kartla ödeme</td><td>%2,99 + 0,49</td></tr>
        <tr><td>Mal ve hizmetler</td><td>%2,99</td></tr>
        <tr><td>Uluslararası ödemeler</td><td>+%1,5</td></tr>
    </tbody>
</table>
<p>Para birimi dönüştürme ücretleri dahil değildir.</p>

<h2>Çalışılmış örnek</h2>
<p>Bir müşteri PayPal ile Ödeme üzerinden 100,00 öder. PayPal 3,98 keser, böylece hesabınıza 96,02 ulaşır. Tam 100,00 almak için bunun yerine 104,12 talep edin.</p>
<x-calculator-example :tool="$tool" />
