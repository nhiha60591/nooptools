{{-- html-to-jsx page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React를 위해 HTML을 JSX로 바꾸기</h2>
<p>템플릿, 디자인 도구, 또는 오래된 페이지에서 가져온 마크업을 React 컴포넌트에 붙여 넣으면 속성을 하나씩 손으로 고쳐야 하는 번거로움이 생깁니다. 여기에 HTML을 붙여 넣으면 컴포넌트에 바로 넣을 수 있는 JSX를 얻을 수 있습니다.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>속성 이름 바꾸기: <code>class</code>는 <code>className</code>으로, <code>for</code>는 <code>htmlFor</code>로, <code>tabindex</code>는 <code>tabIndex</code>로 바꾸는 등 여러 속성을 변환합니다.</li>
    <li>인라인 스타일을 style 객체로 바꾸기.</li>
    <li><code>&lt;img /&gt;</code>와 <code>&lt;input /&gt;</code> 같은 void 태그를 자체 닫힘 태그로 바꾸기.</li>
    <li>여러 개의 최상위 요소를 fragment로 감싸거나, 전체를 하나의 컴포넌트로 감싸기.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>입력 창에 HTML을 붙여 넣으세요.</li>
    <li>바로 쓸 수 있는 컴포넌트를 원하면 “컴포넌트로 감싸기”를 켜세요.</li>
    <li>JSX를 복사해서 프로젝트에 붙여 넣으세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
