{{-- html-to-jsx page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React සඳහා HTML දෙය JSX බවට පරිවර්තනය කරන්න</h2>
<p>ටෙම්ප්ලේට්, ඩිසයින් මෙවලමක් හෝ පැරණි පිටුවක මාර්කප් React component එකකට පිටපත් කිරීමේදී ගුණාංග දුසිම් ගණනක් අතින් නිවැරදි කිරීමට සිදුවේ. HTML මෙහි ඇලවූ පසු, component එකට කෙලින්ම ඇතුළත් කළ හැකි JSX ලබා ගන්න.</p>

<h2>මෙයින් ඔබට කළ හැක්කේ කුමක්ද?</h2>
<ul>
    <li>ගුණාංග නැවත නම් කරන්න: <code>class</code> සිට <code>className</code> දක්වා, <code>for</code> සිට <code>htmlFor</code> දක්වා, <code>tabindex</code> සිට <code>tabIndex</code> දක්වා තවත් බොහෝ.</li>
    <li>inline styles, style objects බවට පරිවර්තනය කරන්න.</li>
    <li><code>&lt;img /&gt;</code> සහ <code>&lt;input /&gt;</code> වැනි void tags ස්වයං-වසා දමන්න.</li>
    <li>මූල elements කිහිපයක් fragment එකක් තුළ, හෝ සම්පූර්ණ component එකක් තුළ ඔතන්න.</li>
</ul>

<h2>භාවිතා කරන ආකාරය</h2>
<ol>
    <li>Input pane එකේ HTML ඇලවන්න.</li>
    <li>සූදානම් component එකක් ඕනෑ නම් Wrap in component ක්‍රියාත්මක කරන්න.</li>
    <li>JSX ඔබේ ව්‍යාපෘතියට පිටපත් කරන්න.</li>
</ol>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
