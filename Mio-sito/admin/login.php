<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'connessione.php';

$errore = '';
$daRipopolare = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valori = [
        'username' => trim($_POST['username'] ?? ''),
        'password' => $_POST['password'] ?? '',
    ];

    if ($valori['username'] === '' || $valori['password'] === '') {
        $errore = 'Devi compilare entrambi i campi per accedere!';
        $daRipopolare = $valori;
    } else {
        $stmt = $conn->prepare('SELECT id, password FROM utenti WHERE username = ?');
        $stmt->bind_param('s', $valori['username']);
        $stmt->execute();
        $utente = $stmt->get_result()->fetch_assoc();

        if (is_array($utente) && password_verify($valori['password'], $utente['password'])) {
            session_regenerate_id(true);
            $_SESSION['utente_id'] = $utente['id'];
            $_SESSION['username'] = $valori['username'];

            header('Location: gestione.php');
            exit;
        }

        $errore = 'Credenziali non valide.';
        $daRipopolare = $valori;
    }
}

$messaggioSuccesso = $_SESSION['flash_successo'] ?? '';
unset($_SESSION['flash_successo']);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../css/login.min.css" rel="stylesheet">
    <title>Login</title>
</head>
<body>

<?php if ($messaggioSuccesso !== ''): ?>
    <p><?= htmlspecialchars($messaggioSuccesso, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if ($errore !== ''): ?>
    <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<h1>Accedi all'area riservata</h1>

<div class="form">
    <form action="" method="post">
        <input type="text" placeholder="username" name="username" required>
        <input type="password" placeholder="password" name="password" required>

        <input type="submit" value="invia">
    <input type="reset" value="reset">
</form>

</div>


</body>
</html>