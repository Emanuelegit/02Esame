<?php
function contatti(mysqli $conn, string $sezione, string $azione, string $errore): void
{
    if ($azione === 'elimina' && isset($_GET['id'])) {
        eliminaRecord($conn, $sezione, (int) $_GET['id']);
    }

    $messaggi = [];
    $sql = "SELECT id, nome, cognome, email, telefono, oggetto, servizio, messaggio FROM contatti ORDER BY id DESC";
    $res = $conn->query($sql);

    if ($res) {
        while ($riga = $res->fetch_assoc()) {
            $messaggi[] = $riga;
        }
        $res->close();
    } else {
        $errore = "Errore nel caricamento dei messaggi.";
    }
    ?>
    <section>
        <h1>Messaggi dal form contatti</h1>

        <?php if ($errore !== ''): ?>
            <p><?= htmlspecialchars($errore, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (empty($messaggi)): ?>
            <p>Nessun messaggio ricevuto.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Cognome</th>
                        <th>Email</th>
                        <th>Telefono</th>
                        <th>Oggetto</th>
                        <th>Servizio</th>
                        <th>Messaggio</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messaggi as $m): ?>
                        <tr>
                            <td><?= (int) $m['id'] ?></td>
                            <td><?= htmlspecialchars($m['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($m['cognome'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($m['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($m['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($m['oggetto'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($m['servizio'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= nl2br(htmlspecialchars($m['messaggio'], ENT_QUOTES, 'UTF-8')) ?></td>
                            <td>
                                <a href="gestione.php?sezione=<?= urlencode($sezione) ?>&amp;azione=elimina&amp;id=<?= (int) $m['id'] ?>" onclick="return confirm('Vuoi eliminare questo messaggio?');">Elimina</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
    <?php
}