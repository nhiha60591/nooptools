{{-- html-to-jsx page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React uchun HTML’ni JSX’ga aylantirish</h2>
<p>Shablon, dizayn vositasi yoki eski sahifadan belgilashni React komponentiga nusxalashda o‘nlab atributlarni qo‘lda tuzatishga to‘g‘ri keladi. HTML’ni bu yerga joylashtiring va to‘g‘ridan-to‘g‘ri komponentga qo‘yish mumkin bo‘lgan JSX oling.</p>

<h2>Bu vositada nima qilish mumkin?</h2>
<ul>
    <li>Atributlarni qayta nomlash: <code>class</code> ni <code>className</code> ga, <code>for</code> ni <code>htmlFor</code> ga, <code>tabindex</code> ni <code>tabIndex</code> ga va boshqalarga.</li>
    <li>Satr ichidagi uslublarni style obyektlariga aylantirish.</li>
    <li><code>&lt;img /&gt;</code> va <code>&lt;input /&gt;</code> kabi o‘z-o‘zidan yopiladigan teglarni yopish.</li>
    <li>Bir nechta ildiz elementni fragmentga yoki butun komponentga o‘rash.</li>
</ul>

<h2>Qanday ishlatiladi</h2>
<ol>
    <li>HTML’ni Kiritish oynasiga joylashtiring.</li>
    <li>Tayyor komponent kerak bo‘lsa, “Komponentga o‘rash”ni yoqing.</li>
    <li>JSX’ni loyihangizga nusxalang.</li>
</ol>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
