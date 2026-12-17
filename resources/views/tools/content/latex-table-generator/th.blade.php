{{-- latex-table-generator page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>สร้างตาราง LaTeX จากสเปรดชีต</h2>
<p>การพิมพ์ LaTeX tabular ด้วยมือต้องคอยนับเครื่องหมาย ampersand และ escape สัญลักษณ์พิเศษเอง วางผลลัพธ์จาก Excel, Google Sheets หรือไฟล์ CSV แล้วรับตารางที่พร้อมใช้ในงานวิจัยหรือวิทยานิพนธ์ของคุณ</p>

<h2>ใช้งานได้อย่างไรบ้าง</h2>
<ul>
    <li>สร้างสภาพแวดล้อม <code>table</code> และ <code>tabular</code> ที่สมบูรณ์</li>
    <li>Escape <code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> และอักขระพิเศษอื่น ๆ</li>
    <li>ทำให้แถวหัวตารางเป็นตัวหนาและเพิ่มเส้นขอบ หรือจะเลือกแบบเรียบง่ายก็ได้</li>
    <li>จัดแนวคอลัมน์ให้ชิดซ้าย กึ่งกลาง หรือชิดขวา</li>
</ul>

<h2>วิธีใช้งาน</h2>
<ol>
    <li>คัดลอกเซลล์จากสเปรดชีตของคุณแล้ววางลงในช่อง Input</li>
    <li>เลือกการจัดแนว หัวตาราง และเส้นขอบ</li>
    <li>คัดลอก LaTeX ไปใส่ในเอกสารของคุณแล้วแก้ไขคำอธิบายตาราง</li>
</ol>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
