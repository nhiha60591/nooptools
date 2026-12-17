{{-- timestamp-converter page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลง Unix timestamp และวันที่</h2>
<p>Unix timestamp คือจำนวนวินาทีที่นับจาก 1 มกราคม 1970 เวลา 00:00 UTC ระบบ log ฐานข้อมูล และ API นิยมใช้รูปแบบนี้เพราะสั้นและไม่ขึ้นกับเขตเวลา เครื่องมือนี้จะแปลง timestamp ให้เป็นวันที่ที่อ่านเข้าใจได้ และแปลงวันที่กลับเป็น timestamp</p>

<h2>เครื่องมือแปลงนี้ทำอะไรได้บ้าง</h2>
<ul>
    <li>วาง Unix วินาที, Unix milliseconds หรือวันที่ เช่น <code>2026-01-31T09:00:00Z</code></li>
    <li>ดูเวลาในรูปแบบวินาที, milliseconds, ISO 8601, UTC และเขตเวลาของคุณพร้อมกันในครั้งเดียว</li>
    <li>ดูว่าเวลานั้นผ่านมาแล้วนานเท่าไร หรืออีกนานเท่าไรจะถึง</li>
</ul>

<h2>วิธีแปลง timestamp</h2>
<ol>
    <li>วาง timestamp หรือวันที่ลงในช่อง Input กดปุ่ม Sample เพื่อลองใช้ตัวอย่าง</li>
    <li>อ่านทุกรูปแบบในช่อง Output แล้วคัดลอกรูปแบบที่ต้องการ</li>
</ol>

<h2>รูปแบบของ timestamp</h2>
<table>
    <thead><tr><th>รูปแบบ</th><th>ตัวอย่าง</th><th>ใช้กับ</th></tr></thead>
    <tbody>
        <tr><td>Unix วินาที (10 หลัก)</td><td><code>1767225600</code></td><td>ฐานข้อมูลส่วนใหญ่, PHP, Python, JWT</td></tr>
        <tr><td>Unix milliseconds (13 หลัก)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON APIs</td></tr>
    </tbody>
</table>
