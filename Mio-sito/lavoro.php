<?php 
require_once './funzioni_php/controllo_form.php';
require_once './funzioni_php/lavori.php';
require_once './admin/connessione.php';
extract(ControlloForm());



$idLavoro = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$lavoroTrovato = getLavoroById($conn, $idLavoro);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/lavoro.min.css">
    <link rel="stylesheet" href="./css/elementi-comuni.min.css">
    <title>Lavoro</title>
</head>
<body>
    <header>
        <?php menuNav(); ?>
    </header>

    <main>
        <?php if ($lavoroTrovato !== null): ?>
            <fieldset>
                <h1><?= htmlspecialchars($lavoroTrovato['titolo']); ?></h1>
                <ul>
                    <li><?= htmlspecialchars($lavoroTrovato['descrizione']); ?></li>
                    <li><?= htmlspecialchars($lavoroTrovato['dataCreazione']); ?></li>
                </ul>
            </fieldset>
            <fieldset>
                <?php if (!empty($lavoroTrovato['immagine'])): ?>
                    <img src="<?= htmlspecialchars('./img/' . basename($lavoroTrovato['immagine']), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($lavoroTrovato['titolo'], ENT_QUOTES, 'UTF-8') ?>" width="120">
                    <button><a href="www.google.com">Vai al sito</a></button>
                <?php else: ?>
                    <img src="./img/Logo-lavoro.jpg" alt="Logo del progetto" width="120">                   
                <?php endif; ?>

                <?php if (!empty($lavoroTrovato['link'])): ?>
                    <a href="<?= htmlspecialchars($lavoroTrovato['link'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Vai al sito</a>
                <?php endif; ?>
            </fieldset>
        <?php else: ?>
            <p>Lavoro non trovato.</p>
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