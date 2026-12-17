{{-- inches-to-pixels page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>인치를 픽셀로 변환하기</h2>
<p>300 DPI에서 4×6인치 사진은 몇 픽셀일까요? 1200px 이미지는 얼마나 크게 인쇄될까요? 값과 DPI를 입력해서 확인해 보세요.</p>

<h2>이 도구로 할 수 있는 일</h2>
<ul>
    <li>인치를 픽셀로, 또는 픽셀을 인치로 변환합니다.</li>
    <li>원하는 DPI를 사용할 수 있습니다. 화면용은 96, 인쇄용은 300을 많이 씁니다.</li>
    <li>여러 값을 한 번에 변환합니다. 한 줄에 하나씩 입력하세요.</li>
    <li><code>in</code>, <code>"</code>, <code>px</code>같은 단위를 함께 입력해도 무시됩니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>DPI를 설정합니다.</li>
    <li>값을 한 줄에 하나씩 입력합니다.</li>
    <li>반대 방향으로 변환하려면 바꾸기를 사용하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
