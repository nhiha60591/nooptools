{{-- contact page content (tr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Her mesajı okuyoruz. Bize ulaşmanın en hızlı yolu e-postadır:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Neleri eklemelisiniz</h2>
<ul>
    <li><strong>Hata bildirimleri:</strong> aracın adresi, ne girdiğiniz, ne beklediğiniz ve bunun yerine ne olduğu. Lütfen hassas bilgi eklemeyin.</li>
    <li><strong>Çeviri düzeltmeleri:</strong> sayfa, dil ve önerdiğiniz ifade.</li>
    <li><strong>Araç fikirleri:</strong> ne yapmaya çalıştığınız ve bunu bugün nasıl yaptığınız.</li>
    <li><strong>Gizlilik talepleri:</strong> varsa hesabınızın e-posta adresi ve ne yapmamızı istediğiniz. Haklarınız için <a href="{{ route('site.privacy') }}">Gizlilik Politikası</a>’na bakın.</li>
</ul>

<p>Genellikle birkaç iş günü içinde yanıt veririz. İngilizce yanıt verebiliriz ve diğer dillerde yanıt vermek için çeviri araçları kullanabiliriz.</p>
