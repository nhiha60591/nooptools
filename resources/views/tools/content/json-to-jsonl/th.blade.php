{{-- json-to-jsonl page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลงระหว่าง JSON และ JSON Lines</h2>
<p>เครื่องมือหลายตัว ตั้งแต่ BigQuery และ Elasticsearch ไปจนถึงการปรับแต่งโมเดล (fine-tuning) ของ OpenAI ต้องการให้มีหนึ่งเรคคอร์ด JSON ต่อหนึ่งบรรทัด แปลงอาร์เรย์ JSON เป็น JSONL หรือแปลง JSONL กลับเป็นอาร์เรย์ JSON ที่อ่านง่ายได้</p>

<h2>ใช้เครื่องมือนี้ทำอะไรได้บ้าง</h2>
<ul>
    <li>แปลงอาร์เรย์ JSON เป็น JSONL โดยแต่ละออบเจกต์อยู่คนละบรรทัดในรูปแบบกะทัดรัด</li>
    <li>แปลง JSONL กลับเป็นอาร์เรย์ JSON ที่จัดรูปแบบให้อ่านง่าย</li>
    <li>หาบรรทัดที่แน่นอนซึ่งมี JSON ไม่ถูกต้องในไฟล์ JSONL</li>
    <li>ดาวน์โหลดผลลัพธ์เป็นไฟล์ <code>.jsonl</code> หรือ <code>.json</code></li>
</ul>

<h2>วิธีใช้งาน</h2>
<ol>
    <li>วางอาร์เรย์ JSON หรือ JSONL ลงในช่องข้อมูลนำเข้า (Input)</li>
    <li>เลือกทิศทางการแปลง หรือกดปุ่มสลับ (Swap)</li>
    <li>คัดลอกหรือดาวน์โหลดผลลัพธ์</li>
</ol>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
