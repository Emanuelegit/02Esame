<?php 
require_once './funzioni_php/controllo_form.php';
require_once './admin/connessione.php';
extract(ControlloForm());

$lavoriMacroarea = [];

$stmt = $conn->prepare("SELECT id, titolo, descrizione, macroarea, dataCreazione FROM portfolio ORDER BY macroarea ASC, id DESC");
if ($stmt && $stmt->execute()) {
    $res = $stmt->get_result();
    while ($riga = $res->fetch_assoc()) {
        $lavoriMacroarea[$riga['macroarea']][] = $riga;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/portfolio.min.css">
    <link rel="stylesheet" href="./css/elementi-comuni.min.css">
    <title>Portfolio</title>
</head>
<body>
    <header>
        <?php menuNav(); ?>
    </header>

    <main>
        <?php foreach ($lavoriMacroarea as $macroarea => $lavori): ?>
            <section class="card-progetto">
                <h1><?= htmlspecialchars($macroarea, ENT_QUOTES, 'UTF-8') ?></h1>

                <form action="lavoro.php" method="get" class="form-macroarea">
                    <select name="id" class="select-lavoro" onchange="this.form.submit()" required>
                        <option value="" disabled selected>Seleziona un lavoro...</option>
                        <?php foreach ($lavori as $lavoro): ?>
                            <option value="<?= (int) $lavoro['id'] ?>">
                                <?= htmlspecialchars($lavoro['titolo'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </section>
        <?php endforeach; ?>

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