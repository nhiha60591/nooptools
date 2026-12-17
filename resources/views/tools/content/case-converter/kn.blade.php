{{-- case-converter page content (kn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ಪ್ರಕರಣ ಹೆಸರುಗಳನ್ನು ಪರಿವರ್ತಿಸಿ</h2>
<p>ವೇರಿಯಬಲ್‌ಗಳು, ಕಾಲಮ್‌ಗಳು ಮತ್ತು ಕೀಗಳ ಹೆಸರನ್ನು ಕೆಲವೇ ಸೆಕೆಂಡ್‌ಗಳಲ್ಲಿ ಬದಲಿಸಿ. ಪ್ರತಿ ಸಾಲಿಗೆ ಒಂದು ಹೆಸರನ್ನು ಅಂಟಿಸಿ ಮತ್ತು ಅವೆಲ್ಲವನ್ನೂ camelCase, snake_case, kebab-case ಅಥವಾ ಬೇರೆ ಯಾವುದೇ ಪ್ರಕರಣಕ್ಕೆ ಪರಿವರ್ತಿಸಿ. <code>getUserByID</code> ಅಥವಾ <code>HTTP response</code> ನಂತಹ ಮಿಶ್ರ ಇನ್‌ಪುಟ್‌ನಲ್ಲಿಯೂ ಪರಿವರ್ತಕ ಪದಗಳನ್ನು ಸರಿಯಾಗಿ ವಿಂಗಡಿಸುತ್ತದೆ.</p>

<h2>ಈ ಪ್ರಕರಣ ಪರಿವರ್ತಕದಿಂದ ನೀವು ಏನು ಮಾಡಬಹುದು?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase ಅಥವಾ UPPERCASE ಗೆ ಪರಿವರ್ತಿಸಿ.</li>
    <li>ಇಡೀ ಪಟ್ಟಿಯನ್ನು ಒಮ್ಮೆಗೇ ಪರಿವರ್ತಿಸಿ: ಪ್ರತಿ ಸಾಲನ್ನು ಪ್ರತ್ಯೇಕವಾಗಿ ಪರಿವರ್ತಿಸಲಾಗುತ್ತದೆ.</li>
    <li>ಉಚ್ಚಾರಣಾ ಚಿಹ್ನೆಗಳಿರುವ ಅಕ್ಷರಗಳು ಸೇರಿದಂತೆ ಯಾವುದೇ ಭಾಷೆಯನ್ನು ಬಳಸಿ.</li>
</ul>

<h2>ಪ್ರಕರಣವನ್ನು ಹೇಗೆ ಪರಿವರ್ತಿಸುವುದು</h2>
<ol>
    <li>ನಿಮ್ಮ ಪಠ್ಯವನ್ನು Input ಫಲಕದಲ್ಲಿ ಅಂಟಿಸಿ, ಪ್ರತಿ ಸಾಲಿಗೆ ಒಂದು ಹೆಸರು.</li>
    <li>ಬೇಕಾದ ಪ್ರಕರಣವನ್ನು ಆಯ್ಕೆಮಾಡಿ.</li>
    <li>ಫಲಿತಾಂಶವನ್ನು ನಕಲಿಸಿ.</li>
</ol>

<h2>ಹೆಸರಿಡುವ ಪ್ರಕರಣಗಳ ಒಂದು ನೋಟ</h2>
<table>
    <thead><tr><th>ಪ್ರಕರಣ</th><th>ಉದಾಹರಣೆ</th><th>ಸಾಮಾನ್ಯವಾಗಿ ಬಳಕೆ</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript ಮತ್ತು Java ವೇರಿಯಬಲ್‌ಗಳು</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>ಕ್ಲಾಸ್ ಮತ್ತು ಕಾಂಪೊನೆಂಟ್ ಹೆಸರುಗಳು</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby ಮತ್ತು ಡೇಟಾಬೇಸ್ ಕಾಲಮ್‌ಗಳು</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL‌ಗಳು, CSS ಕ್ಲಾಸ್‌ಗಳು ಮತ್ತು ಫೈಲ್ ಹೆಸರುಗಳು</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>ಸ್ಥಿರಾಂಕಗಳು ಮತ್ತು ಪರಿಸರ ವೇರಿಯಬಲ್‌ಗಳು</td></tr>
    </tbody>
</table>

<h2>ಉದಾಹರಣೆ</h2>
<x-tool-example :tool="$tool" />
