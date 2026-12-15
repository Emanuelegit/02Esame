<?php
function portfolio(mysqli $conn, string $sezione, string $azione, string $errore = '', string $risultato = ''): void
{
    $cartellaImg = __DIR__ . '/../img/';

    switch ($azione):

        case 'lista':
            $res = null;
            $stmt = $conn->prepare("SELECT id, macroarea, titolo, descrizione, dataCreazione, immagine FROM portfolio ORDER BY macroarea ASC, id DESC");

            if ($stmt && $stmt->execute()) {
                $res = $stmt->get_result();
                $stmt->close();
            }
            ?>

            <h1>Lista</h1>
            <a href="gestione.php?sezione=portfolio&amp;azione=nuovo">+ Nuovo</a>
            <?php if ($res && $res->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Macroarea</th>
                            <th>Titolo</th>
                            <th>Data</th>
                            <th>Descrizione</th>
                            <th>Azioni</th>
                            <th>Immagine</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($riga = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($riga['macroarea'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($riga['titolo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($riga['dataCreazione'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($riga['descrizione'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <a href="gestione.php?sezione=portfolio&amp;azione=modifica&amp;id=<?= (int) $riga['id'] ?>">Modifica</a>
                                    <a href="gestione.php?sezione=portfolio&amp;azione=elimina&amp;id=<?= (int) $riga['id'] ?>">Elimina</a>
                                </td>
                                <td>
                                    <?php if (!empty($riga['immagine'])): ?>
                                        <img src="../img/<?= htmlspecialchars(basename($riga['immagine']), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($riga['titolo'], ENT_QUOTES, 'UTF-8') ?>" width="80">
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Nessun elemento presente.</p>
            <?php endif;
            break;

        case 'nuovo':
            $macroarea     = '';
            $titolo        = '';
            $descrizione   = '';
            $dataCreazione = '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $macroarea     = trim($_POST['macroarea'] ?? '');
                $titolo        = trim($_POST['titolo'] ?? '');
                $descrizione   = trim($_POST['descrizione'] ?? '');
                $dataCreazione = trim($_POST['dataCreazione'] ?? '');
                $nomeFile      = '';

                if ($titolo === '' || $descrizione === '' || $macroarea === '' || $dataCreazione === '') {
                    $errore = 'Compila tutti i campi.';
                } elseif (!isset($_FILES['immagine']) || $_FILES['immagine']['error'] !== 0) {
                    $errore = 'Carica un\'immagine.';
                } else {
                    if (!is_dir($cartellaImg)) {
                        mkdir($cartellaImg, 0755, true);
                    }

                    $nomeFile = time() . '_' . basename($_FILES['immagine']['name']);
                    if (!move_uploaded_file($_FILES['immagine']['tmp_name'], $cartellaImg . $nomeFile)) {
                        $errore = 'Errore durante il salvataggio dell\'immagine.';
                    }
                }

                if ($errore === '') {
                    $stmt = $conn->prepare("INSERT INTO portfolio (macroarea, titolo, descrizione, dataCreazione, immagine) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssss", $macroarea, $titolo, $descrizione, $dataCreazione, $nomeFile);

                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: gestione.php?sezione=portfolio&azione=lista');
                        exit;
                    }

                    $errore = 'Errore durante il salvataggio del lavoro.';
                    $stmt->close();
                }
            }
            ?>

            <h1>Nuovo</h1>
            <?php if ($errore !== ''): ?>
                <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form action="gestione.php?sezione=portfolio&amp;azione=nuovo" method="post" enctype="multipart/form-data">
                <div>
                    <select name="macroarea">
                        <option value="">-- Seleziona macroarea --</option>
                        <option value="E-commerce &amp; Soluzioni di Vendita" <?= $macroarea === 'E-commerce & Soluzioni di Vendita' ? 'selected' : '' ?>>E-commerce &amp; Soluzioni di Vendita</option>
                        <option value="Gestionali &amp; Software B2B" <?= $macroarea === 'Gestionali & Software B2B' ? 'selected' : '' ?>>Gestionali &amp; Software B2B</option>
                        <option value="Siti Corporate &amp; Portfolio Istituzionali" <?= $macroarea === 'Siti Corporate & Portfolio Istituzionali' ? 'selected' : '' ?>>Siti Corporate &amp; Portfolio Istituzionali</option>
                        <option value="Servizi Web su Misura &amp; Automazioni" <?= $macroarea === 'Servizi Web su Misura & Automazioni' ? 'selected' : '' ?>>Servizi Web su Misura &amp; Automazioni</option>
                    </select>
                </div>
                <div>
                    <label for="titolo">Titolo : </label>
                    <input type="text" id="titolo" name="titolo" value="<?= htmlspecialchars($titolo, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div>
                    <label for="data">Data di creazione : </label>
                    <input type="date" id="data" name="dataCreazione" value="<?= htmlspecialchars($dataCreazione, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div>
                    <label for="descrizione">Descrizione</label>
                    <textarea id="descrizione" name="descrizione" rows="4" required><?= htmlspecialchars($descrizione, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div>
                    <label for="immagine">Immagine</label>
                    <input type="file" id="immagine" name="immagine" required>
                </div>
                <button type="submit">Salva</button>
                <a href="gestione.php?sezione=portfolio&amp;azione=lista">Annulla</a>
            </form>
            <?php break;

        case 'modifica':
            $id = (int) ($_GET['id'] ?? 0);
            if ($id <= 0) {
                header('Location: gestione.php?sezione=portfolio&azione=lista');
                exit;
            }

            $stmt = $conn->prepare("SELECT macroarea, titolo, descrizione, dataCreazione, immagine FROM portfolio WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $record = $res ? $res->fetch_assoc() : null;
            $stmt->close();

            if (!$record) {
                header('Location: gestione.php?sezione=portfolio&azione=lista');
                exit;
            }

            $macroarea     = $record['macroarea'];
            $titolo        = $record['titolo'];
            $descrizione   = $record['descrizione'];
            $dataCreazione = $record['dataCreazione'];
            $nomeFile      = $record['immagine'] ?? '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $macroarea     = trim($_POST['macroarea'] ?? '');
                $titolo        = trim($_POST['titolo'] ?? '');
                $descrizione   = trim($_POST['descrizione'] ?? '');
                $dataCreazione = trim($_POST['dataCreazione'] ?? '');

                if ($titolo === '' || $descrizione === '' || $macroarea === '' || $dataCreazione === '') {
                    $errore = 'Compila tutti i campi.';
                } elseif (isset($_FILES['immagine']) && $_FILES['immagine']['error'] === 0) {
                    if (!is_dir($cartellaImg)) {
                        mkdir($cartellaImg, 0755, true);
                    }

                    $nuovoNome = time() . '_' . basename($_FILES['immagine']['name']);
                    if (move_uploaded_file($_FILES['immagine']['tmp_name'], $cartellaImg . $nuovoNome)) {
                        $nomeFile = $nuovoNome;
                    } else {
                        $errore = 'Errore durante il salvataggio dell\'immagine.';
                    }
                }

                if ($errore === '') {
                    $stmt = $conn->prepare("UPDATE portfolio SET macroarea = ?, titolo = ?, dataCreazione = ?, descrizione = ?, immagine = ? WHERE id = ?");
                    $stmt->bind_param("sssssi", $macroarea, $titolo, $dataCreazione, $descrizione, $nomeFile, $id);

                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: gestione.php?sezione=portfolio&azione=lista');
                        exit;
                    }

                    $errore = 'Errore durante l\'aggiornamento del lavoro.';
                    $stmt->close();
                }
            }
            ?>

            <h1>Modifica portfolio</h1>
            <?php if ($errore !== ''): ?>
                <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" autocomplete="off">
                <div>
                    <select name="macroarea" autocomplete="off">
                        <option value="">-- Seleziona macroarea --</option>
                        <option value="E-commerce &amp; Soluzioni di Vendita" <?= $macroarea === 'E-commerce & Soluzioni di Vendita' ? 'selected' : '' ?>>E-commerce &amp; Soluzioni di Vendita</option>
                        <option value="Gestionali &amp; Software B2B" <?= $macroarea === 'Gestionali & Software B2B' ? 'selected' : '' ?>>Gestionali &amp; Software B2B</option>
                        <option value="Siti Corporate &amp; Portfolio Istituzionali" <?= $macroarea === 'Siti Corporate & Portfolio Istituzionali' ? 'selected' : '' ?>>Siti Corporate &amp; Portfolio Istituzionali</option>
                        <option value="Servizi Web su Misura &amp; Automazioni" <?= $macroarea === 'Servizi Web su Misura & Automazioni' ? 'selected' : '' ?>>Servizi Web su Misura &amp; Automazioni</option>
                    </select>
                </div>

                <label for="titolo">Titolo</label>
                <input type="text" id="titolo" name="titolo" value="<?= htmlspecialchars($titolo, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off" required>

                <label for="data">Data di creazione</label>
                <input type="date" id="data" name="dataCreazione" value="<?= htmlspecialchars($dataCreazione, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off" required>

                <label for="descrizione">Descrizione</label>
                <textarea id="descrizione" name="descrizione" rows="4" autocomplete="off" required><?= htmlspecialchars($descrizione, ENT_QUOTES, 'UTF-8') ?></textarea>

                <div>
                    <label for="immagine">Immagine (lascia vuoto per tenere quella attuale)</label>
                    <input type="file" id="immagine" name="immagine">
                </div>

                <button type="submit">Aggiorna</button>
                <a href="gestione.php?sezione=portfolio&amp;azione=lista">Annulla</a>
            </form>
            <?php break;

        case 'elimina':
            $id = (int) ($_GET['id'] ?? 0);
            eliminaRecord($conn, $sezione, $id);

            header('Location: gestione.php?sezione=portfolio&azione=lista');
            exit;

    endswitch;
}
?>