{{-- markdown-to-html page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown ni HTML ga aylantirish</h2>
<p>Markdown da yozing va natijani CMS, email shabloni yoki veb-sahifaga qo'yish uchun toza HTML ko'rinishida oling. Jonli ko'rinish yozish jarayonida natija qanday ko'rinishini darhol ko'rsatadi.</p>

<h2>Ushbu konvertor bilan nima qila olasiz?</h2>
<ul>
    <li>GitHub uslubidagi Markdown ni aylantiring: sarlavhalar, ro'yxatlar, havolalar, rasmlar, jadvallar, vazifalar ro'yxati va kod bloklari.</li>
    <li>Tahrirlovchi ostida tayyor HTML ning jonli ko'rinishini kuzating.</li>
    <li><code>.md</code> faylini oching va natijani <code>.html</code> fayl sifatida yuklab oling.</li>
</ul>

<h2>Markdown ni HTML ga qanday aylantirish mumkin</h2>
<ol>
    <li>Kiritish oynasiga Markdown ni yozing yoki joylang, yoki "Faylni ochish" tugmasini bosing.</li>
    <li>Natijani Ko'rinish bo'limida tekshiring.</li>
    <li>HTML ni nusxalang yoki yuklab oling.</li>
</ol>

<h2>Markdown bo'yicha qisqa qo'llanma</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Sarlavha</code></td><td><code>&lt;h1&gt;Sarlavha&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**qalin**</code></td><td><code>&lt;strong&gt;qalin&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*kursiv*</code></td><td><code>&lt;em&gt;kursiv&lt;/em&gt;</code></td></tr>
        <tr><td><code>[matn](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;matn&lt;/a&gt;</code></td></tr>
        <tr><td><code>- element</code></td><td><code>&lt;ul&gt;&lt;li&gt;element&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`kod`</code></td><td><code>&lt;code&gt;kod&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Teskari yo'nalish kerakmi? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML dan Markdown ga konvertor</a>dan foydalaning.</p>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
