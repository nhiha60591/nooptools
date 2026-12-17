{{-- contact page content (en). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>We read every message. The quickest way to reach us is by email:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>What to include</h2>
<ul>
    <li><strong>Bug reports:</strong> the tool's address, what you entered, what you expected and what happened instead. Please leave out anything sensitive.</li>
    <li><strong>Translation fixes:</strong> the page, the language and the wording you suggest.</li>
    <li><strong>Tool ideas:</strong> what you are trying to do and how you do it today.</li>
    <li><strong>Privacy requests:</strong> the email address of your account, if you have one, and what you would like us to do. See the <a href="{{ route('site.privacy') }}">Privacy Policy</a> for your rights.</li>
</ul>

<p>We usually reply within a few business days. We can answer in English and may use translation tools to reply in other languages.</p>
