{{-- html-entities page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTMLda kod va belgilarni xavfsiz ko‘rsating</h2>
<p>Bu vositadan blog postga kod namunasini joylash yoki <code>&amp;amp;</code> va <code>&amp;#39;</code> kabi kodlarga to‘la matnni tozalash uchun foydalaning.</p>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />

<h2>Keng tarqalgan entitylar</h2>
<table>
    <thead>
        <tr><th>Belgi</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Uzilmaydigan bo‘sh joy</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Diakritik belgilarni kodlash kerakmi?</h2>
<p>Oddiy sahifada kerak emas. Agar sahifa UTF-8 formatida saqlangan bo‘lsa, é kabi harflar o‘z holicha to‘g‘ri ko‘rinadi. Ularni faqat eski tizimlar yoki harflarni buzib ko‘rsatadigan elektron xatlar uchun kodlang.</p>
