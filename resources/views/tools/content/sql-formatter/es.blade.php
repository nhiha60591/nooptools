{{-- sql-formatter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatea consultas SQL</h2>
<p>Pega una consulta larga en una sola línea, sacada de tu código, de un log del ORM o de un informe de consultas lentas, y obtén SQL limpio con una cláusula por línea. El SQL legible es más fácil de revisar, depurar y pegar en un pull request.</p>

<h2>¿Qué puedes hacer con este formateador SQL?</h2>
<ul>
    <li>Formatear para SQL estándar, MySQL, PostgreSQL, SQLite, SQL Server u Oracle PL/SQL.</li>
    <li>Escribir las palabras clave en MAYÚSCULAS o minúsculas, o dejarlas como están.</li>
    <li>Aplicar sangría con 2 espacios, 4 espacios o tabuladores.</li>
    <li>Formatear varias sentencias a la vez, separadas por punto y coma.</li>
</ul>

<h2>Cómo formatear SQL</h2>
<ol>
    <li>Pega tu SQL en el panel de entrada o haz clic en Abrir archivo para cargar un archivo <code>.sql</code>.</li>
    <li>Elige el dialecto de tu base de datos, el formato de las palabras clave y la sangría.</li>
    <li>Copia el resultado o descárgalo como archivo <code>.sql</code>.</li>
</ol>

<h2>Conviene saber</h2>
<p>El formateador solo cambia los espacios y el formato de las palabras clave. Nunca ejecuta tu consulta ni se conecta a ninguna base de datos, así que no puede saber si las tablas o columnas existen.</p>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
