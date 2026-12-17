{{-- json-to-toml page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลง JSON เป็น TOML</h2>
<p>มีข้อมูลเป็น JSON แต่ต้องการไฟล์คอนฟิกแบบ TOML ใช่ไหม วาง JSON ลงตรงนี้ได้เลย ออบเจกต์ที่ซ้อนกันจะกลายเป็นตาราง TOML และลิสต์ของออบเจกต์จะกลายเป็นอาร์เรย์ของตาราง</p>

<h2>ใช้งานอะไรได้บ้าง</h2>
<ul>
    <li>แปลงออบเจกต์ที่ซ้อนกันเป็น <code>[tables]</code></li>
    <li>แปลงลิสต์ของออบเจกต์เป็น <code>[[arrays of tables]]</code></li>
    <li>ข้ามค่า null เพราะ TOML ไม่รองรับ</li>
    <li>ดาวน์โหลดผลลัพธ์เป็นไฟล์ <code>.toml</code></li>
</ul>

<h2>วิธีใช้งาน</h2>
<ol>
    <li>วางออบเจกต์ JSON ลงในช่องอินพุต</li>
    <li>ตรวจสอบผลลัพธ์ TOML</li>
    <li>คัดลอกหรือดาวน์โหลดผลลัพธ์</li>
</ol>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
