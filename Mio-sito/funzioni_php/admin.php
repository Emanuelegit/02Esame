<?php

function eliminaRecord(mysqli $conn, string $tabella, int $id): void
{
    $tabelle = ['utenti', 'portfolio', 'servizi', 'contatti'];
    if ($id <= 0 || !in_array($tabella, $tabelle, true)) {
        return;
    }

    $stmt = $conn->prepare("DELETE FROM `$tabella` WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

?>