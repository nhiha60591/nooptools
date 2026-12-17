{{-- lua-beautifier page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>格式化 Lua 代码</h2>
<p>整理用于游戏、Neovim 配置、Roblox 或嵌入式系统的 Lua 脚本。本工具使用的格式化程序是 StyLua，经编译后直接在浏览器中运行，因此输出结果与命令行工具完全一致。</p>

<h2>它能做什么？</h2>
<ul>
    <li>使用 2 个空格、4 个空格或制表符重新缩进。</li>
    <li>字符串可统一使用双引号或单引号。</li>
    <li>支持格式化 Lua 5.1–5.4 和 Luau（Roblox）。</li>
    <li>显示语法错误所在的行号和列号。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将 Lua 代码粘贴到“输入”窗格，或打开一个 <code>.lua</code> 文件。</li>
    <li>选择缩进方式和引号风格。</li>
    <li>复制或下载格式化后的代码。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />
