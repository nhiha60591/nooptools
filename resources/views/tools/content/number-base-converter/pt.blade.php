{{-- number-base-converter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converta entre hexadecimal, decimal, binário e octal</h2>
<p>Digite um número em qualquer base e veja-o nas quatro bases ao mesmo tempo. É útil para códigos de cores, flags de bits, endereços de memória e permissões de arquivos.</p>

<h2>O que você pode fazer com este conversor?</h2>
<ul>
    <li>Converter hexadecimal para decimal, decimal para hexadecimal, binário para decimal e muito mais em um só passo.</li>
    <li>Usar prefixos como <code>0x</code>, <code>0b</code> e <code>0o</code>, ou escolher você mesmo a base de entrada.</li>
    <li>Converter vários números de uma vez, um por linha.</li>
    <li>Trabalhar com números muito grandes e negativos sem perder dígitos.</li>
    <li>Ler binário com facilidade: os dígitos são agrupados em blocos de quatro bits.</li>
</ul>

<h2>Como converter um número</h2>
<ol>
    <li>Digite ou cole os números no painel Entrada, um por linha.</li>
    <li>Deixe De em Detecção automática ou escolha a base que você digitou.</li>
    <li>Copie o resultado na base de que você precisa.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
