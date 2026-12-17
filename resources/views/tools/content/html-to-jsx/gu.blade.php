{{-- html-to-jsx page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React માટે HTML ને JSX માં બદલો</h2>
<p>કોઈ ટેમ્પ્લેટ, ડિઝાઇન ટૂલ અથવા જૂના પેજ પરથી માર્કઅપ React કમ્પોનન્ટમાં કૉપી કરવાનો અર્થ છે ડઝનબંધ attributes હાથે સુધારવા. HTML અહીં પેસ્ટ કરો અને તરત જ કમ્પોનન્ટમાં વાપરી શકાય તેવું JSX મેળવો.</p>

<h2>તમે તેનાથી શું કરી શકો?</h2>
<ul>
    <li>Attributes નું નામ બદલો: <code>class</code> થી <code>className</code>, <code>for</code> થી <code>htmlFor</code>, <code>tabindex</code> થી <code>tabIndex</code> અને બીજા ઘણા.</li>
    <li>Inline styles ને style objects માં ફેરવો.</li>
    <li>જેમ કે <code>&lt;img /&gt;</code> અને <code>&lt;input /&gt;</code> જેવા void tags ને self-close કરો.</li>
    <li>ઘણા root elements ને fragment માં, અથવા આખા કમ્પોનન્ટમાં લપેટો.</li>
</ul>

<h2>તેનો ઉપયોગ કેવી રીતે કરવો</h2>
<ol>
    <li>Input pane માં HTML પેસ્ટ કરો.</li>
    <li>તૈયાર કમ્પોનન્ટ જોઈતું હોય તો Wrap in component ચાલુ કરો.</li>
    <li>JSX ને તમારા પ્રોજેક્ટમાં કૉપી કરો.</li>
</ol>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
