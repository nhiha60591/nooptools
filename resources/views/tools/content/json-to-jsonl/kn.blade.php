{{-- json-to-jsonl page content (kn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON ಮತ್ತು JSON Lines ನಡುವೆ ಪರಿವರ್ತಿಸಿ</h2>
<p>BigQuery ಮತ್ತು Elasticsearch ನಿಂದ OpenAI fine-tuning ವರೆಗೆ ಅನೇಕ ಟೂಲ್‌ಗಳಿಗೆ ಪ್ರತಿ ಸಾಲಿನಲ್ಲಿ ಒಂದು JSON ರೆಕಾರ್ಡ್ ಬೇಕು. JSON ಅರೇ ಅನ್ನು JSONL ಆಗಿ ಬದಲಾಯಿಸಿ, ಅಥವಾ JSONL ಅನ್ನು ಓದಲು ಸುಲಭವಾದ ಅರೇ ಆಗಿ ಮತ್ತೆ ಬದಲಾಯಿಸಿ.</p>

<h2>ಇದರಿಂದ ನೀವು ಏನು ಮಾಡಬಹುದು?</h2>
<ul>
    <li>JSON ಅರೇ ಅನ್ನು JSONL ಆಗಿ ಬದಲಾಯಿಸಿ, ಪ್ರತಿ ಸಾಲಿನಲ್ಲಿ ಒಂದು ಸಂಕ್ಷಿಪ್ತ ಆಬ್ಜೆಕ್ಟ್.</li>
    <li>JSONL ಅನ್ನು ಮತ್ತೆ ಸುಂದರವಾಗಿ ಫಾರ್ಮ್ಯಾಟ್ ಮಾಡಿದ JSON ಅರೇ ಆಗಿ ಬದಲಾಯಿಸಿ.</li>
    <li>JSONL ಫೈಲ್‌ನಲ್ಲಿ ಅಮಾನ್ಯ JSON ಇರುವ ನಿಖರ ಸಾಲನ್ನು ಹುಡುಕಿ.</li>
    <li>ಫಲಿತಾಂಶವನ್ನು <code>.jsonl</code> ಅಥವಾ <code>.json</code> ಆಗಿ ಡೌನ್‌ಲೋಡ್ ಮಾಡಿ.</li>
</ul>

<h2>ಇದನ್ನು ಬಳಸುವ ವಿಧಾನ</h2>
<ol>
    <li>JSON ಅರೇ ಅಥವಾ JSONL ಅನ್ನು Input ಪೇನ್‌ನಲ್ಲಿ ಅಂಟಿಸಿ.</li>
    <li>ದಿಕ್ಕನ್ನು ಆಯ್ಕೆಮಾಡಿ, ಅಥವಾ Swap ಒತ್ತಿ.</li>
    <li>ಫಲಿತಾಂಶವನ್ನು ನಕಲಿಸಿ ಅಥವಾ ಡೌನ್‌ಲೋಡ್ ಮಾಡಿ.</li>
</ol>

<h2>ಉದಾಹರಣೆ</h2>
<x-tool-example :tool="$tool" />
