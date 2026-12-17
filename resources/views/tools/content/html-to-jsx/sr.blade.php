{{-- html-to-jsx page content (sr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Претворите HTML у JSX за React</h2>
<p>Копирање кода из шаблона, алата за дизајн или старе странице у React компоненту значи да морате ручно да поправљате десетине атрибута. Налепите HTML овде и добијте JSX који можете одмах да убаците у компоненту.</p>

<h2>Шта можете да урадите?</h2>
<ul>
    <li>Преименујете атрибуте: <code>class</code> у <code>className</code>, <code>for</code> у <code>htmlFor</code>, <code>tabindex</code> у <code>tabIndex</code> и још неке.</li>
    <li>Инлајн стилове претворите у style објекте.</li>
    <li>Самозатворите празне ознаке попут <code>&lt;img /&gt;</code> и <code>&lt;input /&gt;</code>.</li>
    <li>Више коренских елемената омотајте у фрагмент или у целу компоненту.</li>
</ul>

<h2>Како да користите</h2>
<ol>
    <li>Налепите HTML у поље Улаз.</li>
    <li>Укључите Омотај у компоненту ако желите готову компоненту.</li>
    <li>Копирајте JSX у свој пројекат.</li>
</ol>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />
