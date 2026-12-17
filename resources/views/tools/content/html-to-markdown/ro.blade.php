{{-- html-to-markdown page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește HTML în Markdown</h2>
<p>Acest convertor transformă HTML în Markdown ușor de citit. Lipește o pagină web, un șablon de e-mail sau un export dintr-un CMS și obții Markdown pe care îl poți folosi într-un README, un generator de site-uri statice precum Hugo sau Jekyll, un wiki sau un site de documentație.</p>

<h2>Ce poți face cu acest convertor?</h2>
<ul>
    <li>Convertește titluri, paragrafe, text îngroșat, text cursiv, linkuri, imagini, citate și blocuri de cod.</li>
    <li>Păstrează listele cu marcatori și listele numerotate imbricate, cu indentarea corectă.</li>
    <li>Alege CommonMark sau Markdown cu aromă GitHub (GFM). GFM adaugă tabele, text tăiat și liste de sarcini.</li>
    <li>Deschide un fișier .html de pe computer, apoi copiază rezultatul sau descarcă-l ca fișier .md.</li>
    <li>Folosește-l pe Windows, macOS, Linux, Android și iOS, în orice browser modern.</li>
</ul>

<h2>Cum convertești HTML în Markdown</h2>
<ol>
    <li>Lipește HTML-ul în panoul Intrare sau apasă Deschide fișier pentru a încărca un fișier .html.</li>
    <li>Alege o variantă de Markdown: GitHub Flavored pentru tabele și liste de sarcini, CommonMark pentru standardul strict.</li>
    <li>Markdown-ul apare în panoul Ieșire pe măsură ce scrii.</li>
    <li>Apasă Copiază pentru a-l copia sau Descarcă pentru a-l salva ca fișier .md.</li>
</ol>

<h2>Cum funcționează?</h2>
<p>HTML-ul tău este analizat de parserul HTML al propriului browser, același care afișează paginile web, așa că și markup-ul confuz sau incomplet este citit așa cum l-ar citi un browser. Scripturile, stilurile și formularele sunt ignorate, iar nimic nu este executat sau descărcat.</p>
<p>Conversia se realizează în întregime pe dispozitivul tău. HTML-ul tău nu este niciodată încărcat pe serverele noastre.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
