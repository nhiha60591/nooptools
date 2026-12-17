{{-- json-to-jsonl page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON અને JSON Lines વચ્ચે રૂપાંતર કરો</h2>
<p>BigQuery અને Elasticsearch થી લઈને OpenAI fine-tuning સુધીના ઘણા ટૂલ્સને દરેક લાઇનમાં એક JSON રેકોર્ડ જોઈએ છે. JSON એરેને JSONL માં બદલો, અથવા JSONL ને ફરીથી વાંચી શકાય તેવા એરેમાં બદલો.</p>

<h2>આ ટૂલથી તમે શું કરી શકો?</h2>
<ul>
    <li>JSON એરેને JSONL માં બદલો, દરેક લાઇનમાં એક કૉમ્પેક્ટ ઑબ્જેક્ટ.</li>
    <li>JSONL ને ફરીથી સુંદર ફૉર્મેટ કરેલા JSON એરેમાં બદલો.</li>
    <li>JSONL ફાઇલમાં અમાન્ય JSON ધરાવતી ચોક્કસ લાઇન શોધો.</li>
    <li>પરિણામ <code>.jsonl</code> અથવા <code>.json</code> તરીકે ડાઉનલોડ કરો.</li>
</ul>

<h2>ઉપયોગ કેવી રીતે કરવો</h2>
<ol>
    <li>Input પેનમાં JSON એરે અથવા JSONL પેસ્ટ કરો.</li>
    <li>દિશા પસંદ કરો, અથવા Swap દબાવો.</li>
    <li>પરિણામ કૉપી કરો અથવા ડાઉનલોડ કરો.</li>
</ol>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
