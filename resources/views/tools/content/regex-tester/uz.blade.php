{{-- regex-tester page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Andozani ishlatishdan oldin sinab ko‘ring</h2>
<p>Muntazam ifoda va matn kiriting, u nimalarga mos kelishini darhol ko‘rasiz. Har bir moslik ajratib ko‘rsatiladi va o‘rni hamda guruhlari bilan birga ro‘yxatda chiqadi.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li>Andozani qiyshiq chiziqlarsiz yozing va kerakli flaglarni yoqing.</li>
    <li>Qidiriladigan matnni joylashtiring.</li>
    <li>Almashtirilgandan keyingi matnni ko‘rish uchun xohlasangiz <strong>Almashtirish</strong> maydonini to‘ldiring.</li>
</ol>

<h2>Qisqacha ma’lumotnoma</h2>
<table>
    <thead>
        <tr><th>Andoza</th><th>Nimaga mos keladi</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Raqam</td></tr>
        <tr><td><code>\w</code></td><td>a dan z gacha bo‘lgan harf, raqam yoki pastki chiziq</td></tr>
        <tr><td><code>\s</code></td><td>Probel, tabulyatsiya yoki yangi qator</td></tr>
        <tr><td><code>.</code></td><td>Yangi qatordan boshqa istalgan belgi</td></tr>
        <tr><td><code>a*</code></td><td>Nol marta yoki undan ko‘p</td></tr>
        <tr><td><code>a+</code></td><td>Bir marta yoki undan ko‘p</td></tr>
        <tr><td><code>a?</code></td><td>Nol yoki bir marta</td></tr>
        <tr><td><code>[abc]</code></td><td>Shu belgilardan biri</td></tr>
        <tr><td><code>(abc)</code></td><td><code>$1</code> sifatida qayta ishlatish mumkin bo‘lgan guruh</td></tr>
        <tr><td><code>^</code> va <code>$</code></td><td>Matnning boshi va oxiri, m flagi bilan esa har bir qatorning boshi va oxiri</td></tr>
    </tbody>
</table>
