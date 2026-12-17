{{-- case-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>네이밍 케이스 간 텍스트 변환</h2>
<p>변수, 컬럼, 키 이름을 순식간에 바꿔 보세요. 한 줄에 이름 하나씩 붙여 넣으면 camelCase, snake_case, kebab-case 등 원하는 케이스로 한꺼번에 변환합니다. <code>getUserByID</code>나 <code>HTTP response</code>처럼 섞인 입력도 단어를 올바르게 나눕니다.</p>

<h2>이 대소문자 변환기로 할 수 있는 작업</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, 소문자, 대문자로 변환할 수 있습니다.</li>
    <li>목록 전체를 한 번에 변환합니다. 각 줄은 따로 변환됩니다.</li>
    <li>악센트 문자를 포함한 모든 언어를 사용할 수 있습니다.</li>
</ul>

<h2>대소문자 변환 방법</h2>
<ol>
    <li>입력 창에 텍스트를 붙여 넣습니다. 한 줄에 이름 하나씩 입력하세요.</li>
    <li>변환할 케이스를 선택합니다.</li>
    <li>결과를 복사합니다.</li>
</ol>

<h2>한눈에 보는 네이밍 케이스</h2>
<table>
    <thead><tr><th>케이스</th><th>예시</th><th>주로 사용하는 곳</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript 및 Java 변수</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>클래스 및 컴포넌트 이름</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby 및 데이터베이스 컬럼</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS 클래스 및 파일 이름</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>상수 및 환경 변수</td></tr>
    </tbody>
</table>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
