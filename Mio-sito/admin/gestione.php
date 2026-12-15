<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['utente_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'connessione.php';
require_once '../funzioni_php/admin.php';

$sezioniValide = ['utenti', 'portfolio', 'servizi', 'contatti'];
$sezione = 'servizi';
$richiestaSezione = $_GET['sezione'] ?? '';

if (in_array($richiestaSezione, $sezioniValide, true)) {
    $sezione = $richiestaSezione;
}

$azioniValide = ['lista', 'nuovo', 'modifica', 'elimina'];
$azione = 'lista';
$richiestaAzione = $_GET['azione'] ?? '';

if (in_array($richiestaAzione, $azioniValide, true)) {
    $azione = $richiestaAzione;
}

$errore = '';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../css/elemeni-admin.min.css" rel="stylesheet">
    <title>Gestione</title>
</head>
<body>
<header>
    <nav>
        <?php foreach ($sezioniValide as $voce): ?>
            <a href="gestione.php?sezione=<?= urlencode($voce) ?>"><?= ucfirst($voce) ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
    <?php 
    
    switch ($sezione):
        case 'servizi':
            require_once './serviziAdmin.php';
            Servizi($conn, $sezione, $azione, $errore);
            break;
        case 'portfolio':
            require_once './portfolioAdmin.php';
            $risultato = '';
            portfolio($conn, $sezione, $azione, $errore, $risultato);
            break;
        case 'utenti':
            require_once './utentiAdmin.php';
            utenti($conn, $sezione, $azione, $errore);
            break;
            case 'contatti':
            require_once './contattiAdmin.php';
            contatti($conn, $sezione, $azione, $errore);
            break;
    endswitch;
     
    ?>
</main>
</body>
</html>
