{{-- html-entities page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML માં કોડ અને ચિહ્નો સુરક્ષિત રીતે બતાવો</h2>
<p>બ્લોગ પોસ્ટમાં કોડનું ઉદાહરણ મૂકવા માટે, અથવા <code>&amp;amp;</code> અને <code>&amp;#39;</code> જેવા કોડથી ભરેલા ટેક્સ્ટને સાફ કરવા માટે આ ટૂલનો ઉપયોગ કરો.</p>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />

<h2>સામાન્ય entities</h2>
<table>
    <thead>
        <tr><th>અક્ષર</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>નોન-બ્રેકિંગ સ્પેસ</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>શું એક્સેન્ટવાળા અક્ષરો એન્કોડ કરવા જરૂરી છે?</h2>
<p>સામાન્ય પેજ પર નહીં. જો તે UTF-8 તરીકે સેવ કરેલું હોય, તો é જેવા અક્ષરો જેમના તેમ બરાબર દેખાય છે. જૂની સિસ્ટમ અથવા ઇમેઇલમાં તે બગડી જતા હોય તો જ તેમને એન્કોડ કરો.</p>
