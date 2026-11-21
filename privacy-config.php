<?php
// DPDP settings shared by privacy-policy.php, privacy-policy-hi.php, terms.php and data-request.php.
// Edit the details here once; every page updates.
//
// TODO (client): fill in the Grievance Officer's full name. DPDP expects a named person.
// Until it is filled in, the pages show the role and the clinic's contact details instead.

$org = [
    'brand'   => 'Kailash Fertility & IVF',
    'legal'   => 'Kailash Nursing Home Pvt. Ltd.',
    'website' => 'kailashivfdelhi.com',
    'address' => '49, South Patel Nagar Market, Opp. Pillar No. 190 (Near Patel Nagar Metro Station), New Delhi 110008',
    'phone'   => '+91-9354460720',
    'email'   => 'kailashivf@gmail.com',
];

$grievance = [
    'name'  => '', // e.g. 'Dr. Full Name'
    'email' => 'kailashivf@gmail.com',
    'phone' => '+91-9354460720',
    'hours'    => 'Monday to Saturday, 10:00 am to 6:00 pm IST',
    'hours_hi' => 'सोमवार से शनिवार, सुबह 10:00 से शाम 6:00 बजे (IST)',
];

// Shown as "Last updated" on the policy pages. Change it whenever the policy text changes,
// and bump consent_version in consent-block.php at the same time.
$policyUpdated   = '21 November 2026';
$policyUpdatedHi = '21 नवंबर 2026';

// Where data rights requests are sent. Currently the site's existing Formester form, tagged with
// form_type = "Data rights request". Swap in a dedicated Formester form URL when one is created.
$dataRequestEndpoint = 'https://app.formester.com/forms/upMRtDm40aF8/submissions';

if (!function_exists('h')) {
    function h($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}
