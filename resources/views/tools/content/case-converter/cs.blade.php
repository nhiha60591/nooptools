{{-- case-converter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod velikosti písmen mezi formáty pojmenování</h2>
<p>Přejmenujte proměnné, sloupce a klíče během chvilky. Vložte jeden název na řádek a převeďte je všechny do formátu camelCase, snake_case, kebab-case nebo jiného. Převodník správně rozdělí slova i ve smíšeném vstupu, například <code>getUserByID</code> nebo <code>HTTP response</code>.</p>

<h2>Co s tímto převodníkem velikosti písmen můžete dělat?</h2>
<ul>
    <li>Převést do formátů camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, malá písmena nebo VELKÁ PÍSMENA.</li>
    <li>Převést celý seznam najednou: každý řádek se převádí samostatně.</li>
    <li>Použít libovolný jazyk včetně písmen s diakritikou.</li>
</ul>

<h2>Jak převést velikost písmen</h2>
<ol>
    <li>Vložte text do panelu Vstup, jeden název na řádek.</li>
    <li>Vyberte požadovaný formát.</li>
    <li>Zkopírujte výsledek.</li>
</ol>

<h2>Přehled formátů pojmenování</h2>
<table>
    <thead><tr><th>Formát</th><th>Příklad</th><th>Běžně se používá v</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>proměnných v JavaScriptu a Javě</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>názvech tříd a komponent</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Pythonu, Ruby a sloupcích databází</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL adresách, CSS třídách a názvech souborů</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>konstantách a proměnných prostředí</td></tr>
    </tbody>
</table>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
