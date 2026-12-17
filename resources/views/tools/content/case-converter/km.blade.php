{{-- case-converter page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลงรูปแบบการตั้งชื่อ</h2>
<p>เปลี่ยนชื่อตัวแปร คอลัมน์ และคีย์ได้ในไม่กี่วินาที วางชื่อหนึ่งชื่อต่อหนึ่งบรรทัด แล้วแปลงทั้งหมดเป็น camelCase, snake_case, kebab-case หรือรูปแบบอื่น ตัวแปลงจะแยกคำได้อย่างถูกต้องแม้ในข้อความผสม เช่น <code>getUserByID</code> หรือ <code>HTTP response</code></p>

<h2>ใช้เครื่องมือแปลงรูปแบบตัวอักษรนี้ทำอะไรได้บ้าง</h2>
<ul>
    <li>แปลงเป็น camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, ตัวพิมพ์เล็ก หรือ ตัวพิมพ์ใหญ่</li>
    <li>แปลงทั้งรายการพร้อมกัน: แต่ละบรรทัดจะถูกแปลงแยกกัน</li>
    <li>ใช้ได้กับทุกภาษา รวมถึงตัวอักษรที่มีเครื่องหมายกำกับ</li>
</ul>

<h2>วิธีแปลงรูปแบบตัวอักษร</h2>
<ol>
    <li>วางข้อความของคุณลงในช่องข้อมูลนำเข้า หนึ่งชื่อต่อหนึ่งบรรทัด</li>
    <li>เลือกรูปแบบที่ต้องการ</li>
    <li>คัดลอกผลลัพธ์</li>
</ol>

<h2>รูปแบบการตั้งชื่อโดยสังเขป</h2>
<table>
    <thead><tr><th>รูปแบบ</th><th>ตัวอย่าง</th><th>พบได้ทั่วไปใน</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>ตัวแปรใน JavaScript และ Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>ชื่อคลาสและคอมโพเนนต์</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby และคอลัมน์ฐานข้อมูล</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, คลาส CSS และชื่อไฟล์</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>ค่าคงที่และตัวแปรสภาพแวดล้อม</td></tr>
    </tbody>
</table>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
