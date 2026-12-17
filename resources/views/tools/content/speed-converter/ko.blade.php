{{-- speed-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>속도 단위 변환</h2>
<p>제한 속도를 km/h에서 mph로, 풍속을 노트에서 m/s로, 또는 훈련용 달리기 페이스를 변환해 보세요.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>m/s, km/h, mph, 노트, ft/s, 마하를 지원합니다.</li>
    <li>여러 값을 한 번에 변환할 수 있습니다. 한 줄에 하나씩 입력하세요.</li>
    <li><code>20 kn</code>처럼 숫자 뒤에 단위를 붙이면 그 줄은 해당 단위에서 변환됩니다.</li>
    <li><em>모든 단위</em>를 선택하면 하나의 값을 모든 단위로 한꺼번에 볼 수 있습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>변환할 원래 단위와 바꿀 단위를 선택하세요.</li>
    <li>값을 한 줄에 하나씩 입력하세요.</li>
    <li>결과를 복사하거나, 바꾸기를 눌러 반대로 변환하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
