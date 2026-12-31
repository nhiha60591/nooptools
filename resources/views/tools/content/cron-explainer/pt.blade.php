{{-- cron-explainer page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Entenda um agendamento cron rapidamente</h2>
<p>Cole uma linha do seu crontab, com ou sem o comando. Você verá o significado de cada campo e os próximos cinco horários de execução. Adicione mais linhas para verificar vários agendamentos de uma só vez.</p>

<h2>Agendamentos comuns</h2>
<table>
    <thead>
        <tr><th>Agendamento</th><th>Executa</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>A cada 5 minutos</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Toda hora, em ponto</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Às 8h30, de segunda a sexta</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>À meia-noite do primeiro dia de cada mês</td></tr>
        <tr><td><code>@weekly</code></td><td>À meia-noite de todo domingo</td></tr>
    </tbody>
</table>

<h2>Confira o fuso horário do servidor</h2>
<p>Os horários de execução exibidos aqui usam o seu próprio fuso horário. O cron usa o do servidor, que muitas vezes é UTC, então a tarefa pode ser executada em um horário diferente para você.</p>
