{{-- contact page content (az). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Hər mesajı oxuyuruq. Bizimlə əlaqənin ən sürətli yolu e-poçtdur:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Nələri qeyd etməli</h2>
<ul>
    <li><strong>Xəta bildirişləri:</strong> alətin ünvanı, nə daxil etdiyiniz, nə gözlədiyiniz və əvəzində nə baş verdiyi. Həssas məlumat göndərməyin.</li>
    <li><strong>Tərcümə düzəlişləri:</strong> səhifə, dil və təklif etdiyiniz ifadə.</li>
    <li><strong>Alət ideyaları:</strong> nə etmək istədiyiniz və bunu indi necə etdiyiniz.</li>
    <li><strong>Məxfilik sorğuları:</strong> varsa hesabınızın e-poçt ünvanı və nə etməyimizi istədiyiniz. Hüquqlarınız üçün <a href="{{ route('site.privacy') }}">Məxfilik siyasətinə</a> baxın.</li>
</ul>

<p>Adətən bir neçə iş günü ərzində cavab veririk. İngiliscə cavab verə bilərik və digər dillərdə cavab üçün tərcümə alətlərindən istifadə edə bilərik.</p>
