{{-- contact page content (ko). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>모든 메시지를 읽습니다. 가장 빠른 연락 방법은 이메일입니다.</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>포함하면 좋은 내용</h2>
<ul>
    <li><strong>버그 신고:</strong> 도구 주소, 입력한 내용, 기대한 결과, 실제로 일어난 일. 민감한 정보는 포함하지 마세요.</li>
    <li><strong>번역 수정:</strong> 페이지, 언어, 제안하는 표현.</li>
    <li><strong>도구 아이디어:</strong> 하려는 작업과 지금은 어떻게 하고 있는지.</li>
    <li><strong>개인정보 관련 요청:</strong> 계정이 있다면 계정 이메일 주소와 원하는 조치. 권리에 대해서는 <a href="{{ route('site.privacy') }}">개인정보 처리방침</a>을 참고하세요.</li>
</ul>

<p>보통 영업일 기준 며칠 안에 답변드립니다. 답변은 영어로 드릴 수 있으며, 다른 언어로 답변할 때는 번역 도구를 사용할 수 있습니다.</p>
