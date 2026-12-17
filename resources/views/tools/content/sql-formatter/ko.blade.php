{{-- sql-formatter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL 쿼리 보기 좋게 정리하기</h2>
<p>코드, ORM 로그 또는 느린 쿼리 보고서에서 한 줄로 길게 이어진 쿼리를 붙여넣으면 절마다 줄을 나눈 깔끔한 SQL로 바꿔 드립니다. 읽기 쉬운 SQL은 검토하고 디버깅하기도, 풀 리퀘스트에 붙여넣기도 더 편합니다.</p>

<h2>이 SQL 포매터로 할 수 있는 작업</h2>
<ul>
    <li>Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server 또는 Oracle PL/SQL 방언에 맞춰 포맷합니다.</li>
    <li>키워드를 대문자 또는 소문자로 쓰거나 입력한 그대로 유지할 수 있습니다.</li>
    <li>들여쓰기를 공백 2칸, 공백 4칸 또는 탭으로 설정할 수 있습니다.</li>
    <li>세미콜론으로 구분된 여러 문장을 한 번에 포맷합니다.</li>
</ul>

<h2>SQL 포맷하는 방법</h2>
<ol>
    <li>입력 영역에 SQL을 붙여넣거나 파일 열기를 클릭해 <code>.sql</code> 파일을 불러옵니다.</li>
    <li>사용하는 데이터베이스에 맞는 방언, 키워드 대소문자, 들여쓰기 방식을 고릅니다.</li>
    <li>결과를 복사하거나 <code>.sql</code> 파일로 내려받습니다.</li>
</ol>

<h2>알아두면 좋은 점</h2>
<p>이 포매터는 공백과 키워드 대소문자만 바꿉니다. 쿼리를 실행하지 않고 어떤 데이터베이스에도 연결하지 않으므로, 테이블이나 컬럼이 실제로 존재하는지는 확인할 수 없습니다.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
