{{-- text-diff page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>두 텍스트에서 달라진 부분 찾기</h2>
<p>계약서, 글, 목록, 코드 등 두 버전을 비교해 보세요. 추가된 줄과 삭제된 줄은 색으로 표시되고, 변경된 단어는 눈에 띄게 강조됩니다.</p>

<h2>두 텍스트를 비교하는 방법</h2>
<ol>
    <li>첫 번째 버전을 <strong>원본 텍스트</strong>에 붙여넣으세요.</li>
    <li>두 번째 버전을 <strong>변경된 텍스트</strong>에 붙여넣으세요.</li>
    <li><strong>대소문자 무시</strong> 또는 <strong>공백 무시</strong>를 켜면 사소한 차이를 숨길 수 있습니다.</li>
    <li>결과를 확인하거나 .diff 파일로 다운로드하세요.</li>
</ol>

<h2>결과 읽는 방법</h2>
<table>
    <thead>
        <tr><th>표시</th><th>의미</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>원본 텍스트에만 있는 줄</td></tr>
        <tr><td><code>+</code></td><td>변경된 텍스트에만 있는 줄</td></tr>
        <tr><td>표시 없음</td><td>두 텍스트에 모두 있는 줄</td></tr>
    </tbody>
</table>
<p>수정된 줄은 두 번 나타납니다. 한 번은 삭제된 줄로, 한 번은 추가된 줄로 표시됩니다. 왼쪽의 숫자는 각 텍스트에서의 줄 번호입니다.</p>
