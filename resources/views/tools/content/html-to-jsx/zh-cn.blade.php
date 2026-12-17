{{-- html-to-jsx page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>将 HTML 转换为 React 可用的 JSX</h2>
<p>把模板、设计工具或旧页面中的标记复制到 React 组件里，往往需要手动修改几十个属性。把 HTML 粘贴到这里，即可得到能直接放进组件的 JSX。</p>

<h2>它能做什么？</h2>
<ul>
    <li>重命名属性：<code>class</code> 改为 <code>className</code>，<code>for</code> 改为 <code>htmlFor</code>，<code>tabindex</code> 改为 <code>tabIndex</code> 等。</li>
    <li>将内联样式转换为 style 对象。</li>
    <li>让 <code>&lt;img /&gt;</code>、<code>&lt;input /&gt;</code> 等空元素标签自闭合。</li>
    <li>用 Fragment 包裹多个根元素，或直接包装成完整组件。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将 HTML 粘贴到“输入”窗格。</li>
    <li>如果需要现成的组件，请开启“包装为组件”。</li>
    <li>将 JSX 复制到你的项目中。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />
