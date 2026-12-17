{{-- latex-table-generator page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Spreadsheet වලින් LaTeX වගු සාදන්න</h2>
<p>LaTeX tabular එකක් අතින් ටයිප් කිරීමේදී ampersand ගණන් කිරීමට සහ සංකේත escape කිරීමට සිදුවේ. Excel, Google Sheets හෝ CSV ගොනුවෙන් ඔබේ ප්‍රතිඵල paste කර, ඔබේ පත්‍රිකාව හෝ නිබන්ධනය සඳහා සූදානම් වගුවක් ලබාගන්න.</p>

<h2>මෙයින් ඔබට කළ හැක්කේ මොනවාද?</h2>
<ul>
    <li>සම්පූර්ණ <code>table</code> සහ <code>tabular</code> environment එකක් සාදන්න.</li>
    <li><code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> සහ අනෙකුත් විශේෂ අක්ෂර escape කරන්න.</li>
    <li>ශීර්ෂ පේළිය තද (bold) කර borders එක් කරන්න, නැතහොත් අවම ආකාරයෙන් තබාගන්න.</li>
    <li>තීරු වම, මැද හෝ දකුණට පිහිටුවන්න.</li>
</ul>

<h2>භාවිත කරන ආකාරය</h2>
<ol>
    <li>ඔබේ spreadsheet එකෙන් cells පිටපත් කර Input pane එකට paste කරන්න.</li>
    <li>Alignment, header සහ borders තෝරන්න.</li>
    <li>LaTeX කේතය ඔබේ ලේඛනයට පිටපත් කර caption එක සංස්කරණය කරන්න.</li>
</ol>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
