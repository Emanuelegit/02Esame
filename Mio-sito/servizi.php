<?php 
require_once './funzioni_php/controllo_form.php';
require_once './admin/connessione.php';
extract(ControlloForm());

$servizi = [];

$stmt = $conn->prepare("SELECT id, titolo, descrizione FROM servizi ORDER BY id ASC");
if ($stmt && $stmt->execute()) {
    $risultato = $stmt->get_result();
    while ($riga = $risultato->fetch_assoc()) {
        $servizi[] = $riga;
    }
}
if ($stmt) {
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/servizi.min.css">
    <link rel="stylesheet" href="./css/elementi-comuni.min.css">
    <title>Servizi</title>
</head>
<body>
    <header>
        <?php menuNav(); ?>
    </header>

    <main>
        <?php if (!empty($servizi)): ?>
            <?php foreach ($servizi as $servizio): ?>
                <div class="servizio-item">
                    <h1><?= htmlspecialchars($servizio['titolo'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p><?= htmlspecialchars($servizio['descrizione'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nessun servizio disponibile al momento.</p>
        <?php endif; ?>

        <div class="contatto">
            <div id="contatti" class="testo-contatti">
                <h2>Contattami</h2>
                <p>Compila il form per chiedere informazioni o scrivermi un messaggio.</p>
            </div>

            <div class="form-contatti">
                <form action="" method="post" class="form-contatto" novalidate>
                    <?php if ($errore !== ''): ?>
                        <p style="color:red;"><?= htmlspecialchars($errore) ?></p>
                    <?php endif; ?>

                    <?php if ($messaggioSuccesso !== ''): ?>
                        <p style="color:green;"><?= htmlspecialchars($messaggioSuccesso) ?></p>
                    <?php endif; ?>

                    <?php
                    $form->generaInput($daRipopolare);
                    $servizioSelezionato = $daRipopolare['servizio'] ?? '';
                    ?>

                    <label>Servizio:
                        <select name="servizio" id="servizio">
                            <option value="" disabled <?= $servizioSelezionato === '' ? 'selected' : '' ?>>Seleziona un servizio...</option>
                            <option value="web" <?= $servizioSelezionato === 'web' ? 'selected' : '' ?>>Sviluppo Web</option>
                            <option value="grafica" <?= $servizioSelezionato === 'grafica' ? 'selected' : '' ?>>Grafica & UI</option>
                            <option value="altro" <?= $servizioSelezionato === 'altro' ? 'selected' : '' ?>>Altro</option>
                        </select>
                    </label>

                    <label>
                        Ho letto e accetto la <a href="privacy-policy.php" title="Pagina Privacy Policy">Privacy Policy</a>
                        <input type="checkbox" name="Spunta" <?= isset($_POST['Spunta']) && !empty($daRipopolare) ? 'checked' : '' ?>>
                    </label>

                    <label>
                        Messaggio :
                        <textarea id="messaggio" rows="10" cols="40" placeholder="Descrivi la tua richiesta di ricontatto" name="messaggio" maxlength="1000"><?= htmlspecialchars($daRipopolare['messaggio'] ?? '') ?></textarea>
                        <span id="contatore">0/1000</span>
                    </label>

                    <script src="./javascript/form.js"></script>

                    <div class="bottone">
                        <input type="submit" value="Invia">
                        <input type="reset" value="Reset">
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <?php footer(); ?>
    </footer>
</body>
</html>