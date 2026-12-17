{{-- encrypt-decrypt page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-encrypt at i-decrypt ang text gamit ang password</h2>
<p>Kailangan mo bang magpadala ng note, key o pribadong mensahe sa hindi pinagkakatiwalaang channel? I-encrypt ito dito gamit ang password, ipadala ang resulta, at ibahagi ang password sa ibang paraan. I-decrypt ito ng kabilang tao sa page na ito.</p>

<h2>Paano ito gumagana?</h2>
<ul>
    <li>Ine-encrypt ang text gamit ang AES-256-GCM, isang modernong standard na nakakatuklas din ng pagbabago sa data.</li>
    <li>Ginagawang key ang password mo gamit ang PBKDF2-SHA-256 at 250,000 na ulit.</li>
    <li>Nagdaragdag ng random na salt at IV sa bawat pagkakataon, kaya iba ang resulta kahit iisa ang text.</li>
    <li>Tumatakbo ang lahat sa browser mo: walang ipinapadalang text o password kahit saan.</li>
</ul>

<h2>Paano mag-encrypt ng text</h2>
<ol>
    <li>Piliin ang Encrypt at mag-type ng malakas na password.</li>
    <li>I-paste ang text mo sa Input pane.</li>
    <li>Kopyahin ang na-encrypt na text. Para basahin ito, piliin ang Decrypt, ilagay ang parehong password, at i-paste ito.</li>
</ol>
