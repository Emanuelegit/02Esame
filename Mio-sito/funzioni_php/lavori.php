<?php
function getLavoroById(mysqli $conn, int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    $stmt = $conn->prepare("SELECT * FROM portfolio WHERE id = ? LIMIT 1");
    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $risultato = $stmt->get_result();
    $riga = $risultato ? $risultato->fetch_assoc() : null;
    $stmt->close();

    return $riga ?: null;
}