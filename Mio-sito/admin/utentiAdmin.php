<?php
function utenti(mysqli $conn, string $sezione, string $azione, string $errore = ''): void
{
    switch ($azione):

        case 'lista':
            $risultato = null;
            $stmt = $conn->prepare("SELECT id, username, password FROM utenti ORDER BY id ASC");

            if ($stmt->execute()) {
                $risultato = $stmt->get_result();
            }
            $stmt->close();
            ?>

            <h1>Lista</h1>
            <a href="gestione.php?sezione=utenti&amp;azione=nuovo">+ Nuovo</a>
            <?php
            if ($risultato && $risultato->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($riga = $risultato->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($riga['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($riga['password'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <a href="gestione.php?sezione=utenti&amp;azione=modifica&amp;id=<?= (int) $riga['id'] ?>">Modifica</a>
                                    <a href="gestione.php?sezione=utenti&amp;azione=elimina&amp;id=<?= (int) $riga['id'] ?>">Elimina</a>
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
            $username = '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $username = trim($_POST['username'] ?? '');
                $password = trim($_POST['password'] ?? '');

                if ($username === '' || $password === '') {
                    $errore = 'Compila tutti i campi.';
                }

                if ($errore === '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO utenti (username, password) VALUES (?, ?)");
                    $stmt->bind_param("ss", $username, $hash);

                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: gestione.php?sezione=utenti&azione=lista');
                        exit;
                    }

                    $errore = 'Errore durante il salvataggio dell\'utente.';
                    $stmt->close();
                }
            }
            ?>

            <h1>Nuovo</h1>
            <?php if ($errore !== ''): ?>
                <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" action="gestione.php?sezione=utenti&amp;azione=nuovo">
                <div>
                    <label for="username">Username : </label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div>
                    <label for="password">Password : </label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit">Salva</button>
                <a href="gestione.php?sezione=utenti&amp;azione=lista">Annulla</a>
            </form>
            <?php break;

        case 'modifica':
            $id = (int) ($_GET['id'] ?? 0);
            if ($id <= 0) {
                header('Location: gestione.php?sezione=utenti&azione=lista');
                exit;
            }

            $stmt = $conn->prepare("SELECT username FROM utenti WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $risultato = $stmt->get_result();
            $record = $risultato->fetch_assoc();
            $stmt->close();

            if (!$record) {
                header('Location: gestione.php?sezione=utenti&azione=lista');
                exit;
            }

            $username = $record['username'];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $username = trim($_POST['username'] ?? '');
                $password = trim($_POST['password'] ?? '');

                if ($username === '' || $password === '') {
                    $errore = 'Compila tutti i campi.';
                }

                if ($errore === '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE utenti SET username = ?, password = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $username, $hash, $id);

                    if ($stmt->execute()) {
                        $stmt->close();
                        header('Location: gestione.php?sezione=utenti&azione=lista');
                        exit;
                    }

                    $errore = 'Errore durante la modifica dei dati.';
                    $stmt->close();
                }
            }
            ?>

            <h1>Modifica</h1>
            <?php if ($errore !== ''): ?>
                <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" action="gestione.php?sezione=utenti&amp;azione=modifica&amp;id=<?= (int) $id ?>">
                <div>
                    <label for="username">Username : </label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div>
                    <label for="password">Password : </label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit">Aggiorna</button>
                <a href="gestione.php?sezione=utenti&amp;azione=lista">Annulla</a>
            </form>
            <?php break;

        case 'elimina':
            $id = (int) ($_GET['id'] ?? 0);
            if ($id > 0) {
                eliminaRecord($conn, $sezione, $id);
            }

            header('Location: gestione.php?sezione=utenti&azione=lista');
            exit;

    endswitch;
}
?>