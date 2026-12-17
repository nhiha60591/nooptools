{{-- markdown-to-html page content (th). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>แปลง Markdown เป็น HTML</h2>
<p>พิมพ์ Markdown แล้วรับ HTML ที่สะอาดไปวางในระบบจัดการเนื้อหา เทมเพลตอีเมล หรือหน้าเว็บได้ทันที พรีวิวสดจะแสดงให้เห็นว่าผลลัพธ์จะออกมาหน้าตาเป็นอย่างไรขณะที่คุณพิมพ์</p>

<h2>ใช้ตัวแปลงนี้ทำอะไรได้บ้าง</h2>
<ul>
    <li>แปลง Markdown แบบ GitHub ได้ทั้งหัวข้อ รายการ ลิงก์ รูปภาพ ตาราง รายการงาน และบล็อกโค้ดแบบมีรั้ว</li>
    <li>ดูพรีวิวของ HTML ที่แสดงผลแล้วสดๆ ใต้ตัวแก้ไข</li>
    <li>เปิดไฟล์ <code>.md</code> และดาวน์โหลดผลลัพธ์เป็นไฟล์ <code>.html</code></li>
</ul>

<h2>วิธีแปลง Markdown เป็น HTML</h2>
<ol>
    <li>พิมพ์หรือวาง Markdown ในช่องอินพุต หรือคลิกเปิดไฟล์</li>
    <li>ตรวจดูผลลัพธ์ในส่วนพรีวิว</li>
    <li>คัดลอก HTML หรือดาวน์โหลด</li>
</ol>

<h2>ตารางอ้างอิง Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>ต้องการทำทิศทางกลับกัน? ใช้<a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">ตัวแปลง HTML เป็น Markdown</a></p>

<h2>ตัวอย่าง</h2>
<x-tool-example :tool="$tool" />
