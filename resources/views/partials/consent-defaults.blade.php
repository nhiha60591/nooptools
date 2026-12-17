{{--
    Google Consent Mode defaults. Must run before Google Tag Manager loads.
    Analytics is off by default in the EEA, UK and Switzerland until the visitor accepts;
    a saved choice from the cookie banner (localStorage "cookie-consent") overrides the default everywhere.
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
