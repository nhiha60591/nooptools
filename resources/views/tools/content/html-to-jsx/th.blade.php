{{-- html-to-jsx page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลง HTML เป็น JSX สำหรับ React</h2>
<p>การคัดลอกมาร์กอัปจากเทมเพลต เครื่องมือออกแบบ หรือหน้าเว็บเก่ามาใส่ในคอมโพเนนต์ React หมายความว่าต้องแก้แอตทริบิวต์หลายสิบจุดด้วยมือ วาง HTML ที่นี่ แล้วคุณจะได้ JSX ที่นำไปใช้ในคอมโพเนนต์ได้ทันที</p>

<h2>ใช้งานอะไรได้บ้าง</h2>
<ul>
    <li>เปลี่ยนชื่อแอตทริบิวต์: <code>class</code> เป็น <code>className</code>, <code>for</code> เป็น <code>htmlFor</code>, <code>tabindex</code> เป็น <code>tabIndex</code> และอื่น ๆ</li>
    <li>แปลงสไตล์แบบอินไลน์เป็นอ็อบเจกต์ style</li>
    <li>ปิดแท็กที่ไม่มีแท็กปิดด้วยตัวเอง เช่น <code>&lt;img /&gt;</code> และ <code>&lt;input /&gt;</code></li>
    <li>ครอบองค์ประกอบระดับบนสุดหลายตัวด้วย fragment หรือครอบทั้งหมดเป็นคอมโพเนนต์หนึ่งตัว</li>
</ul>

<h2>วิธีใช้งาน</h2>
<ol>
    <li>วาง HTML ลงในช่องอินพุต</li>
    <li>เปิดตัวเลือก Wrap in component หากต้องการคอมโพเนนต์สำเร็จรูป</li>
    <li>คัดลอก JSX ไปใส่ในโปรเจกต์ของคุณ</li>
</ol>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
