{{-- xml-viewer page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explore XML as a tree</h2>
<p>Large XML files, such as feeds, SOAP responses and config files, are hard to read as text. Paste them here to browse elements as a tree, search for any tag, attribute or value, and copy the path to a node.</p>

<h2>What can you do with this XML viewer?</h2>
<ul>
    <li>Open and close elements, or expand and collapse everything at once.</li>
    <li>See attributes as <code>@name</code> keys next to child elements.</li>
    <li>Search tags, attributes and text. Matches are highlighted and revealed.</li>
    <li>Click a node to copy its path, such as <code>$.catalog.book[0].title</code>.</li>
    <li>Copy or download the XML, neatly indented. Errors show the line and column.</li>
</ul>

<h2>How to view XML</h2>
<ol>
    <li>Paste XML into the Input pane, or click Open file.</li>
    <li>Browse the tree on the right and open the nodes you need.</li>
    <li>Search for a tag or value, or click a row to see its path.</li>
    <li>Copy or download the formatted XML.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
