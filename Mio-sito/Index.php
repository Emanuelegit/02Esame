<?php 
require_once './funzioni_php/controllo_form.php';
// Estraggo l'array in variabili ($form, $errore, $messaggioSuccesso, $daRipopolare)
extract(ControlloForm()); 
 ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./css/elementi-comuni.min.css" rel="stylesheet">
    <link href="./css/index.min.css" rel="stylesheet">
    <title>Homepage</title>
</head>
<body>
    <header>
        <?php menuNav(); ?>
        <div class="immagine">
            <img src="./img/Sfondo3.png" alt="Sfondo homepage">
        </div>
        <div class="prima-parte">
            <div class="testo">
                <h1>Benvenuto sul mio sito</h1>
                <p>Sono un Full Stack Developer appassionato della progettazione e dello sviluppo di soluzioni web complete, curate in ogni dettaglio: dalla solida logica backend all'interfaccia utente moderna e pulita.</p>
            </div>
            <div class="bottone">
                <form action="./chi-sono.php">
                    <input type="submit" value="Leggi di più">
                </form>
            </div>
        </div>
    </header>

    <main>
        <div class="titolo">
            <h2>Le mie collaborazioni</h2>
        </div>

        <div class="collaborazioni">
            <?php
            $immagini = [
                [
                    "url" => "./img/Collab1.png",
                    "descrizione" => "Moze"
                ],
                [
                    "url" => "./img/Collab2.png",
                    "descrizione" => "Caffeina"
                ],
                [
                    "url" => "./img/Collab3.png",
                    "descrizione" => "WWG"
                ],
                [
                    "url" => "./img/Collab4.png",
                    "descrizione" => "Aquest"
                ]
            ];

            foreach ($immagini as $valore): ?>
                <img src="<?= htmlspecialchars($valore['url']) ?>" alt="<?= htmlspecialchars($valore['descrizione']) ?>" width="200">
            <?php endforeach; ?>
        </div>

        <div class="bottone">
            <form action="./portfolio.php">
                <input type="submit" value="Guarda i miei lavori">
            </form>
        </div>

        <div class="contatto">
            <div id="contatti" class="testo-contatti">
                <h2>Contattami</h2>
                <p>Compila il form per raccontarmi la tua idea: ti ricontatterò a breve per definire insieme il progetto.</p>
            </div>

            <div class="form-contatti">
                <form action="" method="post" class="form-contatto" novalidate>
                    <!-- Controlla errori di validazione -->
                    <?php if ($errore !== ''): ?>
                        <p style="color:red;"><?= htmlspecialchars($errore) ?></p>
                    <?php endif; ?>

                    <!-- Mostra messaggio di successo (solo una volta dopo il redirect) -->
                    <?php if ($messaggioSuccesso !== ''): ?>
                        <p style="color:green;"><?= htmlspecialchars($messaggioSuccesso) ?></p>
                    <?php endif; ?>

                    <?php
                    // Se c'è stato un errore, $daRipopolare ha i valori inseriti;
                    // se è la prima apertura o l'invio è riuscito, è vuoto []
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
                        Ho letto e accetto la <a href="Privacy-policy.php" title="Pagina Privacy Policy">Privacy Policy</a>
                        <!-- Mantiene la spunta solo se c'è stato un errore di validazione -->
                        <input type="checkbox" name="Spunta" <?= isset($_POST['Spunta']) && !empty($daRipopolare) ? 'checked' : '' ?>>
                    </label>

                    <label>
                        Messaggio :
                        <!-- Niente spazi o a capo inutili tra i tag per non aggiungere righe vuote -->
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