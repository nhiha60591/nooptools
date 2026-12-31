{{-- regex-tester page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>භාවිත කිරීමට පෙර රටාවක් පරීක්ෂා කරන්න</h2>
<p>නිත්‍ය ප්‍රකාශනයක් (regular expression) සහ පෙළක් ටයිප් කර, එය ගැළපෙන්නේ කුමක්දැයි එකවර බලන්න. හැම ගැළපීමක්ම ඉස්මතු කර, එහි පිහිටීම සහ කණ්ඩායම් (groups) සමඟ ලැයිස්තුගත කර පෙන්වයි.</p>

<h2>භාවිත කරන ආකාරය</h2>
<ol>
    <li>slash නොමැතිව රටාව ටයිප් කර, ඔබට අවශ්‍ය flags සක්‍රිය කරන්න.</li>
    <li>සෙවිය යුතු පෙළ අලවන්න.</li>
    <li>අවශ්‍ය නම්, ආදේශ කළ පසු පෙළ පෙරදසුන් කිරීමට <strong>ආදේශ කරන්නේ</strong> ක්ෂේත්‍රය පුරවන්න.</li>
</ol>

<h2>ඉක්මන් යොමුව</h2>
<table>
    <thead>
        <tr><th>රටාව</th><th>ගැළපෙන්නේ</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>ඉලක්කමක්</td></tr>
        <tr><td><code>\w</code></td><td>a සිට z දක්වා අකුරක්, ඉලක්කමක් හෝ underscore එකක්</td></tr>
        <tr><td><code>\s</code></td><td>හිස්තැනක්, tab එකක් හෝ පේළි බිඳුමක්</td></tr>
        <tr><td><code>.</code></td><td>පේළි බිඳුමක් හැර ඕනෑම අක්ෂරයක්</td></tr>
        <tr><td><code>a*</code></td><td>බින්දු වතාවක් හෝ වැඩි වාර ගණනක්</td></tr>
        <tr><td><code>a+</code></td><td>එක් වතාවක් හෝ වැඩි වාර ගණනක්</td></tr>
        <tr><td><code>a?</code></td><td>බින්දු වතාවක් හෝ එක් වතාවක්</td></tr>
        <tr><td><code>[abc]</code></td><td>මෙම අක්ෂරවලින් එකක්</td></tr>
        <tr><td><code>(abc)</code></td><td><code>$1</code> ලෙස නැවත භාවිත කළ හැකි කණ්ඩායමක්</td></tr>
        <tr><td><code>^</code> සහ <code>$</code></td><td>පෙළේ ආරම්භය සහ අවසානය, නැතහොත් m flag සමඟ එක් එක් පේළියේ ආරම්භය සහ අවසානය</td></tr>
    </tbody>
</table>
