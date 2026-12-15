<?php

function Servizi(mysqli $conn, string $sezione, string $azione, string $errore = ''): void
{
    switch ($azione):
        case 'nuovo':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $titolo = trim($_POST['titolo'] ?? '');
                $descrizione = trim($_POST['descrizione'] ?? '');

                if ($titolo === '' || $descrizione === '') {
                    $errore = 'Compila tutti i campi.';
                } else {
                    $stmt = $conn->prepare("INSERT INTO servizi (titolo, descrizione) VALUES (?, ?)");
                    $stmt->bind_param("ss", $titolo, $descrizione);

                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: gestione.php?sezione=servizi&azione=lista');
                        exit;
                    }

                    $errore = 'Errore durante il salvataggio del servizio.';
                    $stmt->close();
                }
            }
            ?>
            <h1>Nuovo servizio</h1>
            <?php if ($errore !== ''): ?>
                <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post" action="gestione.php?sezione=servizi&azione=nuovo">
                <div>
                    <label for="titolo">Titolo</label>
                    <input type="text" id="titolo" name="titolo" required>
                </div>
                <div>
                    <label for="descrizione">Descrizione</label>
                    <textarea id="descrizione" name="descrizione" rows="4" required><?= htmlspecialchars($_POST['descrizione'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <button type="submit">Salva</button>
                <a href="gestione.php?sezione=servizi&azione=lista">Annulla</a>
            </form>
            <?php break; ?>

        <?php case 'modifica': ?>
            <?php
            $id = (int) ($_GET['id'] ?? 0);
            if ($id <= 0) {
                header('Location: gestione.php?sezione=servizi&azione=lista');
                exit;
            }

            $titolo = '';
            $descrizione = '';

            $stmtSelect = $conn->prepare("SELECT titolo, descrizione FROM servizi WHERE id = ?");
            $stmtSelect->bind_param("i", $id);
            $stmtSelect->execute();
            $stmtSelect->bind_result($titoloDb, $descrizioneDb);
            if ($stmtSelect->fetch()) {
                $titolo = (string) $titoloDb;
                $descrizione = (string) $descrizioneDb;
            }
            $stmtSelect->close();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $titolo = trim($_POST['titolo'] ?? '');
                $descrizione = trim($_POST['descrizione'] ?? '');

                if ($titolo === '' || $descrizione === '') {
                    $errore = 'Compila tutti i campi.';
                } else {
                    $stmt = $conn->prepare("UPDATE servizi SET titolo = ?, descrizione = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $titolo, $descrizione, $id);
                    $stmt->execute();
                    $stmt->close();

                    header('Location: gestione.php?sezione=servizi&azione=lista');
                    exit;
                }
            }
            ?>
            <h2>Modifica servizio</h2>
            <?php if ($errore !== ''): ?>
                <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post">
                <label for="titolo">Titolo</label>
                <input type="text" id="titolo" name="titolo" value="<?= htmlspecialchars($titolo, ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="descrizione">Descrizione</label>
                <textarea id="descrizione" name="descrizione" rows="4" required><?= htmlspecialchars($descrizione, ENT_QUOTES, 'UTF-8') ?></textarea>

                <button type="submit">Aggiorna</button>
                <a href="gestione.php?sezione=servizi&azione=lista">Annulla</a>
            </form>
            <?php break; ?>

        <?php case 'elimina': ?>
            <?php
            $id = (int) ($_GET['id'] ?? 0);
            eliminaRecord($conn, $sezione, $id);

            header('Location: gestione.php?sezione=servizi&azione=lista');
            exit;
            ?>

        <?php default: ?>
            <a href="gestione.php?sezione=servizi&azione=nuovo">Aggiungi</a>
            <?php
            $sql = "SELECT id, titolo, descrizione FROM servizi ORDER BY id DESC";
            $risultato = $conn->query($sql);
            ?>
            <?php if ($risultato): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Titolo</th>
                            <th>Descrizione</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($riga = $risultato->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($riga['titolo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($riga['descrizione'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <a href="gestione.php?sezione=servizi&azione=modifica&id=<?= (int) $riga['id'] ?>">Modifica</a>
                                    <a href="gestione.php?sezione=servizi&azione=elimina&id=<?= (int) $riga['id'] ?>">Elimina</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Errore nel caricamento dei servizi.</p>
            <?php endif; ?>
    <?php endswitch;
}