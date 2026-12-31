{{-- regex-tester page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Bir deseni kullanmadan önce deneyin</h2>
<p>Bir düzenli ifade ve bir metin yazın, neyle eşleştiğini hemen görün. Her eşleşme vurgulanır; konumu ve grupları ile birlikte listelenir.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li>Deseni eğik çizgi olmadan yazın ve ihtiyacınız olan bayrakları açın.</li>
    <li>Aranacak metni yapıştırın.</li>
    <li>İsterseniz değiştirme sonrasındaki metni önizlemek için <strong>Şununla değiştir</strong> alanını doldurun.</li>
</ol>

<h2>Hızlı başvuru</h2>
<table>
    <thead>
        <tr><th>Desen</th><th>Eşleşen</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Bir rakam</td></tr>
        <tr><td><code>\w</code></td><td>a-z arasında bir harf, bir rakam veya alt çizgi</td></tr>
        <tr><td><code>\s</code></td><td>Bir boşluk, sekme veya satır sonu</td></tr>
        <tr><td><code>.</code></td><td>Satır sonu dışında herhangi bir karakter</td></tr>
        <tr><td><code>a*</code></td><td>Sıfır veya daha fazla kez</td></tr>
        <tr><td><code>a+</code></td><td>Bir veya daha fazla kez</td></tr>
        <tr><td><code>a?</code></td><td>Sıfır veya bir kez</td></tr>
        <tr><td><code>[abc]</code></td><td>Bu karakterlerden biri</td></tr>
        <tr><td><code>(abc)</code></td><td><code>$1</code> olarak yeniden kullanabileceğiniz bir grup</td></tr>
        <tr><td><code>^</code> ve <code>$</code></td><td>Metnin başı ve sonu; m bayrağıyla her satırın başı ve sonu</td></tr>
    </tbody>
</table>
