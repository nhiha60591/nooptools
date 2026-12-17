{{-- markdown-to-html page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown-u HTML-ə çevirin</h2>
<p>Markdown ilə yazın və nəticəni CMS, e-poçt şablonu və ya veb səhifəyə yapışdırmaq üçün təmiz HTML alın. Canlı önizləmə yazdıqca nəticənin necə görünəcəyini göstərir.</p>

<h2>Bu çevirici ilə nə edə bilərsiniz?</h2>
<ul>
    <li>GitHub üslubunda Markdown-u çevirin: başlıqlar, siyahılar, keçidlər, şəkillər, cədvəllər, tapşırıq siyahıları və kod blokları.</li>
    <li>Redaktorun altında alınmış HTML-in canlı önizləməsinə baxın.</li>
    <li><code>.md</code> faylını açın və nəticəni <code>.html</code> faylı kimi yükləyin.</li>
</ul>

<h2>Markdown-u HTML-ə necə çevirmək olar</h2>
<ol>
    <li>Giriş panelinə Markdown yazın və ya yapışdırın, yaxud Faylı aç düyməsini basın.</li>
    <li>Önizləmədə nəticəyə baxın.</li>
    <li>HTML-i kopyalayın və ya yükləyin.</li>
</ol>

<h2>Markdown qısa cədvəli</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Əksinə çevirmə lazımdır? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML-dən Markdown-a çevirici</a>dən istifadə edin.</p>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />
