{{-- html-entities page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nuna code da alamomi cikin aminci a HTML</h2>
<p>Yi amfani da wannan kayan aiki domin sanya samfurin code a rubutun blog, ko domin tsaftace rubutun da ke cike da lambobi kamar <code>&amp;amp;</code> da <code>&amp;#39;</code>.</p>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />

<h2>Entities da aka fi amfani da su</h2>
<table>
    <thead>
        <tr><th>Harafi</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Sarari maras karyewar layi</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Shin kana buƙatar rubuta accents a matsayin entities?</h2>
<p>A shafi na yau da kullum, ba lallai ba ne. Idan an adana shi da UTF-8, haruffa kamar é suna bayyana daidai yadda suke. Rubuta su a matsayin entities kawai idan tsofaffin tsare-tsare ko imel suna lalata su.</p>
