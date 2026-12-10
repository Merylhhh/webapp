<?php
require_once __DIR__ . '/../database.php';

function connexionInscription(): PDO
{
    return sdocPdo(null, 'utf8mb4', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
}

function envoyerMotDePasseInscription(string $email, string $motDePasse): void
{
    $autoload = __DIR__ . '/../vendor/autoload.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('Exécutez composer install pour installer PHPMailer.');
    }
    require_once $autoload;

    $hote = getenv('SDOC_SMTP_HOST');
    $dossierLocal = getenv('LOCALAPPDATA');
    $fichierGmail = $dossierLocal ? $dossierLocal . '/SDoc/gmail.json' : '';
    $gmail = [];
    if (!$hote && $fichierGmail && is_file($fichierGmail)) {
        $contenu = file_get_contents($fichierGmail);
        if ($contenu === false) {
            throw new RuntimeException('Impossible de lire la configuration Gmail de SDoc.');
        }
        $gmail = json_decode($contenu, true, 512, JSON_THROW_ON_ERROR);
    }

    $utilisateur = getenv('SDOC_SMTP_USER') ?: ($gmail['email'] ?? '');
    $hote = $hote ?: (isset($gmail['email']) ? 'smtp.gmail.com' : '');
    $expediteur = getenv('SDOC_SMTP_FROM') ?: $utilisateur;
    if (!$hote || !filter_var($expediteur, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Configurez SDOC_SMTP_HOST et SDOC_SMTP_FROM.');
    }

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $hote;
    $mail->SMTPSecure = getenv('SDOC_SMTP_ENCRYPTION') ?: 'tls';
    $mail->Port = (int) (getenv('SDOC_SMTP_PORT') ?: ($mail->SMTPSecure === 'ssl' ? 465 : 587));
    $mail->Timeout = 10;
    $mail->Username = $utilisateur;
    $mail->Password = getenv('SDOC_SMTP_PASSWORD') ?: ($gmail['password'] ?? '');
    $mail->SMTPAuth = $mail->Username !== '';
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($expediteur, 'SDoc');
    $mail->addAddress($email);
    $mail->Subject = 'Inscription SDoc';
    $mail->Body = "Voici votre mot de passe pour confirmer votre inscription SDoc : $motDePasse";
    $mail->send();
}
