<?php require_once 'privacy-config.php'; ?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Terms of Use | Kailash Fertility & IVF</title>
    <meta name="description" content="Terms of use for the Kailash Fertility & IVF website.">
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
                <h1 class="breadcumb-title text-white" style="text-shadow: 3px 3px 10px #6e3e1e;">Terms of Use</h1>
                <div class="breadcumb-menu-wrap"><i class="far fa-home-lg"></i>
                    <ul class="breadcumb-menu">
                        <li><a href="index">Home</a></li>
                        <li class="active">Terms of Use</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <section class="space">
        <div class="container">
            <div class="policy-content">
                <p class="policy-meta">Last updated: <?php echo h($policyUpdated); ?></p>

                <p>These terms apply to your use of <?php echo h($org['website']); ?>, run by <?php echo h($org['legal']); ?> ("we", "us"). By using this website, you agree to them.</p>

                <h2>1. Medical information</h2>
                <p>The content on this website is general information about fertility care. It is not medical advice and does not create a doctor-patient relationship. Every patient is different and treatment outcomes vary, so please consult our doctors before making decisions about your health. In an emergency, contact the nearest hospital or emergency services.</p>

                <h2>2. Appointment requests</h2>
                <p>Submitting a form on this website is a request, not a confirmed appointment. Our team will contact you to confirm a date and time.</p>

                <h2>3. Your responsibilities</h2>
                <ul>
                    <li>Give accurate information, and submit only your own details or details you are authorised to share.</li>
                    <li>You must be 18 or older to use our forms.</li>
                    <li>Do not misuse this website, for example by sending spam, uploading harmful code, or trying to gain unauthorised access.</li>
                </ul>

                <h2>4. Intellectual property</h2>
                <p>The text, images, logos and design of this website belong to us or our licensors. You may not copy or reuse them without our written permission, except for personal, non-commercial use.</p>

                <h2>5. Third-party links and services</h2>
                <p>This website links to or uses services run by others, such as WhatsApp and Google Maps. We are not responsible for their content or privacy practices.</p>

                <h2>6. Limitation of liability</h2>
                <p>We try to keep this website accurate and available, but it is provided "as is". To the extent permitted by law, we are not liable for any loss arising from your use of this website or reliance on its content.</p>

                <h2>7. Privacy</h2>
                <p>Our <a href="privacy-policy">Privacy Policy</a> explains how we handle your personal data.</p>

                <h2>8. Changes to these terms</h2>
                <p>We may update these terms from time to time. The "Last updated" date shows when they last changed.</p>

                <h2>9. Governing law</h2>
                <p>These terms are governed by the laws of India. Courts in New Delhi have exclusive jurisdiction over any dispute arising from them.</p>

                <h2>10. Contact</h2>
                <p><?php echo h($org['legal']); ?>, <?php echo h($org['address']); ?>. Phone: <a href="tel:<?php echo h(str_replace('-', '', $org['phone'])); ?>"><?php echo h($org['phone']); ?></a>. Email: <a href="mailto:<?php echo h($org['email']); ?>"><?php echo h($org['email']); ?></a>.</p>
            </div>
        </div>
    </section>

<?php include('footer.php');?>
