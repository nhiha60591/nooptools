{{-- 2fa-code-generator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>비밀 키로 2FA 코드 받기</h2>
<p>2단계 인증(2FA)을 사용하면 30초마다 바뀌는 6자리 코드를 입력해야 합니다. 인증 앱은 비밀 키로 이 코드를 만들며, 이 도구도 같은 방식으로 코드를 만듭니다. 키를 붙여넣으면 현재 코드와 다음 코드까지 남은 시간이 표시됩니다.</p>
<p>모든 작업은 브라우저에서 처리됩니다. 비밀 키는 서버로 전송되거나 저장되지 않습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li>설정 중인 사이트 또는 백업해 둔 곳에서 2FA 비밀 키를 복사하세요.</li>
    <li>왼쪽에 붙여넣으세요. <code>otpauth://</code> 링크나 한 줄에 하나씩 적은 여러 개의 키도 붙여넣을 수 있습니다.</li>
    <li>남은 시간이 끝나기 전에 코드를 복사하세요. 새 코드는 자동으로 표시됩니다.</li>
    <li><strong>자릿수</strong>, <strong>주기(초)</strong>, <strong>알고리즘</strong>은 사이트에서 표준이 아닌 설정을 요구할 때만 변경하세요.</li>
</ol>

<h2>붙여넣을 수 있는 형식</h2>
<table>
    <thead>
        <tr><th>입력</th><th>예시</th></tr>
    </thead>
    <tbody>
        <tr><td>비밀 키</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>공백이 포함된 비밀 키</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>QR 코드의 otpauth:// 링크</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p><code>otpauth://</code> 링크에 들어 있는 자릿수, 주기 등의 설정은 옵션보다 우선 적용됩니다.</p>

<h2>2FA 코드가 만들어지는 방식</h2>
<p>이 코드는 Google Authenticator, Microsoft Authenticator, Authy 및 대부분의 웹사이트에서 사용하는 TOTP 표준(RFC 6238)을 따릅니다.</p>
<ol>
    <li>비밀 키를 Base32에서 바이트로 디코딩합니다. 이 값은 사용자와 웹사이트가 함께 가지고 있습니다.</li>
    <li>현재 시간을 30초 단위로 나누어, 누구나 같은 단계 번호를 얻게 됩니다.</li>
    <li>비밀 키를 사용해 단계 번호의 HMAC-SHA1을 계산하고, 이를 6자리 숫자로 줄입니다.</li>
    <li>웹사이트도 같은 계산을 하며, 숫자가 일치하면 로그인됩니다.</li>
</ol>
<p>필요한 것은 시간과 비밀 키뿐이므로 오프라인에서도 코드를 만들 수 있습니다. 다만 기기의 시계가 정확해야 합니다.</p>

<h2>비밀 키를 안전하게 보관하세요</h2>
<ul>
    <li>2FA 비밀 키는 비밀번호만큼 중요합니다. 키를 가진 사람은 누구나 내 코드를 만들 수 있습니다.</li>
    <li>백업은 비밀번호 관리자나 암호화된 메모에 보관하고, 일반 이메일이나 채팅에는 절대 남기지 마세요.</li>
    <li>비밀 키는 이 도구처럼 브라우저에서만 실행되는 도구에만 붙여넣으세요.</li>
</ul>
