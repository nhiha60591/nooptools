{{-- cron-explainer page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>የክሮን መርሐግብርን በአንድ ጨረፍታ ያንብቡ</h2>
<p>ከ crontab ፋይልዎ አንድ መስመር ይለጥፉ፤ ትዕዛዙ ቢካተትም ባይካተትም ችግር የለውም። እያንዳንዱ መስክ ምን እንደሚያመለክት እና የሚቀጥሉትን አምስት የሥራ ጊዜዎች ያያሉ። ብዙ መርሐግብሮችን በአንድ ጊዜ ለመፈተሽ ተጨማሪ መስመሮችን ያክሉ።</p>

<h2>በብዛት የሚጠቀሙ መርሐግብሮች</h2>
<table>
    <thead>
        <tr><th>መርሐግብር</th><th>የሚሠራበት ጊዜ</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>በየ5 ደቂቃው</td></tr>
        <tr><td><code>0 * * * *</code></td><td>በየሰዓቱ፣ ልክ ሰዓቱ ሲጀምር</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>ከሰኞ እስከ ዓርብ በ8:30</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>በየወሩ የመጀመሪያ ቀን እኩለ ሌሊት ላይ</td></tr>
        <tr><td><code>@weekly</code></td><td>በየእሁዱ እኩለ ሌሊት ላይ</td></tr>
    </tbody>
</table>

<h2>የአገልጋዩን የሰዓት ሰቅ ያረጋግጡ</h2>
<p>እዚህ የሚታዩት የሥራ ጊዜዎች የእርስዎን የሰዓት ሰቅ ይጠቀማሉ። ክሮን ግን የአገልጋዩን ይጠቀማል፤ እሱም ብዙ ጊዜ UTC ነው። ስለዚህ ሥራው ለእርስዎ በተለየ ሰዓት ሊሠራ ይችላል።</p>
