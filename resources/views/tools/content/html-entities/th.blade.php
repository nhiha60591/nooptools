{{-- html-entities page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แสดงโค้ดและสัญลักษณ์ใน HTML อย่างปลอดภัย</h2>
<p>ใช้เครื่องมือนี้เมื่อต้องการใส่ตัวอย่างโค้ดในบทความบล็อก หรือเมื่อต้องการจัดการข้อความที่เต็มไปด้วยรหัสอย่าง <code>&amp;amp;</code> และ <code>&amp;#39;</code></p>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />

<h2>HTML entity ที่พบบ่อย</h2>
<table>
    <thead>
        <tr><th>อักขระ</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>ช่องว่างที่ไม่ตัดบรรทัด</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>ต้องเข้ารหัสตัวอักษรที่มีเครื่องหมายกำกับหรือไม่</h2>
<p>ไม่จำเป็นสำหรับหน้าเว็บทั่วไป หากบันทึกไฟล์เป็น UTF-8 ตัวอักษรอย่าง é จะแสดงผลได้ถูกต้องตามปกติ เข้ารหัสเฉพาะเมื่อใช้กับระบบเก่าหรืออีเมลที่ทำให้ตัวอักษรเหล่านี้เพี้ยน</p>
