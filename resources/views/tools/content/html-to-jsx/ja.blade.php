{{-- html-to-jsx page content (ja). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTMLをReactのJSXに変換</h2>
<p>テンプレート、デザインツール、古いページのマークアップをReactコンポーネントに移すと、多くの属性を手で直す必要があります。HTMLを貼り付ければ、そのままコンポーネントに使えるJSXになります。</p>

<h2>できること</h2>
<ul>
    <li><code>class</code>→<code>className</code>、<code>for</code>→<code>htmlFor</code>、<code>tabindex</code>→<code>tabIndex</code> などの属性名を変換します。</li>
    <li>インラインスタイルをstyleオブジェクトにします。</li>
    <li><code>&lt;img /&gt;</code> や <code>&lt;input /&gt;</code> などの空要素を自己終了タグにします。</li>
    <li>複数のルート要素をフラグメント、またはコンポーネント全体で囲みます。</li>
</ul>

<h2>使い方</h2>
<ol>
    <li>入力欄にHTMLを貼り付けます。</li>
    <li>すぐ使えるコンポーネントが欲しい場合は「コンポーネントで囲む」をオンにします。</li>
    <li>JSXをプロジェクトにコピーします。</li>
</ol>

<h2>使用例</h2>
<x-tool-example :tool="$tool" />
