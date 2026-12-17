{{-- data-storage-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>데이터 용량 변환</h2>
<p>1 TB 드라이브가 931 GB로 표시되는 이유, 1 기가바이트가 몇 메가바이트인지, 파일이 몇 비트인지 알아보세요.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>십진 단위(kB, MB, GB, TB, PB)와 이진 단위(KiB, MiB, GiB, TiB, PiB)를 지원합니다.</li>
    <li>한 줄에 하나씩 입력하면 여러 값을 한꺼번에 변환할 수 있습니다.</li>
    <li><code>1 TB</code>처럼 숫자 뒤에 단위를 붙이면 그 줄은 해당 단위를 기준으로 변환됩니다.</li>
    <li><em>모든 단위</em>를 선택하면 하나의 값을 모든 단위로 한 번에 볼 수 있습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>변환할 원래 단위와 바꿀 단위를 선택하세요.</li>
    <li>값을 한 줄에 하나씩 입력하세요.</li>
    <li>결과를 복사하거나, 바꾸기를 눌러 거꾸로 변환하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
