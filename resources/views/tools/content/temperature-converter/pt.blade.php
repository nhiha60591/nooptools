{{-- temperature-converter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converter temperaturas</h2>
<p>Confira o clima em outro país, ajuste o forno seguindo uma receita estrangeira ou trabalhe em Kelvin na aula de ciências.</p>

<h2>O que você pode fazer com ele?</h2>
<ul>
    <li>Suporta Celsius, Fahrenheit, Kelvin e Rankine, incluindo valores negativos.</li>
    <li>Converta vários valores de uma vez, um por linha.</li>
    <li>Adicione uma unidade depois de um número, como <code>300 K</code>, para converter aquela linha a partir dela.</li>
    <li>Escolha <em>Todas as unidades</em> para ver um valor em todas as unidades.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Escolha as unidades de origem e de destino.</li>
    <li>Digite os valores, um por linha.</li>
    <li>Copie o resultado ou use Inverter para converter de volta.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
