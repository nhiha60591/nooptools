{{-- sql-formatter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>格式化 SQL 查询语句</h2>
<p>把代码、ORM 日志或慢查询报告里冗长的单行查询粘贴进来，即可得到每个子句单独一行的整洁 SQL。可读性好的 SQL 更便于审查、调试，也更适合贴到 Pull Request 里。</p>

<h2>这款 SQL 格式化工具能做什么？</h2>
<ul>
    <li>支持按标准 SQL、MySQL、PostgreSQL、SQLite、SQL Server 或 Oracle PL/SQL 格式化。</li>
    <li>关键字可转为大写或小写，也可保持原样。</li>
    <li>可用 2 个空格、4 个空格或制表符缩进。</li>
    <li>可一次格式化多条以分号分隔的语句。</li>
</ul>

<h2>如何格式化 SQL</h2>
<ol>
    <li>将 SQL 粘贴到“输入”窗格，或点击“打开文件”加载 <code>.sql</code> 文件。</li>
    <li>选择数据库所用的方言、关键字大小写和缩进方式。</li>
    <li>复制结果，或下载为 <code>.sql</code> 文件。</li>
</ol>

<h2>注意事项</h2>
<p>格式化工具只会更改空白字符和关键字大小写。它不会执行你的查询，也不会连接任何数据库，因此无法判断表或列是否存在。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />
