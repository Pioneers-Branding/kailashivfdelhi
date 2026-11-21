<?php
require_once 'privacy-config.php';

// Request types. The slug can be pre-selected with ?type=..., e.g. data-request?type=withdraw-marketing
$requestTypes = [
    'access'             => 'Get a summary of my data',
    'correct'            => 'Correct or update my data',
    'delete'             => 'Delete my data',
    'export'             => 'Export my data (machine-readable copy)',
    'withdraw-marketing' => 'Stop marketing messages (withdraw marketing consent)',
    'withdraw-all'       => 'Withdraw all consent',
    'nominate'           => 'Nominate someone to exercise my rights',
    'complaint'          => 'Complaint or other request',
];
$selectedType = isset($_GET['type']) && isset($requestTypes[$_GET['type']]) ? $_GET['type'] : '';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Your Data Rights | Kailash Fertility & IVF</title>
    <meta name="description" content="Ask Kailash Fertility & IVF to access, correct, delete or export your personal data, withdraw consent, or nominate someone.">
    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <?php include('header-link.php');?>
</head>

<body class="">

    <?php include('header.php');?>

    <div class="breadcumb-wrapper">
        <div class="parallax" data-parallax-image="webp-images/bg/breadcrumb-1.webp"></div>
        <div class="container z-index-common">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title text-white" style="text-shadow: 3px 3px 10px #6e3e1e;">Your Data Rights</h1>
                <div class="breadcumb-menu-wrap"><i class="far fa-home-lg"></i>
                    <ul class="breadcumb-menu">
                        <li><a href="index">Home</a></li>
                        <li class="active">Your Data Rights</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <section class="space">
        <div class="container">
            <div class="policy-content">
                <p>Under India's Digital Personal Data Protection Act, 2023, you can ask us to show, correct, delete or export the personal data you have shared with us, stop marketing messages, withdraw your consent, or nominate someone to act for you. Use this form, or contact our Grievance Officer (details in our <a href="privacy-policy">Privacy Policy</a>).</p>

                <div class="policy-box">
                    <p><strong>What happens next</strong></p>
                    <p>1. We acknowledge your request within 2 business days.</p>
                    <p>2. Before we delete, export or change any data, we verify your identity by sending a one-time password (OTP) to the phone number or email you gave us, or by calling you back on it.</p>
                    <p>3. We aim to complete your request within 15 business days and will tell you once it is done.</p>
                </div>

                <form accept-charset="UTF-8" action="<?php echo h($dataRequestEndpoint); ?>" method="POST" class="data-request-form" id="data-request-form">
                    <input type="hidden" name="form_type" value="Data rights request">

                    <label for="dr-type">What would you like us to do? *</label>
                    <select id="dr-type" name="request_type" class="form-select style3" required>
                        <option value="" disabled <?php echo $selectedType === '' ? 'selected' : ''; ?>>Choose a request</option>
                        <?php foreach ($requestTypes as $slug => $label): ?>
                            <option value="<?php echo h($label); ?>" data-slug="<?php echo h($slug); ?>" <?php echo $selectedType === $slug ? 'selected' : ''; ?>><?php echo h($label); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="dr-name">Your full name *</label>
                    <input id="dr-name" type="text" name="name" class="form-control style3" required>

                    <label for="dr-phone">Phone number you gave us *</label>
                    <input id="dr-phone" type="tel" name="phone" class="form-control style3" pattern="[0-9+\- ]{10,15}" required>

                    <label for="dr-email">Email you gave us (if any)</label>
                    <input id="dr-email" type="email" name="email" class="form-control style3">

                    <label for="dr-message">Describe what you need *</label>
                    <textarea id="dr-message" name="message" rows="4" class="form-control style3" required placeholder="For example: which details to correct, or when you contacted us."></textarea>

                    <fieldset id="dr-nominee">
                        <h3>Nominee details</h3>
                        <p>Your nominee can exercise your data rights (access, correction, deletion) on your behalf if you pass away or become unable to manage them. We will ask for ID proof for you and your nominee when we verify this request.</p>
                        <label for="dr-nominee-name">Nominee's full name</label>
                        <input id="dr-nominee-name" type="text" name="nominee_name" class="form-control style3">
                        <label for="dr-nominee-relation">Relationship to you</label>
                        <input id="dr-nominee-relation" type="text" name="nominee_relationship" class="form-control style3">
                        <label for="dr-nominee-phone">Nominee's phone number</label>
                        <input id="dr-nominee-phone" type="tel" name="nominee_phone" class="form-control style3">
                        <label for="dr-nominee-email">Nominee's email</label>
                        <input id="dr-nominee-email" type="email" name="nominee_email" class="form-control style3">
                    </fieldset>

                    <div class="consent-block">
                        <label class="consent-check">
                            <input type="checkbox" name="identity_confirmation" value="yes" required>
                            <span>I confirm I am the person named above, or legally authorised to act for them. I understand Kailash Fertility &amp; IVF will verify my identity before acting on this request, and will use these details only to handle it. *</span>
                        </label>
                    </div>
                    <input type="hidden" name="consent_version" value="2026-11">

                    <button type="submit" class="vs-btn style2">Submit request <i class="fas fa-chevron-right"></i></button>
                </form>
            </div>
        </div>
    </section>

    <script>
        // Show the nominee fields (and make them required) only for nomination requests.
        (function () {
            var select = document.getElementById('dr-type');
            var box = document.getElementById('dr-nominee');
            var required = ['dr-nominee-name', 'dr-nominee-relation', 'dr-nominee-phone'];
            function update() {
                var opt = select.options[select.selectedIndex];
                var isNominate = opt && opt.getAttribute('data-slug') === 'nominate';
                box.style.display = isNominate ? '' : 'none';
                required.forEach(function (id) { document.getElementById(id).required = isNominate; });
            }
            select.addEventListener('change', update);
            update();
        })();
    </script>

<?php include('footer.php');?>
