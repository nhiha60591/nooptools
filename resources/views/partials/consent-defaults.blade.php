{{--
    Google Consent Mode defaults. Must run before Google Tag Manager loads.
    Analytics is off by default in the EEA, UK and Switzerland until the visitor accepts;
    a saved choice from the cookie banner (localStorage "cookie-consent") overrides the default everywhere.
    Google's advertising storage stays off: only Microsoft Ads, below, measures our ads.
--}}
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }

    gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied',
        region: ['AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IS', 'IE', 'IT', 'LV', 'LI', 'LT', 'LU', 'MT', 'NL', 'NO', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE', 'GB', 'CH'],
        wait_for_update: 500,
    });
    gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'granted',
    });

    try {
        const savedConsent = localStorage.getItem('cookie-consent');

        if (savedConsent === 'granted' || savedConsent === 'denied') {
            gtag('consent', 'update', { analytics_storage: savedConsent });
        }
    } catch (error) {}

    gtag('js', new Date());
</script>
{{--
    Microsoft Ads (UET) consent, queued before its tag loads. It has no regional defaults, so the
    time zone decides: off in Europe or when unknown, and off for browsers that send Global Privacy
    Control, until the visitor accepts. The choice is saved in localStorage "cookie-consent-ads".
    A "cookie-consent" of "granted" without it dates from when the banner covered analytics only.
--}}
<script>
    (function () {
        let timeZone = '';
        let savedChoice = null;

        try {
            timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
        } catch (error) {}

        try {
            savedChoice = localStorage.getItem('cookie-consent-ads') || (localStorage.getItem('cookie-consent') === 'denied' ? 'denied' : null);
        } catch (error) {}

        const needsConsent = ! timeZone.includes('/')
            || /^(Europe|Arctic|Atlantic|Etc)\/|^Asia\/(Nicosia|Famagusta)$|^Africa\/Ceuta$|^Indian\/(Reunion|Mayotte)$|^America\/(Cayenne|Guadeloupe|Martinique|Marigot)$/.test(timeZone)
            || navigator.globalPrivacyControl === true;

        window.uetq = window.uetq || [];
        window.uetq.push('consent', 'default', { ad_storage: savedChoice || (needsConsent ? 'denied' : 'granted') });
    })();
</script>
