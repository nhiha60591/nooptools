{{-- yaml-formatter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ishonchli va tartibli YAML</h2>
<p>YAML chekinishga tayanadi, shuning uchun bitta noto'g'ri bo'sh joy ham konfiguratsiya faylini buzib qo'yishi mumkin. Bu vosita faylni tekshiradi va hech bir qiymatni o'zgartirmasdan, bir xil chekinish bilan qayta yozadi.</p>

<h2>YAML'ni qanday formatlash mumkin</h2>
<ol>
    <li>YAML'ni joylashtiring yoki faylni oching.</li>
    <li>2 yoki 4 ta bo'sh joyni tanlang.</li>
    <li>Kalitlar alifbo tartibida bo'lishini xohlasangiz, <strong>Kalitlarni saralash</strong> opsiyasini yoqing.</li>
    <li>Natijani nusxalang yoki yuklab oling. Faylda xato bo'lsa, uning qatori va ustunini ko'rasiz.</li>
</ol>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />

<h2>YAML'dagi keng tarqalgan xatolar</h2>
<ul>
    <li>Bo'sh joy o'rniga tabulyatsiyadan foydalanish</li>
    <li>Ikki nuqtadan keyin bo'sh joy qoldirmaslik, masalan <code>name:Demo</code></li>
    <li><code>1.10</code> kabi versiyani qo'shtirnoqsiz yozish, chunki ko'plab dasturlar uni 1.1 raqami deb o'qiydi</li>
</ul>
