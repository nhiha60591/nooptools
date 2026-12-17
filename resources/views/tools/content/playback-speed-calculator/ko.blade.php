{{-- playback-speed-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>더 빠른 속도로 시청할 때 걸리는 시간 계산</h2>
<p>강의, 수업, 팟캐스트는 보통 1.5× 또는 2× 속도로 시청합니다. 실제로 얼마나 걸리는지, 그리고 얼마나 많은 시간을 아낄 수 있는지 확인해 보세요.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>재생 시간을 <code>1:23:45</code>, <code>45:10</code>, 초 단위 또는 <code>1h 20m</code> 형식으로 입력할 수 있습니다.</li>
    <li>0.5×에서 3×까지 속도를 고를 수 있습니다.</li>
    <li>변경된 재생 시간과 절약되거나 늘어난 시간을 확인할 수 있습니다.</li>
    <li>여러 재생 시간을 한 번에 변환할 수 있습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>재생 시간을 한 줄에 하나씩 입력하세요.</li>
    <li>재생 속도를 선택하세요.</li>
    <li>바뀐 시간을 확인하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
