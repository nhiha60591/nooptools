{{-- case-converter page content (ta). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>உரையை பெயரிடும் வடிவங்களுக்கு மாற்றவும்</h2>
<p>மாறிகள், நெடுவரிசைகள் மற்றும் விசைகளை சில நொடிகளில் மறுபெயரிடுங்கள். ஒரு வரிக்கு ஒரு பெயர் வீதம் ஒட்டி, அனைத்தையும் camelCase, snake_case, kebab-case அல்லது வேறு வடிவத்திற்கு மாற்றுங்கள். <code>getUserByID</code> அல்லது <code>HTTP response</code> போன்ற கலந்த உள்ளீட்டிலும் மாற்றி சொற்களை சரியாகப் பிரிக்கும்.</p>

<h2>இந்த எழுத்து மாற்றியில் என்ன செய்யலாம்?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase அல்லது UPPERCASE ஆக மாற்றலாம்.</li>
    <li>முழு பட்டியலையும் ஒரே நேரத்தில் மாற்றலாம்: ஒவ்வொரு வரியும் தனித்தனியாக மாற்றப்படும்.</li>
    <li>உச்சரிப்பு குறியீடுகள் கொண்ட எழுத்துகள் உட்பட எந்த மொழியையும் பயன்படுத்தலாம்.</li>
</ul>

<h2>எழுத்து வடிவத்தை மாற்றுவது எப்படி</h2>
<ol>
    <li>உங்கள் உரையை உள்ளீட்டுப் பலகத்தில் ஒட்டுங்கள், ஒரு வரிக்கு ஒரு பெயர்.</li>
    <li>வடிவத்தைத் தேர்ந்தெடுங்கள்.</li>
    <li>முடிவை நகலெடுங்கள்.</li>
</ol>

<h2>பெயரிடும் வடிவங்கள் ஒரு பார்வையில்</h2>
<table>
    <thead><tr><th>வடிவம்</th><th>எடுத்துக்காட்டு</th><th>பொதுவாகப் பயன்படும் இடம்</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript மற்றும் Java மாறிகள்</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>வகுப்பு (class) மற்றும் கூறு (component) பெயர்கள்</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby மற்றும் தரவுத்தள நெடுவரிசைகள்</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URLகள், CSS வகுப்புகள் மற்றும் கோப்புப் பெயர்கள்</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>மாறிலிகள் மற்றும் சூழல் மாறிகள்</td></tr>
    </tbody>
</table>

<h2>எடுத்துக்காட்டு</h2>
<x-tool-example :tool="$tool" />
