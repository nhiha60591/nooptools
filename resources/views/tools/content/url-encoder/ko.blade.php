{{-- url-encoder page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URL 인코딩 및 디코딩</h2>
<p>URL에는 제한된 문자만 사용할 수 있습니다. 공백, 악센트 문자, <code>&amp;</code>나 <code>=</code> 같은 기호는 퍼센트 인코딩해야 하며, 예를 들어 공백은 <code>%20</code>이 됩니다. 이 도구를 사용하면 쿼리 문자열에 넣을 값을 인코딩하거나, 인코딩된 URL을 디코딩해서 내용을 읽을 수 있습니다.</p>

<h2>이 도구로 할 수 있는 작업</h2>
<ul>
    <li>단일 값(URL 구성 요소) 또는 전체 URL을 인코딩합니다.</li>
    <li>퍼센트 인코딩된 텍스트를 디코딩합니다. 폼 데이터에서 공백으로 쓰이는 <code>+</code>도 포함됩니다.</li>
    <li>목록을 인코딩하거나 디코딩합니다. 각 줄은 별도로 처리됩니다.</li>
    <li>방금 한 작업을 되돌리려면 교환 버튼을 클릭합니다.</li>
</ul>

<h2>URL을 인코딩 또는 디코딩하는 방법</h2>
<ol>
    <li>입력 창에 텍스트나 URL을 붙여넣습니다.</li>
    <li>인코딩 또는 디코딩, 그리고 URL 구성 요소 또는 전체 URL을 선택합니다.</li>
    <li>결과를 복사합니다.</li>
</ol>

<h2>URL 구성 요소인가, 전체 URL인가?</h2>
<p>검색어처럼 URL 안에 넣을 값에는 <strong>URL 구성 요소</strong>를 선택합니다. 이 옵션은 <code>/</code>, <code>?</code>, <code>&amp;</code>를 포함한 모든 특수 문자를 인코딩합니다. 주소 전체에는 <strong>전체 URL</strong>을 선택합니다. 이 옵션은 URL의 구조를 이루는 문자를 그대로 두므로 링크가 계속 동작합니다.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
