{{-- case-converter page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>පෙළ නම් ආකාර අතර පරිවර්තනය කරන්න</h2>
<p>විචල්‍ය, තීර සහ යතුරු තත්පර කිහිපයකින් නැවත නම් කරන්න. එක් පේළියකට එක් නමක් ඇලවීමෙන් ඒ සියල්ල camelCase, snake_case, kebab-case හෝ වෙනත් ආකාරයකට පරිවර්තනය කරන්න. <code>getUserByID</code> හෝ <code>HTTP response</code> වැනි මිශ්‍ර ආදානවලදීත් පරිවර්තකය වචන නිවැරදිව වෙන් කරයි.</p>

<h2>මෙම අකුරු පරිවර්තකයෙන් ඔබට කළ හැකි දේ මොනවාද?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase හෝ UPPERCASE වලට පරිවර්තනය කරන්න.</li>
    <li>මුළු ලැයිස්තුවම එකවර පරිවර්තනය කරන්න: එක් එක් පේළිය වෙන වෙනම පරිවර්තනය වේ.</li>
    <li>උච්චාරණ අකුරු ඇතුළුව ඕනෑම භාෂාවක් භාවිත කරන්න.</li>
</ul>

<h2>අකුරු ආකාරය පරිවර්තනය කරන ආකාරය</h2>
<ol>
    <li>ඔබේ පෙළ ආදාන කොටුවට, එක් පේළියකට එක් නමක් වශයෙන් ඇලවන්න.</li>
    <li>ආකාරය තෝරන්න.</li>
    <li>ප්‍රතිඵලය පිටපත් කරන්න.</li>
</ol>

<h2>නම් ආකාර එක බැල්මෙන්</h2>
<table>
    <thead><tr><th>ආකාරය</th><th>උදාහරණය</th><th>බහුලව භාවිත වන්නේ</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript සහ Java විචල්‍ය</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>පන්ති සහ සංරචක නම්</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby සහ දත්ත ගබඩා තීර</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS පන්ති සහ ගොනු නම්</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>නියතයන් සහ පරිසර විචල්‍ය</td></tr>
    </tbody>
</table>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
