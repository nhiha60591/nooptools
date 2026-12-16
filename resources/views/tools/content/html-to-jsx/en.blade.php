{{-- html-to-jsx page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Turn HTML into JSX for React</h2>
<p>Copying markup from a template, a design tool or an old page into a React component means fixing dozens of attributes by hand. Paste the HTML here and get JSX you can drop straight into a component.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Rename attributes: <code>class</code> to <code>className</code>, <code>for</code> to <code>htmlFor</code>, <code>tabindex</code> to <code>tabIndex</code> and more.</li>
    <li>Turn inline styles into style objects.</li>
    <li>Self-close void tags like <code>&lt;img /&gt;</code> and <code>&lt;input /&gt;</code>.</li>
    <li>Wrap several root elements in a fragment, or in a whole component.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Paste HTML into the Input pane.</li>
    <li>Turn on Wrap in component if you want a ready-made component.</li>
    <li>Copy the JSX into your project.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
