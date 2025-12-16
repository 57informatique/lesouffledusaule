<?php
// Traitement du formulaire de contact
$site = require __DIR__ . '/app/config_site.php';

// 1. Récupération des champs
$nom         = trim($_POST['nom'] ?? '');
$adresse     = trim($_POST['adresse'] ?? '');
$cp          = trim($_POST['code_postal'] ?? '');
$ville       = trim($_POST['ville'] ?? '');
$telephone   = trim($_POST['telephone'] ?? '');
$email       = trim($_POST['email'] ?? '');
$messageTxt  = trim($_POST['message'] ?? '');
$rgpd        = isset($_POST['rgpd']);
$captchaResp = $_POST['g-recaptcha-response'] ?? '';

$erreurs = [];

if ($nom === '')        $erreurs[] = "Le nom est obligatoire.";
if ($telephone === '')  $erreurs[] = "Le téléphone est obligatoire.";
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'email est invalide.";
}
if ($messageTxt === '') $erreurs[] = "Le message est obligatoire.";
if (!$rgpd)             $erreurs[] = "Vous devez accepter la mention RGPD.";
if ($captchaResp === '') $erreurs[] = "Le reCAPTCHA est obligatoire.";

// 2. Vérification reCAPTCHA
if (!$erreurs) {
    $secret = $site['recaptcha_secret'] ?? '';
    if ($secret) {
        $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $data = http_build_query([
            'secret'   => $secret,
            'response' => $captchaResp,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        $opts = [
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded
"
                           . "Content-Length: " . strlen($data) . "
",
                'content' => $data,
                'timeout' => 5,
            ],
        ];
        $context  = stream_context_create($opts);
        $result   = @file_get_contents($verifyUrl, false, $context);
        $decoded  = $result ? json_decode($result, true) : null;
        if (empty($decoded['success'])) {
            $erreurs[] = "Le reCAPTCHA n'a pas pu être validé. Merci de réessayer.";
        }
    }
}

// Si erreurs → retour contact avec messages simples
if ($erreurs) {
    // Ici, tu peux stocker en session et rediriger, ou afficher directement.
    // Pour rester simple : affichage très basique.
    echo "<!doctype html><html lang='fr'><meta charset='utf-8'><body>";
    echo "<p>Le formulaire comporte des erreurs :</p><ul>";
    foreach ($erreurs as $e) {
        echo "<li>" . htmlspecialchars($e) . "</li>";
    }
    echo "</ul><p><a href='contact.php'>Retour au formulaire</a></p></body></html>";
    exit;
}

// 3. Construction du mail HTML (tableau)
$domain      = $site['domain'] ?? '';
$logoMail    = $site['logo_mail'] ?? '';
if ($logoMail && strpos($logoMail, 'http') !== 0) {
    $https    = $site['https'] ?? 'https://';
    $logoMail = $https . $domain . $logoMail;
}

$html  = "<!doctype html><html lang='fr'><head><meta charset='utf-8'>";
$html .= "<title>Nouveau message de contact</title></head><body style="font-family:Arial,sans-serif;font-size:14px;color:#111;">";

if ($logoMail) {
    $html .= "<div style='text-align:center;margin-bottom:10px;'>"
          .  "<img src='" . htmlspecialchars($logoMail, ENT_QUOTES) . "' alt='Logo' style='max-width:220px;height:auto;'>"
          .  "</div>";
}

$html .= "<p style='text-align:center;font-weight:bold;margin-bottom:16px;'>"
      .  "Nouveau message depuis le site " . htmlspecialchars($site['company_name'] ?? '', ENT_QUOTES)
      .  "</p>";

$html .= "<table border='0' cellspacing='0' cellpadding='6' style='border-collapse:collapse;width:100%;max-width:600px;margin:0 auto;border:1px solid #ddd;'>";
$rows = [
    'Nom'           => $nom,
    'Adresse'       => $adresse,
    'Code postal'   => $cp,
    'Ville'         => $ville,
    'Téléphone'     => $telephone,
    'Email'         => $email,
    'Message'       => $messageTxt,
];
$odd = false;
foreach ($rows as $label => $value) {
    $odd = !$odd;
    $bg  = $odd ? "#f9fafb" : "#ffffff";
    $html .= "<tr style='background:" . $bg . ";'>"
          .  "<td style='border:1px solid #e5e7eb;font-weight:bold;width:150px;'>" . htmlspecialchars($label, ENT_QUOTES) . "</td>"
          .  "<td style='border:1px solid #e5e7eb;'>" . nl2br(htmlspecialchars($value, ENT_QUOTES)) . "</td>"
          .  "</tr>";
}
$html .= "</table>";

$html .= "<p style='font-size:12px;color:#6b7280;text-align:center;margin-top:16px;'>"
      .  "Ce message vous a été transmis automatiquement depuis le formulaire de contact du site."
      .  "</p>";

$html .= "</body></html>";

// 4. Envoi via PHPMailer (sans Composer)
// Assure-toi d'avoir copié PHPMailer dans app/vendor/phpmailer/
// avec les fichiers src/PHPMailer.php, src/SMTP.php, src/Exception.php
require __DIR__ . '/app/vendor/phpmailer/src/PHPMailer.php';
require __DIR__ . '/app/vendor/phpmailer/src/SMTP.php';
require __DIR__ . '/app/vendor/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Config de base : envoi via mail() PHP
    // Si tu veux passer en SMTP, décommente et adapte :
    // $mail->isSMTP();
    // $mail->Host       = 'smtp.votreserveur.com';
    // $mail->SMTPAuth   = true;
    // $mail->Username   = 'user';
    // $mail->Password   = 'pass';
    // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    // $mail->Port       = 587;

    $from      = $site['email'] ?? 'no-reply@' . $domain;
    $fromName  = $site['company_name'] ?? 'Site web';
    $to        = $site['email_admin'] ?? $from;

    $mail->setFrom($from, $fromName);
    $mail->addAddress($to);
    $mail->addReplyTo($email, $nom ?: $email);

    $mail->Subject = 'Nouveau message de contact - ' . ($site['company_name'] ?? $domain);
    $mail->isHTML(true);
    $mail->Body    = $html;
    $mail->AltBody = "Nouveau message depuis le site.

"
                   . "Nom : {$nom}
Adresse : {$adresse}
CP : {$cp}
Ville : {$ville}
"
                   . "Téléphone : {$telephone}
Email : {$email}
Message :
{$messageTxt}
";

    $mail->send();

    // Option : accusé de réception au visiteur
    if ($email) {
        $mail2 = new PHPMailer(true);
        $mail2->setFrom($from, $fromName);
        $mail2->addAddress($email, $nom ?: $email);
        $mail2->Subject = 'Nous avons bien reçu votre message';
        $mail2->isHTML(true);
        $mail2->Body = "<p>Bonjour,</p>"
                     . "<p>Nous avons bien reçu votre message et vous répondrons dès que possible.</p>"
                     . "<p>Ceci est un accusé de réception automatique.</p>";
        $mail2->AltBody = "Nous avons bien reçu votre message et vous répondrons dès que possible.";
        $mail2->send();
    }

    header('Location: contact.php?ok=1');
    exit;

} catch (Exception $e) {
    echo "<!doctype html><html lang='fr'><meta charset='utf-8'><body>";
    echo "<p>Une erreur est survenue lors de l'envoi du message.</p>";
    echo "<p>Détail technique : " . htmlspecialchars($mail->ErrorInfo, ENT_QUOTES) . "</p>";
    echo "<p><a href='contact.php'>Retour au formulaire</a></p>";
    echo "</body></html>";
    exit;
}
