{{-- jwt-decoder page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ถอดรหัส JSON Web Token</h2>
<p>JWT ประกอบด้วยสามส่วนแบบ Base64URL ที่คั่นด้วยจุด ได้แก่ header, payload ที่เก็บ claims และ signature วางโทเคนเพื่ออ่าน header และ payload ในรูปแบบ JSON ที่จัดรูปแบบแล้ว และตรวจสอบว่าโทเคนจะหมดอายุเมื่อใด</p>

<h2>ทำอะไรได้บ้างกับเครื่องถอดรหัส JWT นี้</h2>
<ul>
    <li>อ่าน header (อัลกอริทึมและประเภทของโทเคน) และ payload ในรูปแบบ JSON ที่จัดรูปแบบแล้ว</li>
    <li>ดูเวลาออกให้ เวลาใช้ไม่ได้ก่อน และเวลาหมดอายุเป็นวันที่อ่านง่าย พร้อมสถานะที่ชัดเจนว่าหมดอายุแล้วหรือยังใช้ได้อยู่</li>
    <li>วางทั้ง <code>Authorization</code> header ได้เลย ระบบจะตัดคำนำหน้า <code>Bearer</code> ออกให้อัตโนมัติ</li>
</ul>

<h2>วิธีถอดรหัส JWT</h2>
<ol>
    <li>วางโทเคนในช่อง Input หรือคลิก Sample</li>
    <li>อ่าน header, payload และข้อมูลเวลาในช่อง Output</li>
</ol>

<h2>Claims ของ JWT ที่พบบ่อย</h2>
<table>
    <thead><tr><th>Claim</th><th>ความหมาย</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: โทเคนนี้เป็นของใคร มักเป็นรหัสผู้ใช้</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: ผู้ที่สร้างโทเคน</td></tr>
        <tr><td><code>aud</code></td><td>Audience: โทเคนนี้มีไว้สำหรับใคร</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: เวลาที่สร้างโทเคน</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: โทเคนยังใช้ไม่ได้ก่อนเวลานี้</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: โทเคนใช้ไม่ได้หลังเวลานี้</td></tr>
    </tbody>
</table>
