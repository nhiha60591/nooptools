{{-- toml-to-json page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลง TOML เป็น JSON</h2>
<p>อ่านคอนฟิก TOML จากโค้ดที่รองรับเฉพาะ JSON หรือดู Cargo.toml หรือ pyproject.toml ในรูปแบบข้อมูลธรรมดา วาง TOML แล้วรับผลลัพธ์เป็น JSON ที่จัดรูปแบบแล้ว</p>

<h2>ทำอะไรได้บ้าง</h2>
<ul>
    <li>แปลงตาราง ตารางซ้อน และอาร์เรย์ของตาราง</li>
    <li>แปลงวันที่และเวลาของ TOML เป็นสตริงรูปแบบ ISO 8601</li>
    <li>ดูข้อผิดพลาดพร้อมบรรทัดและคอลัมน์</li>
    <li>เลือกการเยื้อง 2 ช่องว่าง 4 ช่องว่าง หรือแท็บสำหรับ JSON</li>
</ul>

<h2>วิธีใช้งาน</h2>
<ol>
    <li>วาง TOML ลงในช่องอินพุต หรือเปิดไฟล์ <code>.toml</code></li>
    <li>เลือกการเยื้อง</li>
    <li>คัดลอก JSON หรือดาวน์โหลด</li>
</ol>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
