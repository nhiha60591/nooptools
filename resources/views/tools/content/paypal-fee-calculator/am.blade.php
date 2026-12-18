{{-- paypal-fee-calculator page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>የPayPal ክፍያዎችን በሁለቱም አቅጣጫ ያስሉ</h2>
<p>PayPal ከአንድ ክፍያ ምን ያህል እንደሚወስድ ወይም ከክፍያዎች በኋላ ሙሉውን መጠን ለመቀበል ምን ያህል መጠየቅ እንዳለብዎ ይወቁ።</p>

<h2>እንዴት እንደሚጠቀሙ</h2>
<ol>
    <li>በ<strong>ቅንብሮች</strong> ስር <strong>ሁነታ</strong> ይምረጡ፡ "በመጠን ላይ ክፍያ" ወይም "የሚጠየቅ መጠን"።</li>
    <li><strong>የክፍያ መጠን</strong>ን ወይም <strong>መቀበል የሚፈልጉት መጠን</strong>ን ያስገቡ።</li>
    <li><strong>የክፍያ አይነት</strong>ን ይምረጡ፣ ከሌላ አገር ለሚመጡ ክፍያዎች ደግሞ <strong>ዓለም አቀፍ</strong>ን ያብሩ።</li>
    <li>ክፍያውን እና የሚቀበሉትን ወይም መጠየቅ ያለብዎትን መጠን ያንብቡ።</li>
</ol>

<h2>የPayPal ክፍያዎች በአጭሩ (አሜሪካ)</h2>
<table>
    <thead>
        <tr><th>የክፍያ አይነት</th><th>ክፍያ</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>የካርድ ክፍያ</td><td>2.99% + 0.49</td></tr>
        <tr><td>ዕቃዎች እና አገልግሎቶች</td><td>2.99%</td></tr>
        <tr><td>ዓለም አቀፍ ክፍያዎች</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>የምንዛሬ ልወጣ ክፍያዎች አልተካተቱም።</p>

<h2>ምሳሌ</h2>
<p>አንድ ደንበኛ በPayPal Checkout 100.00 ይከፍላል። PayPal 3.98 ይወስዳል፣ ስለዚህ 96.02 ወደ መለያዎ ይደርሳል። ሙሉውን 100.00 ለመቀበል በምትኩ 104.12 ይጠይቁ።</p>
<x-calculator-example :tool="$tool" />
