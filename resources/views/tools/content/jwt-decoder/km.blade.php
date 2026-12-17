{{-- jwt-decoder page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ឌិកូដ JSON Web Token</h2>
<p>JWT គឺជាផ្នែកបីនៃ Base64URL ដែលបំបែកដោយចុច៖ header, payload ដែលមាន claims និងហត្ថលេខា។ បិទភ្ជាប់ token ដើម្បីអានទិន្នន័យ header និង payload ជា JSON ដែលបានធ្វើ format ហើយពិនិត្យថាពេលណាវាផុតកំណត់។</p>

<h2>តើអ្នកអាចធ្វើអ្វីជាមួយឧបករណ៍ឌិកូដ JWT នេះបាន?</h2>
<ul>
    <li>អាន header (algorithm និងប្រភេទ token) និង payload ជា JSON ដែលបាន format។</li>
    <li>មើលពេលវេលា issued-at, not-before និង expiry ជាកាលបរិច្ឆេទដែលអានបានយ៉ាងងាយ ជាមួយស្ថានភាពផុតកំណត់ ឬនៅតែមានសុពលភាពយ៉ាងច្បាស់។</li>
    <li>បិទភ្ជាប់ <code>Authorization</code> header ទាំងមូល៖ បុព្វបទ <code>Bearer</code> នឹងត្រូវលុបចេញដោយស្វ័យប្រវត្តិ។</li>
</ul>

<h2>របៀបឌិកូដ JWT</h2>
<ol>
    <li>បិទភ្ជាប់ token ទៅក្នុងផ្ទាំង Input ឬចុច Sample។</li>
    <li>អាន header, payload និង time claims នៅក្នុងផ្ទាំង Output។</li>
</ol>

<h2>JWT claims ទូទៅ</h2>
<table>
    <thead><tr><th>Claim</th><th>អត្ថន័យ</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject៖ token នេះសម្រាប់អ្នកណា ជាទូទៅជា user ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer៖ អ្នកណាបានបង្កើត token</td></tr>
        <tr><td><code>aud</code></td><td>Audience៖ token នេះសម្រាប់អ្នកណា</td></tr>
        <tr><td><code>iat</code></td><td>Issued at៖ token ត្រូវបានបង្កើតនៅពេលណា</td></tr>
        <tr><td><code>nbf</code></td><td>Not before៖ token មិនមានសុពលភាពមុនពេលនេះទេ</td></tr>
        <tr><td><code>exp</code></td><td>Expires at៖ token មិនមានសុពលភាពបន្ទាប់ពីពេលនេះទេ</td></tr>
    </tbody>
</table>
