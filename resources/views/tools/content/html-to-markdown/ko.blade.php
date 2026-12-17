{{-- html-to-markdown page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML을 Markdown으로 변환하기</h2>
<p>이 변환기는 HTML을 읽기 쉬운 Markdown으로 바꿔 줍니다. 웹 페이지, 이메일 템플릿, CMS 내보내기 파일을 붙여넣으면 README, Hugo나 Jekyll 같은 정적 사이트 생성기, 위키, 문서 사이트에 바로 사용할 수 있는 Markdown을 얻을 수 있습니다.</p>

<h2>이 변환기로 할 수 있는 것은?</h2>
<ul>
    <li>제목, 단락, 굵은 글씨, 기울임꼴, 링크, 이미지, 인용문, 코드 블록을 변환합니다.</li>
    <li>중첩된 글머리 기호 목록과 번호 목록을 올바른 들여쓰기와 함께 유지합니다.</li>
    <li>CommonMark 또는 GitHub Flavored Markdown(GFM) 중 하나를 고를 수 있습니다. GFM에는 표, 취소선, 작업 목록이 추가됩니다.</li>
    <li>컴퓨터에 있는 .html 파일을 열고, 결과를 복사하거나 .md 파일로 내려받을 수 있습니다.</li>
    <li>Windows, macOS, Linux, Android, iOS의 최신 브라우저에서 사용할 수 있습니다.</li>
</ul>

<h2>HTML을 Markdown으로 변환하는 방법</h2>
<ol>
    <li>입력 창에 HTML을 붙여넣거나 '파일 열기'를 클릭해 .html 파일을 불러옵니다.</li>
    <li>Markdown 방식을 선택합니다. 표와 작업 목록이 필요하면 GitHub Flavored를, 엄격한 표준을 원하면 CommonMark를 고르세요.</li>
    <li>입력하는 동안 출력 창에 Markdown이 나타납니다.</li>
    <li>'복사'를 클릭해 복사하거나, '다운로드'를 클릭해 .md 파일로 저장합니다.</li>
</ol>

<h2>어떻게 작동하나요?</h2>
<p>입력한 HTML은 웹 페이지를 화면에 표시하는 것과 같은 브라우저 자체의 HTML 파서로 분석됩니다. 그래서 형식이 엉성하거나 불완전한 마크업도 브라우저가 읽는 방식 그대로 해석됩니다. 스크립트, 스타일, 양식은 무시되며, 어떤 내용도 실행되거나 내려받아지지 않습니다.</p>
<p>변환은 전적으로 사용자의 기기에서 이루어집니다. 입력한 HTML은 저희 서버로 전송되지 않습니다.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
