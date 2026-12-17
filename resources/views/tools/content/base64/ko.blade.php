{{-- base64 page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 인코딩과 디코딩</h2>
<p>Base64는 어떤 데이터든 영문자, 숫자, <code>+</code>, <code>/</code>만 사용해 표현하므로 이메일, JSON, URL, HTTP 헤더에서도 안전하게 전달할 수 있습니다. 이 도구로 텍스트를 Base64로 인코딩하거나, Base64 문자열을 다시 텍스트로 디코딩할 수 있습니다.</p>

<h2>이 도구로 할 수 있는 일</h2>
<ul>
    <li>텍스트를 Base64로 인코딩하고 Base64를 텍스트로 디코딩합니다. 악센트 문자, 이모지, 라틴 문자 이외의 문자도 UTF-8로 완벽하게 지원합니다.</li>
    <li>URL 안전 변형을 사용하면 <code>+</code>와 <code>/</code> 대신 <code>-</code>와 <code>_</code>를 사용합니다. URL과 JWT에 활용할 수 있습니다.</li>
    <li>교환 버튼을 클릭하면 방금 인코딩한 결과를 디코딩하거나, 그 반대로 실행할 수 있습니다.</li>
</ul>

<h2>Base64 인코딩 또는 디코딩 방법</h2>
<ol>
    <li>입력 영역에 텍스트 또는 Base64 문자열을 붙여넣습니다.</li>
    <li>인코딩 또는 디코딩을 선택하고, 필요하면 URL 안전 옵션을 켭니다.</li>
    <li>결과를 복사합니다.</li>
</ol>

<h2>Base64는 암호화가 아닙니다</h2>
<p>누구나 Base64를 디코딩할 수 있으므로, 비밀번호나 비밀 정보를 숨기는 용도로 절대 사용하지 마세요. 또한 데이터 크기가 약 3분의 1 정도 늘어납니다. 3바이트마다 4개의 문자로 바뀌기 때문입니다.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
