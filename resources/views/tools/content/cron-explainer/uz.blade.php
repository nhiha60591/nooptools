{{-- cron-explainer page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cron jadvalini bir qarashda o‘qing</h2>
<p>Crontab faylingizdagi qatorni buyruq bilan yoki buyruqsiz joylashtiring. Har bir maydon nimani anglatishini va keyingi beshta ishga tushish vaqtini ko‘rasiz. Bir nechta jadvalni birdan tekshirish uchun qo‘shimcha qatorlar qo‘shing.</p>

<h2>Keng tarqalgan jadvallar</h2>
<table>
    <thead>
        <tr><th>Jadval</th><th>Ishga tushishi</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Har 5 daqiqada</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Har soatda, soat boshida</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Dushanbadan jumagacha soat 8:30 da</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Har oyning birinchi kuni yarim tunda</td></tr>
        <tr><td><code>@weekly</code></td><td>Har yakshanba yarim tunda</td></tr>
    </tbody>
</table>

<h2>Serverning vaqt mintaqasini tekshiring</h2>
<p>Bu yerdagi ishga tushish vaqtlari sizning vaqt mintaqangiz bo‘yicha ko‘rsatiladi. Cron esa serverning vaqt mintaqasidan foydalanadi, u ko‘pincha UTC bo‘ladi, shuning uchun vazifa siz uchun boshqa soatda ishlashi mumkin.</p>
