{{-- regex-tester page content (bg). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Изпробвайте шаблона, преди да го използвате</h2>
<p>Въведете регулярен израз и текст, за да видите веднага какво съвпада. Всяко съвпадение е откроено и изброено с позицията и групите си.</p>

<h2>Как се използва</h2>
<ol>
    <li>Въведете шаблона без наклонени черти и включете нужните ви флагове.</li>
    <li>Поставете текста за търсене.</li>
    <li>По избор попълнете <strong>Замяна с</strong>, за да видите текста след замяната.</li>
</ol>

<h2>Кратка справка</h2>
<table>
    <thead>
        <tr><th>Шаблон</th><th>Съвпада с</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Цифра</td></tr>
        <tr><td><code>\w</code></td><td>Буква от a до z, цифра или долна черта</td></tr>
        <tr><td><code>\s</code></td><td>Интервал, табулация или нов ред</td></tr>
        <tr><td><code>.</code></td><td>Всеки знак освен нов ред</td></tr>
        <tr><td><code>a*</code></td><td>Нула или повече пъти</td></tr>
        <tr><td><code>a+</code></td><td>Един или повече пъти</td></tr>
        <tr><td><code>a?</code></td><td>Нула или един път</td></tr>
        <tr><td><code>[abc]</code></td><td>Един от тези знаци</td></tr>
        <tr><td><code>(abc)</code></td><td>Група, която можете да използвате отново като <code>$1</code></td></tr>
        <tr><td><code>^</code> и <code>$</code></td><td>Началото и краят на текста, а с флага m - на всеки ред</td></tr>
    </tbody>
</table>
