<?php
// DPDP consent block. Include inside every enquiry <form>, just before the submit button.
// Styles live in header-link.php (.consent-block), because the theme hides all checkboxes by default.
// Bump consent_version whenever this wording or the Privacy Policy changes, so each
// submission records which version the person agreed to.
?>
<div class="consent-block">
    <p class="consent-note"><strong>Why we need this:</strong> We use your name and phone number only to respond to your enquiry and arrange your appointment. Email is optional. Please don't include detailed medical history here; our doctors will discuss it with you during your consultation. We don't sell your data. You can withdraw your consent anytime on our <a href="data-request?type=withdraw-marketing" target="_blank" rel="noopener">Your Data Rights</a> page.</p>
    <label class="consent-check">
        <input type="checkbox" name="consent_privacy" value="yes" required>
        <span>I agree to Kailash Fertility &amp; IVF using my details to respond to my enquiry, as explained in the <a href="privacy-policy" target="_blank" rel="noopener">Privacy Policy</a> (<a href="privacy-policy-hi" target="_blank" rel="noopener" lang="hi">हिन्दी</a>). I confirm I am 18 years or older. *</span>
    </label>
    <label class="consent-check">
        <input type="checkbox" name="consent_marketing" value="yes">
        <span>Send me updates and health information from Kailash Fertility &amp; IVF by WhatsApp, SMS or email. (Optional)</span>
    </label>
    <input type="hidden" name="consent_version" value="2026-11">
</div>
