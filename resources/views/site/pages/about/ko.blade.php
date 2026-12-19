{{-- about page content (ko). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }}는 일상 작업을 위한 작고 무료인 도구 모음입니다. 코드 정리와 검증, 단위·색상·날짜 변환, 데이터 인코딩과 디코딩, 테스트 값 생성, 텍스트 정리 등을 할 수 있습니다.</p>
<p>{{ config('app.name') }}(Noop Tools라고도 씀)는 독립 프로젝트이며 nopTools 또는 nopCommerce와 관련이 없습니다.</p>

<h2>방해하지 않도록 만들었습니다</h2>
<ul>
    <li><strong>빠릅니다.</strong> 모든 도구가 바로 열리고 입력하는 대로 결과가 업데이트됩니다. 설치할 것도, 만들어야 할 계정도 없습니다.</li>
    <li><strong>무료입니다.</strong> 모든 도구를 횟수 제한 없이 무료로 사용할 수 있습니다.</li>
    <li><strong>여러 언어를 지원합니다.</strong> 더 많은 사람이 자신의 언어로 사용할 수 있도록 {{ count(config('app.supported_locales')) }}개 언어로 번역되어 있습니다.</li>
</ul>

<h2>설계부터 개인정보 보호</h2>
<p>도구는 전적으로 브라우저에서 실행됩니다. 입력한 텍스트, 파일, 값은 사용자의 기기에서 처리되며 저희 서버로 업로드되지 않습니다. 그래서 코드, 로그처럼 공유하고 싶지 않은 데이터에도 안심하고 사용할 수 있습니다.</p>
<p>어떤 도구가 유용한지 알기 위해 Google 애널리틱스를 사용하며, 법이 요구하는 지역에서는 동의한 경우에만 사용합니다. 수집하는 내용은 <a href="{{ route('site.privacy') }}">개인정보 처리방침</a>에 자세히 설명되어 있습니다.</p>

<h2>문의하기</h2>
<p>버그나 어색한 번역을 발견했거나 새 도구 아이디어가 있다면 <a href="{{ route('site.contact') }}">문의 페이지</a>로 알려 주세요.</p>
