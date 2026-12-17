{{-- case-converter page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลงรูปแบบการตั้งชื่อข้อความ</h2>
<p>เปลี่ยนชื่อตัวแปร คอลัมน์ และคีย์ได้ในไม่กี่วินาที วางชื่อทีละบรรทัดแล้วแปลงทั้งหมดเป็น camelCase, snake_case, kebab-case หรือรูปแบบอื่นได้ทันที ตัวแปลงจะแยกคำได้ถูกต้องแม้ข้อความผสมกัน เช่น <code>getUserByID</code> หรือ <code>HTTP response</code></p>

<h2>เครื่องมือแปลงรูปแบบตัวพิมพ์นี้ทำอะไรได้บ้าง</h2>
<ul>
    <li>แปลงเป็น camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase หรือ UPPERCASE</li>
    <li>แปลงรายการทั้งหมดพร้อมกัน โดยแต่ละบรรทัดจะถูกแปลงแยกกัน</li>
    <li>ใช้ได้กับทุกภาษา รวมถึงอักษรที่มีเครื่องหมายกำกับเสียง</li>
</ul>

<h2>วิธีแปลงรูปแบบตัวพิมพ์</h2>
<ol>
    <li>วางข้อความของคุณในช่อง Input ทีละชื่อในแต่ละบรรทัด</li>
    <li>เลือกรูปแบบที่ต้องการ</li>
    <li>คัดลอกผลลัพธ์</li>
</ol>

<h2>สรุปรูปแบบการตั้งชื่อ</h2>
<table>
    <thead><tr><th>รูปแบบ</th><th>ตัวอย่าง</th><th>พบได้บ่อยใน</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>ตัวแปรใน JavaScript และ Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>ชื่อคลาสและคอมโพเนนต์</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby และชื่อคอลัมน์ในฐานข้อมูล</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, คลาส CSS และชื่อไฟล์</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>ค่าคงที่และตัวแปรสภาพแวดล้อม</td></tr>
    </tbody>
</table>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
